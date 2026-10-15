<?php

use App\Models\Department;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Modules\Chat\Models\ChatAttachment;
use Modules\Chat\Models\ChatMessage;
use Modules\Chat\Models\ChatRoom;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mary\Traits\Toast;

new #[Layout('layouts.app.employee-sidebar-fullbleed')] #[Title('Chat & Team Communication')] class extends Component {
    use Toast, WithFileUploads;

    public ?int $activeRoomId = null;

    public string $messageText = '';
    public array $attachments = [];
    public string $search = '';

    // Mobile: whether to show the sidebar or the chat pane
    public bool $showMobileSidebar = true;

    // View layout pattern: 'recent' (WhatsApp style default) or 'grouped'
    public string $listPattern = 'recent';

    // Modals
    public bool $showDirectModal = false;
    public bool $showGroupModal = false;

    public string $newGroupName = '';
    public array $selectedUserIds = [];

    public function mount(?string $type = null, int|string|null $id = null, ?int $room = null)
    {
        if (request()->has('room') && is_numeric(request()->query('room'))) {
            $roomId = (int) request()->query('room');

            return redirect()->route('chat.room', ['room' => $roomId]);
        }

        if ($type && $id !== null) {
            $resolvedRoom = ChatRoom::resolveForEntity($type, $id);
            if ($resolvedRoom) {
                $this->activeRoomId = $resolvedRoom->id;
            }
        } elseif ($room) {
            $this->activeRoomId = (int) $room;
        }

        $user = auth()->user();

        // Auto-sync Teams rooms for teams user is in
        $teams = $user->isAdmin() ? Team::all() : $user->teams;
        foreach ($teams as $team) {
            ChatRoom::firstOrCreateForTeam($team);
        }

        // Auto-sync Projects rooms for projects user is connected to
        $projects = Project::query();
        if (! $user->isAdmin()) {
            $userTeamIds = $user->teams()->pluck('teams.id');
            $projects->where('project_manager_id', $user->id)
                ->orWhereHas('teams', function ($q) use ($userTeamIds) {
                    $q->whereIn('teams.id', $userTeamIds);
                });
        }
        foreach ($projects->get() as $project) {
            ChatRoom::firstOrCreateForProject($project);
        }

        // Auto-sync Leads rooms for leads user is connected to
        $leads = Lead::query();
        if (! $user->isAdmin()) {
            $userTeamIds = $user->teams()->pluck('teams.id');
            $leads->where('assigned_user_id', $user->id)
                ->orWhereHas('project', function ($q) use ($user, $userTeamIds) {
                    $q->where('project_manager_id', $user->id)
                        ->orWhereHas('teams', function ($qt) use ($userTeamIds) {
                            $qt->whereIn('teams.id', $userTeamIds);
                        });
                });
        }
        foreach ($leads->get() as $lead) {
            $teams = collect();
            if ($lead->project_id && $lead->project) {
                $teams = $teams->merge($lead->project->teams);
            }
            if ($lead->assigned_user_id && $lead->assignedUser) {
                $teams = $teams->merge($lead->assignedUser->teams);
            }
            $teams = $teams->unique('id');
            if ($teams->isNotEmpty()) {
                foreach ($teams as $team) {
                    ChatRoom::firstOrCreateForLead($lead, $team);
                }
            } else {
                ChatRoom::firstOrCreateForLead($lead);
            }
        }

        // Auto-sync Department rooms
        $departments = $user->isAdmin()
            ? Department::all()
            : Department::whereHas('teams', function ($q) use ($user) {
                $q->whereIn('teams.id', $user->teams()->pluck('teams.id'));
            })->get();

        foreach ($departments as $dept) {
            ChatRoom::firstOrCreateForDepartment($dept);
        }

        // Default active room
        if (! $this->activeRoomId) {
            $firstRoom = $this->allAccessibleRooms()
                ->filter(fn (ChatRoom $room) => $room->messages->isNotEmpty())
                ->sortByDesc(function (ChatRoom $room) {
                    $lastMsg = $room->messages->first();

                    return $lastMsg ? $lastMsg->created_at->timestamp : $room->created_at->timestamp;
                })
                ->first();

            $this->activeRoomId = $firstRoom?->id;
        }
    }

    public function selectRoom(int $roomId): void
    {
        $this->activeRoomId = $roomId;
        $this->showMobileSidebar = false;
        $this->reset(['messageText', 'attachments']);
        $this->markAsRead();
        $room = ChatRoom::find($roomId);
        $url = $room ? $room->getEntityUrl(auth()->user()) : "/chat/rooms/{$roomId}";
        $this->js("history.pushState({}, '', '{$url}')");
    }

    public function markAsRead(): void
    {
        if ($this->activeRoomId && auth()->check()) {
            ChatRoom::find($this->activeRoomId)
                ?->members()
                ->updateExistingPivot(auth()->id(), ['last_read_at' => now()]);
        }
    }

    #[Computed]
    public function allAccessibleRooms(): Collection
    {
        $user = auth()->user();
        if (! $user) {
            return new Collection;
        }

        return ChatRoom::with(['team', 'project', 'lead', 'department', 'members', 'messages' => fn ($q) => $q->latest()->limit(1)])
            ->get()
            ->filter(fn (ChatRoom $room) => $room->hasAccess($user))
            ->values();
    }

    #[Computed]
    public function activeRooms(): Collection
    {
        return $this->allAccessibleRooms()
            ->filter(fn (ChatRoom $room) => $room->messages->isNotEmpty() || $room->id === $this->activeRoomId)
            ->values();
    }

    #[Computed]
    public function recentRooms(): Collection
    {
        return $this->activeRooms()
            ->sortByDesc(function (ChatRoom $room) {
                $lastMsg = $room->messages->first();

                return $lastMsg ? $lastMsg->created_at->timestamp : $room->created_at->timestamp;
            })
            ->values();
    }

    #[Computed]
    public function teamRooms(): Collection
    {
        return $this->activeRooms()->where('type', 'team')->values();
    }

    #[Computed]
    public function departmentRooms(): Collection
    {
        return $this->activeRooms()->where('type', 'department')->values();
    }

    #[Computed]
    public function projectRooms(): Collection
    {
        return $this->activeRooms()->where('type', 'project')->values();
    }

    #[Computed]
    public function leadRooms(): Collection
    {
        return $this->activeRooms()->where('type', 'lead')->values();
    }

    #[Computed]
    public function directRooms(): Collection
    {
        return $this->activeRooms()->where('type', 'direct')->values();
    }

    #[Computed]
    public function customRooms(): Collection
    {
        return $this->activeRooms()->where('type', 'custom')->values();
    }

    #[Computed]
    public function activeRoom(): ?ChatRoom
    {
        if (! $this->activeRoomId) {
            return null;
        }

        $room = ChatRoom::with(['team', 'project', 'lead', 'department', 'members', 'messages.user', 'messages.attachments'])
            ->find($this->activeRoomId);

        if ($room && ! $room->hasAccess(auth()->user())) {
            return null;
        }

        return $room;
    }

    #[Computed]
    public function allUsers(): Collection
    {
        return User::where('id', '!=', auth()->id())
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function searchedUsers(): Collection
    {
        if (trim($this->search) === '') {
            return new Collection;
        }

        $term = strtolower(trim($this->search));

        return $this->allUsers->filter(function (User $u) use ($term) {
            return str_contains(strtolower($u->name), $term)
                || str_contains(strtolower($u->email ?? ''), $term)
                || str_contains(strtolower($u->mobile ?? ''), $term);
        })->values();
    }

    public function sendMessage(): void
    {
        $this->validate([
            'messageText' => 'nullable|string',
            'attachments.*' => 'file|max:20480', // 20MB per file
        ]);

        if (trim($this->messageText) === '' && empty($this->attachments)) {
            return;
        }

        $room = $this->activeRoom;
        if (! $room) {
            $this->error('No active chat room selected.');
            return;
        }

        $message = ChatMessage::create([
            'chat_room_id' => $room->id,
            'user_id' => auth()->id(),
            'message' => $this->messageText,
            'type' => ! empty($this->attachments) && trim($this->messageText) === '' ? 'file' : 'text',
        ]);

        foreach ($this->attachments as $file) {
            $path = $file->store('chat_attachments', 'public');
            $mime = $file->getMimeType();
            $ext = $file->getClientOriginalExtension();
            $fileType = ChatAttachment::detectFileType($mime, $ext);

            ChatAttachment::create([
                'chat_message_id' => $message->id,
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_type' => $fileType,
                'mime_type' => $mime,
                'file_size' => $file->getSize(),
            ]);
        }

        $this->reset(['messageText', 'attachments']);
        $this->markAsRead();
        $this->success('Message sent!');
    }

    public function removeAttachment(int $index): void
    {
        if (isset($this->attachments[$index])) {
            array_splice($this->attachments, $index, 1);
        }
    }

    public function startDirectChat(int $userId): void
    {
        $room = ChatRoom::firstOrCreateDirect(auth()->id(), $userId);
        $this->activeRoomId = $room->id;
        $this->showMobileSidebar = false;
        $this->showDirectModal = false;
        $this->search = '';
        $this->markAsRead();
        $this->js("history.pushState({}, '', '/chat/users/' + {$userId})");
        $this->success('Direct chat started!');
    }

    public function createCustomGroup(): void
    {
        $this->validate([
            'newGroupName' => 'required|string|max:255',
            'selectedUserIds' => 'required|array|min:1',
        ]);

        $room = ChatRoom::create([
            'name' => $this->newGroupName,
            'type' => 'custom',
            'created_by_id' => auth()->id(),
        ]);

        $members = array_unique(array_merge([auth()->id()], array_map('intval', $this->selectedUserIds)));
        $room->members()->attach($members);

        // Add system message
        ChatMessage::create([
            'chat_room_id' => $room->id,
            'user_id' => auth()->id(),
            'message' => auth()->user()->name.' created group "'.$this->newGroupName.'"',
            'type' => 'system',
        ]);

        $this->selectRoom($room->id);
        $this->reset(['newGroupName', 'selectedUserIds', 'showGroupModal']);
        $this->success('Custom chat group created!');
    }

    public function refreshChat(): void
    {
        $this->markAsRead();
        $this->info('Chat refreshed.');
    }
}; ?>

