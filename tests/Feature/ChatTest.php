<?php

use App\Enums\UserRole;
use App\Models\Department;
use App\Models\Lead;
use App\Models\Pipeline;
use App\Models\PipelineStage;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Modules\Chat\Models\ChatMessage;
use Modules\Chat\Models\ChatRoom;

uses(RefreshDatabase::class);

test('auto creates team chat rooms and grants access to team members', function () {
    $user = User::factory()->create(['type' => UserRole::Employee]);
    $team = Team::factory()->create(['name' => 'Solar Engineering Team']);

    $user->teams()->attach($team->id);

    $this->actingAs($user);

    $room = ChatRoom::firstOrCreateForTeam($team);

    expect($room->type)->toBe('team')
        ->and($room->team_id)->toBe($team->id)
        ->and($room->hasAccess($user))->toBeTrue();
});

test('project chat room is accessible by users in connected teams', function () {
    $manager = User::factory()->create(['type' => UserRole::Employee]);
    $employee = User::factory()->create(['type' => UserRole::Employee]);

    $team = Team::factory()->create(['name' => 'Installation Team']);
    $employee->teams()->attach($team->id);

    $project = Project::factory()->create([
        'name' => 'Rooftop Solar Project A',
        'project_manager_id' => $manager->id,
    ]);

    $project->teams()->attach($team->id);

    $room = ChatRoom::firstOrCreateForProject($project);

    expect($room->type)->toBe('project')
        ->and($room->project_id)->toBe($project->id)
        ->and($room->hasAccess($manager))->toBeTrue()
        ->and($room->hasAccess($employee))->toBeTrue();
});

test('direct P2P chat can be created between two users', function () {
    $userA = User::factory()->create(['type' => UserRole::Employee]);
    $userB = User::factory()->create(['type' => UserRole::Employee]);

    $room = ChatRoom::firstOrCreateDirect($userA->id, $userB->id);

    expect($room->type)->toBe('direct')
        ->and($room->hasAccess($userA))->toBeTrue()
        ->and($room->hasAccess($userB))->toBeTrue();
});

test('authenticated user can view chat page', function () {
    $user = User::factory()->create(['type' => UserRole::Employee]);

    $this->actingAs($user)
        ->get(route('chat.index'))
        ->assertStatus(200);
});

test('user can send chat message with file attachments via Livewire', function () {
    Storage::fake('public');

    $user = User::factory()->create(['type' => UserRole::Employee]);
    $room = ChatRoom::create(['name' => 'General Support', 'type' => 'custom']);
    $room->members()->attach($user->id);

    $file = UploadedFile::fake()->image('diagram.png');

    Livewire::actingAs($user)
        ->test('pages::employee.chat.index', ['room' => $room->id])
        ->set('activeRoomId', $room->id)
        ->set('messageText', 'Here is the solar schematic')
        ->set('attachments', [$file])
        ->call('sendMessage')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('chat_messages', [
        'chat_room_id' => $room->id,
        'user_id' => $user->id,
        'message' => 'Here is the solar schematic',
    ]);

    $message = ChatMessage::where('chat_room_id', $room->id)->first();
    expect($message->attachments)->toHaveCount(1);
    expect($message->attachments->first()->file_name)->toBe('diagram.png');
});

test('user can create a custom group chat with members', function () {
    $creator = User::factory()->create(['type' => UserRole::Employee]);
    $member1 = User::factory()->create(['type' => UserRole::Employee]);
    $member2 = User::factory()->create(['type' => UserRole::Employee]);

    Livewire::actingAs($creator)
        ->test('pages::employee.chat.index')
        ->set('newGroupName', 'Emergency Maintenance Squad')
        ->set('selectedUserIds', [$member1->id, $member2->id])
        ->call('createCustomGroup')
        ->assertHasNoErrors();

    $room = ChatRoom::where('name', 'Emergency Maintenance Squad')->first();
    expect($room)->not->toBeNull()
        ->and($room->type)->toBe('custom')
        ->and($room->members->pluck('id'))->toContain($creator->id, $member1->id, $member2->id);
});

test('authenticated user can view chat room directly via path route /chat/rooms/{room}', function () {
    $user = User::factory()->create(['type' => UserRole::Employee]);
    $room = ChatRoom::create(['name' => 'Tech Support', 'type' => 'custom']);
    $room->members()->attach($user->id);

    $this->actingAs($user)
        ->get(route('chat.room', ['room' => $room->id]))
        ->assertStatus(200);
});

