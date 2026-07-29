@props(['node', 'depth' => 0, 'departmentId' => null])

@php
    /** @var \App\Models\Position $node */
    if ($departmentId) {
        $children = $node->children->where('department_id', $departmentId);
    } else {
        $children = $node->children;
    }
    $userCount = $node->users->count();
    $hasChildren = $children->count() > 0;
@endphp

<div x-data="{ open: true }" class="relative pl-4 md:pl-8 border-l-2 border-primary/20 hover:border-primary transition-colors my-3">
    @if($userCount > 0)
        @foreach($node->users->take(5) as $u)
            <x-list-item
                :item="[
                    'title' => $u->name,
                    'subtitle' => $node->role?->name ?? $node->name,
                ]"
                value="title"
                sub-value="subtitle"
                no-separator
                class="bg-base-100 dark:bg-zinc-800/80 p-3 rounded-xl border border-neutral-200 dark:border-neutral-700 shadow-sm hover:shadow-md transition-all my-1.5"
            >
                <x-slot:avatar>
                    <div class="flex items-center gap-1">
                        @if($hasChildren && $loop->first)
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
                                👤
                            </div>
                        </div>
                    </div>
                </x-slot:avatar>

                <x-slot:sub-value>
                    @if($node->role)
                        <a href="{{ route('roles.show', $node->role_id) }}" wire:navigate class="text-xs text-base-content/70 hover:text-primary hover:underline font-medium">
                            {{ $node->role->name }}
                        </a>
                    @else
                        <span class="text-xs text-base-content/50">{{ $node->name }}</span>
                    @endif
                </x-slot:sub-value>

                <x-slot:actions>
                    @if($node->department)
                        <span class="badge badge-outline badge-sm">🏢 {{ $node->department->name }}</span>
                    @else
                        <span class="badge badge-ghost badge-sm">🌐 Global Seat</span>
                    @endif

                    @if($userCount > 5 && $loop->last)
                        <span class="badge badge-primary badge-sm font-bold">
                            +{{ $userCount - 5 }}
                        </span>
                    @endif
                </x-slot:actions>
            </x-list-item>
        @endforeach
    @else
        <x-list-item
            :item="[
                'title' => $node->name . ' (Vacant)',
                'subtitle' => $node->role?->name ?? 'No Role Assigned',
            ]"
            value="title"
            sub-value="subtitle"
            no-separator
            class="bg-base-100 dark:bg-zinc-800/80 p-3 rounded-xl border border-neutral-200 dark:border-neutral-700/80 shadow-sm hover:shadow-md transition-all opacity-80"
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
                        <div class="bg-base-200 text-base-content/50 rounded-full w-8 h-8 flex items-center justify-center font-bold text-xs">
                            💼
                        </div>
                    </div>
                </div>
            </x-slot:avatar>

            <x-slot:sub-value>
                @if($node->role)
                    <a href="{{ route('roles.show', $node->role_id) }}" wire:navigate class="text-xs text-base-content/70 hover:text-primary hover:underline font-medium">
                        {{ $node->role->name }}
                    </a>
                @else
                    <span class="text-xs text-base-content/50">No Role Assigned</span>
                @endif
            </x-slot:sub-value>

            <x-slot:actions>
                @if($node->department)
                    <span class="badge badge-outline badge-sm">🏢 {{ $node->department->name }}</span>
                @else
                    <span class="badge badge-ghost badge-sm">🌐 Global Seat</span>
                @endif
            </x-slot:actions>
        </x-list-item>
    @endif

    <!-- Recursive Render Children -->
    @if($hasChildren)
        <div x-show="open" x-collapse.duration.200ms class="space-y-2 mt-2">
            @foreach($children as $childNode)
                @include('partials.tree-node', ['node' => $childNode, 'depth' => $depth + 1, 'departmentId' => $departmentId])
            @endforeach
        </div>
    @endif
</div>