<div class="h-full flex bg-base-100 dark:bg-zinc-900 overflow-hidden" x-data="{ mobileSidebar: @entangle('showMobileSidebar') }">
    <!-- Left Sidebar: Channels & Group Chats -->
    <!-- On mobile: full-screen when mobileSidebar=true, hidden when chatroom open. On md+: always visible fixed-width column -->
    <div
        class="bg-base-100 dark:bg-zinc-900 border-e border-base-200 dark:border-zinc-800 p-4 flex-col gap-4 shrink-0 overflow-y-auto overflow-x-hidden md:w-72 lg:w-80"
        :class="mobileSidebar ? 'flex w-full' : 'hidden md:flex md:w-72 lg:w-80'"
    >
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-base-content flex items-center gap-2">
                <x-icon name="o-chat-bubble-left-right" class="w-6 h-6 text-primary" />
                <span>{{ __('Chats') }}</span>
            </h2>
            <div class="flex gap-1">
                <x-button icon="o-user-plus" class="btn-ghost btn-sm text-primary" tooltip="{{ __('New 1-on-1 Chat') }}" @click="$wire.showDirectModal = true" />
                <x-button icon="o-plus" class="btn-ghost btn-sm text-primary" tooltip="{{ __('New Group Chat') }}" @click="$wire.showGroupModal = true" />
            </div>
        </div>

        <div class="flex flex-col gap-4 overflow-y-auto overflow-x-hidden pr-1" wire:poll.2s>
            @island(name: 'chat-sidebar-rooms')
            <x-input placeholder="{{ __('Search chats or users...') }}" icon="o-magnifying-glass" wire:model.live="search" clearable class="input-sm" />

            <!-- List Pattern Toggle Tabs -->
            <div class="flex p-1 bg-base-200 dark:bg-zinc-800 rounded-lg text-xs font-medium shrink-0">
                <button 
                    wire:click="$set('listPattern', 'recent')" 
                    class="flex-1 py-1.5 px-2 rounded-md transition-all flex items-center justify-center gap-1.5 {{ $listPattern === 'recent' ? 'bg-base-100 dark:bg-zinc-700 text-primary font-bold shadow-xs' : 'text-base-content/60 hover:text-base-content' }}">
                    <x-icon name="o-clock" class="w-3.5 h-3.5" />
                    <span>{{ __('Recent') }}</span>
                </button>
                <button 
                    wire:click="$set('listPattern', 'grouped')" 
                    class="flex-1 py-1.5 px-2 rounded-md transition-all flex items-center justify-center gap-1.5 {{ $listPattern === 'grouped' ? 'bg-base-100 dark:bg-zinc-700 text-primary font-bold shadow-xs' : 'text-base-content/60 hover:text-base-content' }}">
                    <x-icon name="o-rectangle-group" class="w-3.5 h-3.5" />
                    <span>{{ __('Categories') }}</span>
                </button>
            </div>


            <!-- Searched Users (Start Chat) -->
            @if(trim($search) !== '')
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-base-content/60 px-2 mb-1 flex items-center justify-between">
                        <span class="flex items-center gap-1"><x-icon name="o-user-plus" class="w-3.5 h-3.5 text-primary" /> {{ __('Users (Start Chat)') }}</span>
                        <span class="badge badge-sm badge-primary">{{ count($this->searchedUsers) }}</span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        @forelse($this->searchedUsers as $u)
                            <button 
                                wire:key="searched-user-{{ $u->id }}"
                                wire:click="startDirectChat({{ $u->id }})" 
                                @click="mobileSidebar = false"
                                class="w-full text-left px-3 py-2 rounded-lg text-sm transition-colors flex items-center gap-2 hover:bg-base-200 dark:hover:bg-zinc-800 text-base-content">
                                <div class="w-7 h-7 rounded-full bg-primary/20 text-primary flex items-center justify-center font-bold text-xs shrink-0">
                                    {{ $u->initials() }}
                                </div>
                                <div class="truncate flex-1 min-w-0">
                                    <div class="font-medium text-xs text-base-content truncate">{{ $u->name }}</div>
                                    <div class="text-[10px] text-base-content/60 truncate">{{ $u->email ?? $u->mobile }}</div>
                                </div>
                                <x-icon name="o-chat-bubble-left-right" class="w-4 h-4 text-primary shrink-0 opacity-70" />
                            </button>
                        @empty
                            <div class="text-xs text-base-content/50 px-3 py-1 italic">{{ __('No matching users') }}</div>
                        @endforelse
                    </div>
                </div>
            @endif

            @if($listPattern === 'recent')
                <!-- WhatsApp Style Chronological List (Default View) -->
                <div class="flex flex-col gap-1">
                    @forelse($this->recentRooms as $room)
                        @php
                            $displayName = $room->getDisplayName(auth()->user());
                            $lastMsg = $room->messages->first();
                        @endphp
                        @if(!$search || str_contains(strtolower($displayName), strtolower($search)) || str_contains(strtolower($lastMsg?->message ?? ''), strtolower($search)))
                            <button 
                                wire:key="recent-room-{{ $room->id }}"
                                wire:click="selectRoom({{ $room->id }})" 
                                @click="mobileSidebar = false"
                                class="w-full min-w-0 text-left p-2.5 rounded-xl transition-all flex items-center gap-3 border border-transparent {{ $activeRoomId === $room->id ? 'bg-primary text-primary-content shadow-sm' : 'hover:bg-base-200 dark:hover:bg-zinc-800/80 text-base-content' }}">
                                
                                <div class="p-2 rounded-lg shrink-0 {{ $activeRoomId === $room->id ? 'bg-primary-content/20 text-primary-content' : 'bg-base-200 dark:bg-zinc-800 text-base-content' }}">
                                    @if($room->type === 'team')
                                        <x-icon name="o-user-group" class="w-4 h-4 text-info" />
                                    @elseif($room->type === 'department')
                                        <x-icon name="o-building-office-2" class="w-4 h-4 text-accent" />
                                    @elseif($room->type === 'project')
                                        <x-icon name="o-briefcase" class="w-4 h-4 text-primary" />
                                    @elseif($room->type === 'lead')
                                        <x-icon name="o-funnel" class="w-4 h-4 text-warning" />
                                    @elseif($room->type === 'direct')
                                        <x-icon name="o-user" class="w-4 h-4 text-secondary" />
                                    @else
                                        <x-icon name="o-hashtag" class="w-4 h-4" />
                                    @endif
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-1 mb-0.5">
                                        <span class="font-bold text-xs truncate">{{ $displayName }}</span>
                                        @if($lastMsg)
                                            <span class="text-[10px] shrink-0 opacity-70">{{ $lastMsg->created_at->shortAbsoluteDiffForHumans() }}</span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] truncate opacity-70">
                                        @if($lastMsg)
                                            <span class="font-medium opacity-90">{{ $lastMsg->user_id === auth()->id() ? __('You: ') : ($lastMsg->user?->name ? $lastMsg->user->name . ': ' : '') }}</span>
                                            <span>{{ $lastMsg->message ?: __('File attachment') }}</span>
                                        @else
                                            <span class="italic text-[10px]">{{ __('No messages yet') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </button>
                        @endif
                    @empty
                        <div class="text-xs text-base-content/50 px-3 py-4 text-center italic">{{ __('No active chats found') }}</div>
                    @endforelse
                </div>
            @else
                <!-- Grouped View (Categories) -->
                <!-- Team Chats -->
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-base-content/60 px-2 mb-1 flex items-center justify-between">
                        <span class="flex items-center gap-1"><x-icon name="o-user-group" class="w-3.5 h-3.5" /> {{ __('Teams') }}</span>
                        <span class="badge badge-sm badge-ghost">{{ count($this->teamRooms) }}</span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        @forelse($this->teamRooms as $room)
                            @if(!$search || str_contains(strtolower($room->getDisplayName(auth()->user())), strtolower($search)))
                                <button 
                                    wire:key="team-room-{{ $room->id }}"
                                    wire:click="selectRoom({{ $room->id }})" 
                                    @click="mobileSidebar = false"
                                    class="w-full min-w-0 text-left px-3 py-2 rounded-lg text-sm transition-colors flex items-center gap-2 {{ $activeRoomId === $room->id ? 'bg-primary text-primary-content font-medium' : 'hover:bg-base-200 dark:hover:bg-zinc-800 text-base-content' }}">
                                    <x-icon name="o-user-group" class="w-4 h-4 shrink-0 opacity-70" />
                                    <span class="truncate flex-1 min-w-0">{{ $room->getDisplayName(auth()->user()) }}</span>
                                </button>
                            @endif
                        @empty
                            <div class="text-xs text-base-content/50 px-3 py-1 italic">{{ __('No team chats') }}</div>
                        @endforelse
                    </div>
                </div>

                <!-- Department Chats -->
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-base-content/60 px-2 mb-1 flex items-center justify-between">
                        <span class="flex items-center gap-1"><x-icon name="o-building-office-2" class="w-3.5 h-3.5 text-accent" /> {{ __('Departments') }}</span>
                        <span class="badge badge-sm badge-ghost">{{ count($this->departmentRooms) }}</span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        @forelse($this->departmentRooms as $room)
                            @if(!$search || str_contains(strtolower($room->getDisplayName(auth()->user())), strtolower($search)))
                                <button 
                                    wire:key="dept-room-{{ $room->id }}"
                                    wire:click="selectRoom({{ $room->id }})" 
                                    @click="mobileSidebar = false"
                                    class="w-full min-w-0 text-left px-3 py-2 rounded-lg text-sm transition-colors flex items-center gap-2 {{ $activeRoomId === $room->id ? 'bg-primary text-primary-content font-medium' : 'hover:bg-base-200 dark:hover:bg-zinc-800 text-base-content' }}">
                                    <x-icon name="o-building-office-2" class="w-4 h-4 shrink-0 text-accent opacity-80" />
                                    <span class="truncate flex-1 min-w-0">{{ $room->getDisplayName(auth()->user()) }}</span>
                                </button>
                            @endif
                        @empty
                            <div class="text-xs text-base-content/50 px-3 py-1 italic">{{ __('No department chats') }}</div>
                        @endforelse
                    </div>
                </div>

                <!-- Project Chats -->
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-base-content/60 px-2 mb-1 flex items-center justify-between">
                        <span class="flex items-center gap-1"><x-icon name="o-briefcase" class="w-3.5 h-3.5" /> {{ __('Projects') }}</span>
                        <span class="badge badge-sm badge-ghost">{{ count($this->projectRooms) }}</span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        @forelse($this->projectRooms as $room)
                            @if(!$search || str_contains(strtolower($room->getDisplayName(auth()->user())), strtolower($search)))
                                <button 
                                    wire:key="project-room-{{ $room->id }}"
                                    wire:click="selectRoom({{ $room->id }})" 
                                    @click="mobileSidebar = false"
                                    class="w-full min-w-0 text-left px-3 py-2 rounded-lg text-sm transition-colors flex items-center gap-2 {{ $activeRoomId === $room->id ? 'bg-primary text-primary-content font-medium' : 'hover:bg-base-200 dark:hover:bg-zinc-800 text-base-content' }}">
                                    <x-icon name="o-briefcase" class="w-4 h-4 shrink-0 text-primary opacity-80" />
                                    <span class="truncate flex-1 min-w-0">{{ $room->getDisplayName(auth()->user()) }}</span>
                                </button>
                            @endif
                        @empty
                            <div class="text-xs text-base-content/50 px-3 py-1 italic">{{ __('No project chats') }}</div>
                        @endforelse
                    </div>
                </div>

                <!-- Lead Chats -->
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-base-content/60 px-2 mb-1 flex items-center justify-between">
                        <span class="flex items-center gap-1"><x-icon name="o-funnel" class="w-3.5 h-3.5 text-warning" /> {{ __('Leads') }}</span>
                        <span class="badge badge-sm badge-ghost">{{ count($this->leadRooms) }}</span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        @forelse($this->leadRooms as $room)
                            @if(!$search || str_contains(strtolower($room->getDisplayName(auth()->user())), strtolower($search)))
                                <button 
                                    wire:key="lead-room-{{ $room->id }}"
                                    wire:click="selectRoom({{ $room->id }})" 
                                    @click="mobileSidebar = false"
                                    class="w-full min-w-0 text-left px-3 py-2 rounded-lg text-sm transition-colors flex items-center gap-2 {{ $activeRoomId === $room->id ? 'bg-primary text-primary-content font-medium' : 'hover:bg-base-200 dark:hover:bg-zinc-800 text-base-content' }}">
                                    <x-icon name="o-funnel" class="w-4 h-4 shrink-0 text-warning opacity-80" />
                                    <span class="truncate flex-1 min-w-0">{{ $room->getDisplayName(auth()->user()) }}</span>
                                </button>
                            @endif
                        @empty
                            <div class="text-xs text-base-content/50 px-3 py-1 italic">{{ __('No lead chats') }}</div>
                        @endforelse
                    </div>
                </div>

                <!-- Direct Messages -->
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-base-content/60 px-2 mb-1 flex items-center justify-between">
                        <span class="flex items-center gap-1"><x-icon name="o-user" class="w-3.5 h-3.5" /> {{ __('Direct Messages') }}</span>
                        <span class="badge badge-sm badge-ghost">{{ count($this->directRooms) }}</span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        @forelse($this->directRooms as $room)
                            @if(!$search || str_contains(strtolower($room->getDisplayName(auth()->user())), strtolower($search)))
                                <button 
                                    wire:key="direct-room-{{ $room->id }}"
                                    wire:click="selectRoom({{ $room->id }})" 
                                    @click="mobileSidebar = false"
                                    class="w-full min-w-0 text-left px-3 py-2 rounded-lg text-sm transition-colors flex items-center gap-2 {{ $activeRoomId === $room->id ? 'bg-primary text-primary-content font-medium' : 'hover:bg-base-200 dark:hover:bg-zinc-800 text-base-content' }}">
                                    <x-icon name="o-user-circle" class="w-4 h-4 shrink-0 opacity-80" />
                                    <span class="truncate flex-1 min-w-0">{{ $room->getDisplayName(auth()->user()) }}</span>
                                </button>
                            @endif
                        @empty
                            <div class="text-xs text-base-content/50 px-3 py-1 italic">{{ __('No direct messages') }}</div>
                        @endforelse
                    </div>
                </div>

                <!-- Custom Groups -->
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-base-content/60 px-2 mb-1 flex items-center justify-between">
                        <span class="flex items-center gap-1"><x-icon name="o-hashtag" class="w-3.5 h-3.5" /> {{ __('Custom Groups') }}</span>
                        <span class="badge badge-sm badge-ghost">{{ count($this->customRooms) }}</span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        @forelse($this->customRooms as $room)
                            @if(!$search || str_contains(strtolower($room->getDisplayName(auth()->user())), strtolower($search)))
                                <button 
                                    wire:key="custom-room-{{ $room->id }}"
                                    wire:click="selectRoom({{ $room->id }})" 
                                    @click="mobileSidebar = false"
                                    class="w-full min-w-0 text-left px-3 py-2 rounded-lg text-sm transition-colors flex items-center gap-2 {{ $activeRoomId === $room->id ? 'bg-primary text-primary-content font-medium' : 'hover:bg-base-200 dark:hover:bg-zinc-800 text-base-content' }}">
                                    <x-icon name="o-hashtag" class="w-4 h-4 shrink-0 opacity-80" />
                                    <span class="truncate flex-1 min-w-0">{{ $room->getDisplayName(auth()->user()) }}</span>
                                </button>
                            @endif
                        @empty
                            <div class="text-xs text-base-content/50 px-3 py-1 italic">{{ __('No custom groups') }}</div>
                        @endforelse
                    </div>
                </div>
            @endif
            @endisland
        </div>
    </div>

    <!-- Right Pane: Active Chat Conversation -->
    <!-- On mobile: visible when mobileSidebar=false. On md+: always visible flex-1 -->
    <div
        class="flex-1 bg-base-100 dark:bg-zinc-900 flex-col overflow-hidden min-w-0"
        :class="mobileSidebar ? 'hidden md:flex' : 'flex'"
    >
        @if($this->activeRoom)
            <!-- Chat Header -->
            <div class="px-4 py-3 md:px-6 md:py-4 border-b border-base-200 dark:border-zinc-800 flex items-center justify-between bg-base-200/30 dark:bg-zinc-900/50">
                <div class="flex items-center gap-2 md:gap-3 min-w-0">
                    <!-- Mobile back button to chat list column -->
                    <button
                        class="md:hidden btn btn-ghost btn-sm btn-circle shrink-0 text-base-content hover:bg-base-300 dark:hover:bg-zinc-800"
                        @click="mobileSidebar = true; $wire.showMobileSidebar = true"
                        aria-label="{{ __('Back to chat list') }}"
                        title="{{ __('Back to chat list') }}"
                    >
                        <x-icon name="o-arrow-left" class="w-5 h-5 text-primary" />
                    </button>
                    <div class="p-2 rounded-lg bg-primary/10 text-primary shrink-0">
                        @if($this->activeRoom->type === 'team')
                            <x-icon name="o-user-group" class="w-6 h-6" />
                        @elseif($this->activeRoom->type === 'department')
                            <x-icon name="o-building-office-2" class="w-6 h-6 text-accent" />
                        @elseif($this->activeRoom->type === 'project')
                            <x-icon name="o-briefcase" class="w-6 h-6" />
                        @elseif($this->activeRoom->type === 'lead')
                            <x-icon name="o-funnel" class="w-6 h-6 text-warning" />
                        @elseif($this->activeRoom->type === 'direct')
                            <x-icon name="o-user" class="w-6 h-6" />
                        @else
                            <x-icon name="o-hashtag" class="w-6 h-6" />
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="font-bold text-sm md:text-lg text-base-content flex items-center gap-1 md:gap-2 truncate">
                            <span class="truncate">{{ $this->activeRoom->getDisplayName(auth()->user()) }}</span>
                            <span class="badge badge-sm badge-outline uppercase text-[10px] shrink-0">{{ $this->activeRoom->type }}</span>
                        </h3>
                        <p class="text-xs text-base-content/60 truncate">
                            @if($this->activeRoom->type === 'project' && $this->activeRoom->project)
                                {{ __('Project Chat (Teams attached & Project members)') }}
                            @elseif($this->activeRoom->type === 'lead' && $this->activeRoom->lead)
                                {{ __('Lead Opportunity Chat for ') . $this->activeRoom->lead->name }}
                            @elseif($this->activeRoom->type === 'department' && $this->activeRoom->department)
                                {{ __('Department Chat for ') . $this->activeRoom->department->name }}
                            @elseif($this->activeRoom->type === 'team' && $this->activeRoom->team)
                                {{ __('Team Chat for ') . $this->activeRoom->team->name }}
                            @else
                                {{ count($this->activeRoom->members) . ' ' . __('members') }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <x-button icon="o-arrow-path" class="btn-ghost btn-sm" tooltip="{{ __('Refresh Chat') }}" wire:click="refreshChat" />
                </div>
            </div>

            <!-- Messages Area (Livewire Island polling every 2 seconds) -->
            @island(name: 'chat-messages')
                <div class="flex-1 p-3 md:p-6 overflow-y-auto flex flex-col gap-3 md:gap-4 bg-base-100/50 dark:bg-zinc-950/20" id="chat-messages-container" wire:poll.2s>
                    @forelse($this->activeRoom->messages as $msg)
                        @if($msg->type === 'system')
                            <div class="text-center my-2">
                                <span class="text-xs px-3 py-1 rounded-full bg-base-200 dark:bg-zinc-800 text-base-content/60">
                                    {{ $msg->message }}
                                </span>
                            </div>
                        @else
                            @php $isMe = $msg->user_id === auth()->id(); @endphp
                            <div class="flex gap-3 {{ $isMe ? 'flex-row-reverse' : '' }}">
                                <div class="w-8 h-8 rounded-full bg-primary/20 text-primary flex items-center justify-center font-bold text-xs shrink-0">
                                    {{ $msg->user?->initials() ?? '?' }}
                                </div>
                                <div class="max-w-[85%] md:max-w-[75%] flex flex-col {{ $isMe ? 'items-end' : 'items-start' }}">
                                    <div class="flex items-center gap-2 mb-1">
                                        @if($this->activeRoom->type !== 'direct')
                                            <span class="text-xs font-semibold text-base-content/80">{{ $msg->user?->name ?? 'Unknown' }}</span>
                                        @endif
                                        <span class="text-[10px] text-base-content/50">{{ $msg->created_at->format('h:i A') }}</span>
                                    </div>
                                    
                                    <div class="p-3.5 rounded-2xl text-sm {{ $isMe ? 'bg-primary text-primary-content rounded-tr-none' : 'bg-base-200 dark:bg-zinc-800 text-base-content rounded-tl-none' }}">
                                        @if($msg->message)
                                            <p class="whitespace-pre-wrap leading-relaxed">{{ $msg->message }}</p>
                                        @endif

                                        <!-- Attachments -->
                                        @if($msg->attachments->isNotEmpty())
                                            <div class="flex flex-col gap-2 mt-2">
                                                @foreach($msg->attachments as $att)
                                                    @if($att->file_type === 'image')
                                                        <a href="{{ $att->url }}" target="_blank" class="block overflow-hidden rounded-lg border border-base-300 dark:border-zinc-700 max-w-xs hover:opacity-90 transition-opacity">
                                                            <img src="{{ $att->url }}" alt="{{ $att->file_name }}" class="max-h-60 w-full object-cover" />
                                                        </a>
                                                    @elseif($att->file_type === 'video')
                                                        <div class="max-w-xs rounded-lg overflow-hidden border border-base-300 dark:border-zinc-700">
                                                            <video controls class="w-full max-h-60 bg-black">
                                                                <source src="{{ $att->url }}" type="{{ $att->mime_type }}">
                                                                {{ __('Your browser does not support HTML video.') }}
                                                            </video>
                                                        </div>
                                                    @elseif($att->file_type === 'audio')
                                                        <div class="my-1">
                                                            <audio controls class="max-w-xs">
                                                                <source src="{{ $att->url }}" type="{{ $att->mime_type }}">
                                                            </audio>
                                                        </div>
                                                    @else
                                                        <a href="{{ $att->url }}" target="_blank" download="{{ $att->file_name }}" class="flex items-center gap-3 p-2.5 rounded-lg border border-base-300 dark:border-zinc-700 bg-base-100/50 dark:bg-zinc-900/50 hover:bg-base-200 transition-colors text-xs text-base-content">
                                                            <x-icon name="o-document-arrow-down" class="w-6 h-6 text-primary shrink-0" />
                                                            <div class="truncate">
                                                                <div class="font-medium truncate">{{ $att->file_name }}</div>
                                                                <div class="text-[10px] text-base-content/60">{{ $att->formatted_size }}</div>
                                                            </div>
                                                        </a>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="h-full flex flex-col items-center justify-center text-center text-base-content/50 my-auto">
                            <x-icon name="o-chat-bubble-bottom-center-text" class="w-12 h-12 mb-2 text-base-content/30" />
                            <p class="font-medium">{{ __('No messages in this chat yet.') }}</p>
                            <p class="text-xs">{{ __('Send a message below to kick off the conversation!') }}</p>
                        </div>
                    @endforelse
                </div>
            @endisland

            <!-- Pending File Attachments Preview Row -->
            @if(!empty($attachments))
                <div class="px-6 py-2 border-t border-base-200 dark:border-zinc-800 bg-base-200/50 dark:bg-zinc-900/50 flex flex-wrap gap-2">
                    @foreach($attachments as $index => $file)
                        <div class="flex items-center gap-2 bg-base-100 dark:bg-zinc-800 px-3 py-1.5 rounded-lg text-xs border border-base-300 dark:border-zinc-700">
                            <x-icon name="o-paper-clip" class="w-4 h-4 text-primary" />
                            <span class="truncate max-w-[150px] font-medium">{{ $file->getClientOriginalName() }}</span>
                            <button wire:click="removeAttachment({{ $index }})" class="text-error hover:text-error/80 font-bold ml-1">&times;</button>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Composer Input Area -->
            <div class="p-2 md:p-4 border-t border-base-200 dark:border-zinc-800 bg-base-100 dark:bg-zinc-900">
                <form wire:submit="sendMessage" class="flex items-center gap-1 md:gap-2">
                    <label class="btn btn-ghost btn-sm btn-circle text-base-content/70 hover:text-primary cursor-pointer shrink-0" tooltip="{{ __('Attach files (Images, Videos, Docs)') }}">
                        <x-icon name="o-paper-clip" class="w-5 h-5" />
                        <input type="file" wire:model="attachments" multiple class="hidden" />
                    </label>

                    <input 
                        type="text" 
                        wire:model="messageText" 
                        placeholder="{{ __('Type a message...') }}" 
                        class="input input-sm md:input-md input-bordered flex-1 rounded-xl bg-base-200/50 dark:bg-zinc-800/50 focus:outline-none focus:border-primary"
                    />

                    <x-button type="submit" icon="o-paper-airplane" class="btn-primary btn-sm md:btn-md rounded-xl shrink-0" />
                </form>
            </div>
        @else
            <div class="h-full flex flex-col items-center justify-center text-center p-6 md:p-8 text-base-content/60">
                <x-icon name="o-chat-bubble-left-right" class="w-12 h-12 md:w-16 md:h-16 mb-4 text-primary/40" />
                <h3 class="text-lg md:text-xl font-bold text-base-content mb-1">{{ __('Select a Channel or Chat') }}</h3>
                <p class="max-w-md text-sm">{{ __('Choose a team chat, project group, or direct message to start messaging.') }}</p>
                <!-- Mobile: tap to browse channels -->
                <button class="md:hidden mt-4 btn btn-primary btn-sm gap-2" wire:click="$set('showMobileSidebar', true)">
                    <x-icon name="o-chat-bubble-left-right" class="w-4 h-4" />
                    {{ __('Browse Channels') }}
                </button>
            </div>
        @endif
    </div>

    <!-- Modal: New Direct 1-on-1 Chat -->
    <x-modal wire:model="showDirectModal" title="{{ __('Start Direct Chat') }}">
        <div class="py-2 flex flex-col gap-2 max-h-96 overflow-y-auto">
            @forelse($this->allUsers as $u)
                <button 
                    wire:click="startDirectChat({{ $u->id }})" 
                    class="flex items-center gap-3 p-3 rounded-lg hover:bg-base-200 dark:hover:bg-zinc-800 text-left transition-colors">
                    <div class="w-9 h-9 rounded-full bg-primary/20 text-primary flex items-center justify-center font-bold text-xs">
                        {{ $u->initials() }}
                    </div>
                    <div>
                        <div class="font-medium text-sm text-base-content">{{ $u->name }}</div>
                        <div class="text-xs text-base-content/60">{{ $u->email ?? $u->mobile }}</div>
                    </div>
                </button>
            @empty
                <div class="text-sm text-base-content/50 p-4 text-center">{{ __('No other users found.') }}</div>
            @endforelse
        </div>
        <x-slot:actions>
            <x-button label="{{ __('Cancel') }}" @click="$wire.showDirectModal = false" />
        </x-slot:actions>
    </x-modal>

    <!-- Modal: Create Custom Group Chat -->
    <x-modal wire:model="showGroupModal" title="{{ __('Create Custom Group Chat') }}">
        <div class="flex flex-col gap-4 py-2">
            <x-input label="{{ __('Group Name') }}" wire:model="newGroupName" placeholder="{{ __('e.g., Solar Installation Taskforce') }}" />

            <div>
                <label class="label text-sm font-medium text-base-content">{{ __('Select Members') }}</label>
                <div class="max-h-48 overflow-y-auto border border-base-300 dark:border-zinc-700 rounded-lg p-2 flex flex-col gap-1">
                    @foreach($this->allUsers as $u)
                        <label class="flex items-center gap-2 p-1.5 hover:bg-base-200 dark:hover:bg-zinc-800 rounded cursor-pointer text-sm">
                            <input type="checkbox" wire:model="selectedUserIds" value="{{ $u->id }}" class="checkbox checkbox-primary checkbox-sm" />
                            <span>{{ $u->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        <x-slot:actions>
            <x-button label="{{ __('Cancel') }}" @click="$wire.showGroupModal = false" />
            <x-button label="{{ __('Create Group') }}" class="btn-primary" wire:click="createCustomGroup" />
        </x-slot:actions>
    </x-modal>
</div>