test('legacy query string url /chat?room={room} redirects to /chat/rooms/{room}', function () {
    $user = User::factory()->create(['type' => UserRole::Employee]);
    $room = ChatRoom::create(['name' => 'Dev Ops', 'type' => 'custom']);
    $room->members()->attach($user->id);

    $this->actingAs($user)
        ->get('/chat?room='.$room->id)
        ->assertRedirect(route('chat.room', ['room' => $room->id]));
});

test('user can search for other users in chat search box and start a direct chat', function () {
    $userA = User::factory()->create(['name' => 'Alice Smith', 'type' => UserRole::Employee]);
    $userB = User::factory()->create(['name' => 'Bob Johnson', 'type' => UserRole::Employee]);

    Livewire::actingAs($userA)
        ->test('pages::employee.chat.index')
        ->set('search', 'Bob')
        ->assertSee('Bob Johnson')
        ->call('startDirectChat', $userB->id)
        ->assertHasNoErrors();

    $room = ChatRoom::where('type', 'direct')
        ->whereHas('members', fn ($q) => $q->where('users.id', $userA->id))
        ->whereHas('members', fn ($q) => $q->where('users.id', $userB->id))
        ->first();

    expect($room)->not->toBeNull();
});

test('auto creates lead chat room per team when a lead is created and grants access to team members', function () {
    $user = User::factory()->create(['type' => UserRole::Employee]);
    $team = Team::factory()->create(['name' => 'Sales Team']);
    $user->teams()->attach($team->id);

    $pipeline = Pipeline::create(['name' => 'Solar Sales', 'is_default' => true]);
    $stage = PipelineStage::create(['pipeline_id' => $pipeline->id, 'name' => 'Initial Contact', 'sort_order' => 1]);

    $lead = Lead::create([
        'name' => '100kW Rooftop Solar Lead',
        'pipeline_id' => $pipeline->id,
        'pipeline_stage_id' => $stage->id,
        'assigned_user_id' => $user->id,
    ]);

    $room = ChatRoom::where('type', 'lead')->where('lead_id', $lead->id)->first();

    expect($room)->not->toBeNull()
        ->and($room->type)->toBe('lead')
        ->and($room->lead_id)->toBe($lead->id)
        ->and($room->hasAccess($user))->toBeTrue();
});

test('livewire chat displays lead chat rooms for accessible user when messages exist', function () {
    $user = User::factory()->create(['type' => UserRole::Employee]);
    $team = Team::factory()->create(['name' => 'Tech Support Team']);
    $user->teams()->attach($team->id);

    $pipeline = Pipeline::create(['name' => 'Commercial Sales', 'is_default' => true]);
    $stage = PipelineStage::create(['pipeline_id' => $pipeline->id, 'name' => 'Qualification', 'sort_order' => 1]);

    $lead = Lead::create([
        'name' => 'Commercial Solar Project Lead',
        'pipeline_id' => $pipeline->id,
        'pipeline_stage_id' => $stage->id,
        'assigned_user_id' => $user->id,
    ]);

    $room = ChatRoom::where('type', 'lead')->where('lead_id', $lead->id)->first();
    ChatMessage::create([
        'chat_room_id' => $room->id,
        'user_id' => $user->id,
        'message' => 'Lead inquiry started',
        'type' => 'text',
    ]);

    Livewire::actingAs($user)
        ->test('pages::employee.chat.index')
        ->assertSee('Commercial Solar Project Lead');
});

test('auto creates department chat room and grants access to team members in that department', function () {
    $dept = Department::create(['name' => 'Research & Development', 'slug' => 'r-and-d']);
    $team = Team::factory()->create(['name' => 'R&D Innovation Team', 'department_id' => $dept->id]);
    $user = User::factory()->create(['type' => UserRole::Employee]);
    $user->teams()->attach($team->id);

    $room = ChatRoom::firstOrCreateForDepartment($dept);

    expect($room->type)->toBe('department')
        ->and($room->department_id)->toBe($dept->id)
        ->and($room->hasAccess($user))->toBeTrue();

    ChatMessage::create([
        'chat_room_id' => $room->id,
        'user_id' => $user->id,
        'message' => 'Welcome to R&D',
        'type' => 'text',
    ]);

    Livewire::actingAs($user)
        ->test('pages::employee.chat.index')
        ->assertSee('Research & Development');
});

