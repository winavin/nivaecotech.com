<?php

use App\Models\User;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;

new #[Title('User Profile')] class extends Component {
    use Toast;

    public User $user;

    public function mount(User $user): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403, 'Unauthorized access. Only administrators can view user profiles.');
        $this->user = $user->load(['roles', 'managedProjects', 'assignedLeads']);
    }

    public function deleteUser(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403, 'Unauthorized access.');

        if ($this->user->id === auth()->id()) {
            $this->error('You cannot delete your own user account.');
            return;
        }

        if ($this->user->isSuperAdmin()) {
            $this->error('Super Admin accounts cannot be deleted.');
            return;
        }

        $name = $this->user->name;
        $this->user->delete();
        $this->success("User account '{$name}' deleted successfully.");
        $this->redirect(route('users.index'), navigate: true);
    }
}; ?>

<div class="w-full space-y-6">
    <x-header title="{{ $this->user->name }}" subtitle="User Profile, Role & Activity" separator>
        <x-slot:actions>
            <x-button label="Back to Users" icon="o-arrow-left" class="btn-ghost btn-sm" :link="route('users.index')" wire:navigate />
            @if(!$this->user->isSuperAdmin() || auth()->user()?->isSuperAdmin())
                <x-button label="Edit User Profile" icon="o-pencil" class="btn-outline btn-primary btn-sm" :link="route('users.edit', $this->user->id)" wire:navigate />
            @endif
            @if($this->user->id !== auth()->id() && !$this->user->isSuperAdmin())
                <x-button label="Delete" icon="o-trash" class="btn-outline btn-error btn-sm" wire:click="deleteUser" wire:confirm="Are you sure you want to delete user '{{ $this->user->name }}'? This action cannot be undone." />
            @endif
        </x-slot:actions>
    </x-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main User Info -->
        <x-card class="lg:col-span-1 border border-neutral-200 dark:border-neutral-700 space-y-4">
            <h3 class="text-base font-bold border-b border-neutral-200 dark:border-neutral-700 pb-2">Profile Overview</h3>

            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-gray-400 uppercase font-semibold block">Email Address</span>
                    <span class="font-bold text-base-content">{{ $this->user->email ?? 'N/A' }}</span>
                </div>

                <div>
                    <span class="text-gray-400 uppercase font-semibold block">Mobile Number</span>
                    <span class="font-bold text-base-content">{{ $this->user->mobile ?? 'N/A' }}</span>
                </div>

                <div>
                    <span class="text-gray-400 uppercase font-semibold block">Assigned Roles</span>
                    <div class="flex items-center gap-1 flex-wrap mt-1">
                        @forelse($this->user->roles as $r)
                            <span class="badge badge-primary badge-sm font-semibold">{{ $r->name }}</span>
                        @empty
                            <span class="text-gray-400 italic">No Roles Assigned</span>
                        @endforelse
                    </div>
                </div>

                <div>
                    <span class="text-gray-400 uppercase font-semibold block">Super Administrator Privilege</span>
                    @if($this->user->isSuperAdmin())
                        <span class="badge badge-error badge-sm font-bold mt-1">Super Administrator</span>
                    @else
                        <span class="badge badge-ghost badge-sm mt-1">Standard User</span>
                    @endif
                </div>

                <div>
                    <span class="text-gray-400 uppercase font-semibold block">Portal Login Privilege</span>
                    @if($this->user->canLogin())
                        <span class="badge badge-success badge-sm font-semibold mt-1 gap-1">
                            <x-icon name="o-check-circle" class="w-3.5 h-3.5" /> Login Allowed
                        </span>
                    @else
                        <span class="badge badge-error badge-sm font-semibold mt-1 gap-1">
                            <x-icon name="o-x-circle" class="w-3.5 h-3.5" /> Login Disabled
                        </span>
                    @endif
                </div>

                <div>
                    <span class="text-gray-400 uppercase font-semibold block">Account Created</span>
                    <span class="font-medium text-base-content">{{ $this->user->created_at->format('M d, Y') }}</span>
                </div>
            </div>
        </x-card>

        <!-- Managed Projects & Assigned Leads -->
        <x-card class="lg:col-span-2 border border-neutral-200 dark:border-neutral-700 space-y-6">
            <div>
                <h3 class="text-base font-bold border-b border-neutral-200 dark:border-neutral-700 pb-2 flex items-center justify-between">
                    <span>Managed Solar Projects</span>
                    <span class="badge badge-info badge-sm">{{ $this->user->managedProjects->count() }}</span>
                </h3>

                <div class="space-y-2 mt-3 text-xs">
                    @forelse($this->user->managedProjects as $project)
                        <a href="{{ route('projects.show', $project->id) }}" wire:navigate class="flex items-center justify-between p-3 bg-base-200/50 rounded-xl hover:bg-base-200 transition">
                            <div>
                                <span class="font-bold text-sm text-info block">{{ $project->code }} - {{ $project->name }}</span>
                                <span class="text-gray-400 block">{{ $project->client_name }}</span>
                            </div>
                            <span class="badge badge-ghost badge-sm capitalize">{{ $project->status_label }}</span>
                        </a>
                    @empty
                        <p class="text-xs text-gray-400 italic">No projects assigned as Project Manager.</p>
                    @endforelse
                </div>
            </div>

            <div>
                <h3 class="text-base font-bold border-b border-neutral-200 dark:border-neutral-700 pb-2 flex items-center justify-between">
                    <span>Assigned Lead Opportunities</span>
                    <span class="badge badge-success badge-sm">{{ $this->user->assignedLeads->count() }}</span>
                </h3>

                <div class="space-y-2 mt-3 text-xs">
                    @forelse($this->user->assignedLeads as $lead)
                        <a href="{{ route('leads.show', $lead->id) }}" wire:navigate class="flex items-center justify-between p-3 bg-base-200/50 rounded-xl hover:bg-base-200 transition">
                            <div>
                                <span class="font-bold text-sm text-base-content block">{{ $lead->name }}</span>
                                <span class="text-gray-400 block">{{ $lead->clientBusiness?->name ?? 'No Client' }}</span>
                            </div>
                            <span class="font-bold text-emerald-600">₹{{ number_format($lead->estimated_value ?? 0, 2) }}</span>
                        </a>
                    @empty
                        <p class="text-xs text-gray-400 italic">No leads assigned to this user.</p>
                    @endforelse
                </div>
            </div>
        </x-card>
    </div>
</div>
