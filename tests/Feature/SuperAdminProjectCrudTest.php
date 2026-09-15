<?php

use App\Enums\UserRole;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('unauthenticated guest cannot access admin projects page', function () {
    $this->get(route('super-admin.projects.index'))
        ->assertRedirect(route('login'));
});

test('regular employee without admin rights cannot access admin projects page', function () {
    $employee = User::factory()->create([
        'type' => UserRole::Employee,
    ]);

    $this->actingAs($employee)
        ->get(route('super-admin.projects.index'))
        ->assertForbidden();
});

test('admin user can access admin projects management page', function () {
    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    $this->actingAs($admin)
        ->get(route('super-admin.projects.index'))
        ->assertOk()
        ->assertSee('Solar Projects');
});

test('admin can create a new project with images and logo via livewire', function () {
    Storage::fake('public');
    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    $logo = UploadedFile::fake()->image('client-logo.png', 100, 100);
    $img1 = UploadedFile::fake()->image('plant-1.jpg', 600, 400);
    $img2 = UploadedFile::fake()->image('plant-2.jpg', 600, 400);

    Livewire::actingAs($admin)
        ->test('pages::super-admin.projects.index')
        ->set('name', 'Test Solar Mega Park')
        ->set('client_name', 'Test Power Corp')
        ->set('system_type', 'solar_park')
        ->set('execution_type', 'Open Access')
        ->set('location', 'Nagpur, Maharashtra')
        ->set('capacity_kwp', 8500)
        ->set('capacity_display', '8.50 MWh')
        ->set('unit', 'MWh')
        ->set('publish_status', 'published')
        ->set('is_featured', true)
        ->set('sort_order', 1)
        ->set('description', 'Test plant description.')
        ->set('new_logo', $logo)
        ->set('new_images', [$img1, $img2])
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('projects', [
        'name' => 'Test Solar Mega Park',
        'client_name' => 'Test Power Corp',
        'system_type' => 'solar_park',
        'publish_status' => 'published',
        'is_featured' => true,
    ]);

    $created = Project::where('name', 'Test Solar Mega Park')->first();
    expect($created)->not->toBeNull()
        ->and($created->getMedia('images')->count())->toBe(2)
        ->and($created->getMedia('logo')->count())->toBe(1);
});

test('admin can toggle project publish status between draft and published', function () {
    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    $project = Project::factory()->create([
        'publish_status' => 'published',
    ]);

    Livewire::actingAs($admin)
        ->test('pages::super-admin.projects.index')
        ->call('togglePublishStatus', $project->id);

    expect($project->fresh()->publish_status)->toBe('draft');

    Livewire::actingAs($admin)
        ->test('pages::super-admin.projects.index')
        ->call('togglePublishStatus', $project->id);

    expect($project->fresh()->publish_status)->toBe('published');
});

test('admin can delete a project permanently', function () {
    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    $project = Project::factory()->create([
        'name' => 'Project To Be Deleted',
    ]);

    Livewire::actingAs($admin)
        ->test('pages::super-admin.projects.index')
        ->call('confirmDelete', $project->id)
        ->call('deleteProject');

    $this->assertDatabaseMissing('projects', [
        'id' => $project->id,
    ]);
});

test('guest solar parks page renders published solar parks and hides draft ones', function () {
    Project::factory()->create([
        'name' => 'Published Solar Park Alpha',
        'system_type' => 'solar_park',
        'publish_status' => 'published',
    ]);

    Project::factory()->create([
        'name' => 'Draft Solar Park Beta',
        'system_type' => 'solar_park',
        'publish_status' => 'draft',
    ]);

    $this->get(route('guest.portfolio.solar-parks'))
        ->assertOk()
        ->assertSee('Published Solar Park Alpha')
        ->assertDontSee('Draft Solar Park Beta');
});

test('guest rooftop page renders published rooftop projects and hides draft Hotel Mahendra', function () {
    Project::factory()->create([
        'name' => 'Published Rooftop Mega Plant',
        'system_type' => 'rooftop',
        'publish_status' => 'published',
    ]);

    Project::factory()->create([
        'name' => 'HOTEL MAHENDRA',
        'system_type' => 'rooftop',
        'publish_status' => 'draft',
    ]);

    $this->get(route('guest.portfolio.rooftop'))
        ->assertOk()
        ->assertSee('Published Rooftop Mega Plant')
        ->assertDontSee('HOTEL MAHENDRA');
});

test('welcome page renders featured published projects from database', function () {
    Project::factory()->create([
        'name' => 'Featured Showcase Solar Plant',
        'system_type' => 'solar_park',
        'publish_status' => 'published',
        'is_featured' => true,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Featured Showcase Solar Plant');
});
