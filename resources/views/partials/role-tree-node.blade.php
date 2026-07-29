@props(['role', 'depth' => 0, 'departmentId' => null])

@php
    $children = $role->children;
    if ($departmentId) {
        $children = $children->where('department_id', $departmentId);
    }
    $hasChildren = $children->count() > 0;

    $userCount = $role->users->count();
    if ($userCount > 0) {
        $userNames = $role->users->take(5)->pluck('name')->implode(', ');
        if ($userCount > 5) {
            $userNames .= ' +' . ($userCount - 5);
        }
        $subtitle = '👤 ' . $userNames;
    } else {
        $subtitle = 'No users assigned to this role';
    }
@endphp

<div x-data="{ open: true }" class="relative pl-4 md:pl-6 border-l-2 border-primary/30 hover:border-primary transition-colors my-3">
    <!-- Role List Item -->
    <x-list-item
        :item="[
            'title' => $role->name,
            'subtitle' => $subtitle,
        ]"
        value="title"
        sub-value="subtitle"
        no-separator
        class="bg-base-100 dark:bg-zinc-900 p-3 rounded-xl border border-neutral-200 dark:border-neutral-700 shadow-sm hover:shadow-md transition-all"
    >
        <x-slot:avatar>
            <div class="flex items-center gap-1">
                @if($hasChildren)
                    <button @click="open = !open" class="btn btn-xs btn-ghost p-1 text-base-content/70 hover:text-primary transition-transform duration-200" title="Toggle Sub-Tree">
                        <svg x-show="open" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        <svg x-show="!open" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                @else
                    <button class="btn btn-xs btn-ghost p-1 invisible pointer-events-none" aria-hidden="true">
                        <svg class="w-4 h-4" viewBox="0 0 24 24"></svg>
                    </button>
                @endif

                <div class="avatar placeholder">
                    <div class="bg-primary/20 text-primary rounded-full w-8 h-8 flex items-center justify-center font-bold text-xs border border-primary/30">
                        🛡️
                    </div>
                </div>
            </div>
        </x-slot:avatar>

        <x-slot:value>
            <a href="{{ route('roles.show', $role->id) }}" wire:navigate class="text-base font-extrabold text-base-content hover:text-primary hover:underline" title="View Role Details">
                {{ $role->name }}
            </a>
        </x-slot:value>

        <x-slot:actions>
            @if($role->slug === 'super-admin' || $role->slug === 'super-administrator')
                <span class="badge badge-warning badge-sm font-semibold">System Super Administrator</span>
            @endif

            @if($role->department)
                <span class="badge badge-outline badge-sm">🏢 {{ $role->department->name }}</span>
            @else
                <span class="badge badge-ghost badge-sm">🌐 Global Role</span>
            @endif
        </x-slot:actions>
    </x-list-item>

    <!-- Recursive Render Children -->
    @if($hasChildren)
        <div x-show="open" x-collapse.duration.200ms class="space-y-2 mt-2">
            @foreach($children as $childRole)
                @include('partials.role-tree-node', ['role' => $childRole, 'depth' => $depth + 1, 'departmentId' => $departmentId])
            @endforeach
        </div>
    @endif
</div>