test('empty chat rooms without messages are hidden from recent and grouped lists', function () {
    $user = User::factory()->create(['type' => UserRole::Employee]);
    $team = Team::factory()->create(['name' => 'Silent Empty Team']);
    $user->teams()->attach($team->id);

    $emptyRoom = ChatRoom::firstOrCreateForTeam($team);

    Livewire::actingAs($user)
        ->test('pages::employee.chat.index')
        ->assertDontSee('Silent Empty Team');

    ChatMessage::create([
        'chat_room_id' => $emptyRoom->id,
        'user_id' => $user->id,
        'message' => 'First message in team chat',
        'type' => 'text',
    ]);

    Livewire::actingAs($user)
        ->test('pages::employee.chat.index')
        ->assertSee('Silent Empty Team');
});

test('dynamic access control: user joining or leaving team dynamically gains or loses access to team, department, project, and lead chat rooms', function () {
    $dept = Department::create(['name' => 'Field Operations', 'slug' => 'field-ops']);
    $team = Team::factory()->create(['name' => 'Solar Installers', 'department_id' => $dept->id]);
    $user = User::factory()->create(['type' => UserRole::Employee]);

    $project = Project::factory()->create(['name' => 'Mega Park Project']);
    $project->teams()->attach($team->id);

    $pipeline = Pipeline::create(['name' => 'Field Sales', 'is_default' => true]);
    $stage = PipelineStage::create(['pipeline_id' => $pipeline->id, 'name' => 'New', 'sort_order' => 1]);
    $lead = Lead::create(['name' => 'Mega Park Lead', 'pipeline_id' => $pipeline->id, 'pipeline_stage_id' => $stage->id, 'project_id' => $project->id]);

    $teamRoom = ChatRoom::firstOrCreateForTeam($team);
    $deptRoom = ChatRoom::firstOrCreateForDepartment($dept);
    $projectRoom = ChatRoom::firstOrCreateForProject($project);
    $leadRoom = ChatRoom::firstOrCreateForLead($lead, $team);

    // Before joining team: User has no access
    expect($teamRoom->hasAccess($user))->toBeFalse()
        ->and($deptRoom->hasAccess($user))->toBeFalse()
        ->and($projectRoom->hasAccess($user))->toBeFalse()
        ->and($leadRoom->hasAccess($user))->toBeFalse();

    // User joins team: Access granted instantly
    $user->teams()->attach($team->id);

    expect($teamRoom->hasAccess($user->fresh()))->toBeTrue()
        ->and($deptRoom->hasAccess($user->fresh()))->toBeTrue()
        ->and($projectRoom->hasAccess($user->fresh()))->toBeTrue()
        ->and($leadRoom->hasAccess($user->fresh()))->toBeTrue();

    // User is removed from team: Access revoked instantly
    $user->teams()->detach($team->id);

    expect($teamRoom->hasAccess($user->fresh()))->toBeFalse()
        ->and($deptRoom->hasAccess($user->fresh()))->toBeFalse()
        ->and($projectRoom->hasAccess($user->fresh()))->toBeFalse()
        ->and($leadRoom->hasAccess($user->fresh()))->toBeFalse();
});

test('ChatRoom::resolveForEntity resolves entity chat room and caches room id', function () {
    $user = User::factory()->create(['type' => UserRole::Employee]);
    $project = Project::factory()->create(['name' => 'Solar Substation Beta', 'project_manager_id' => $user->id]);

    $this->actingAs($user);

    $resolvedRoom = ChatRoom::resolveForEntity('projects', $project->id);

    expect($resolvedRoom)->not->toBeNull()
        ->and($resolvedRoom->type)->toBe('project')
        ->and($resolvedRoom->project_id)->toBe($project->id);

    // Verify cache hit
    expect(Cache::has("chat_room_entity:projects:{$project->id}"))->toBeTrue();
    expect(Cache::get("chat_room_entity:projects:{$project->id}"))->toBe($resolvedRoom->id);
});

test('authenticated user can view chat via entity route /chat/projects/{id}', function () {
    $user = User::factory()->create(['type' => UserRole::Employee]);
    $project = Project::factory()->create(['name' => 'Grid Tie Inverter Project', 'project_manager_id' => $user->id]);

    $room = ChatRoom::firstOrCreateForProject($project);

    $this->actingAs($user)
        ->get("/chat/projects/{$project->id}")
        ->assertStatus(200);

    Livewire::actingAs($user)
        ->test('pages::employee.chat.index', ['type' => 'projects', 'id' => $project->id])
        ->assertSet('activeRoomId', $room->id)
        ->assertSee('Grid Tie Inverter Project');
});
