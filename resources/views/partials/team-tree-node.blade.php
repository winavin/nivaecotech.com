@props(['node', 'depth' => 0, 'readOnly' => false])

@php
    $hasChildren = $node->children && $node->children->count() > 0;
    $title = $node->user?->name ?? 'Unknown User';
    $subtitle = $node->user?->email ?? 'No Email';
@endphp

<div x-data="{ open: true }" class="relative my-2 pl-3 md:pl-5 border-l-2 border-primary/30 hover:border-primary transition-colors">
    <x-list-item
        :item="[
            'title' => $title,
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
                    <div class="bg-primary/20 text-primary rounded-full w-8 h-8 flex items-center justify-center text-xs font-bold border border-primary/30">
                        <span>{{ $node->user?->initials() ?? 'U' }}</span>
                    </div>
                </div>
            </div>
        </x-slot:avatar>

        <x-slot:value>
            <div class="flex items-center gap-2">
                <span class="font-bold text-sm text-base-content">
                    👤 {{ $title }}
                </span>
                @if($depth === 0)
                    <span class="badge badge-primary badge-xs font-semibold">Root Lead</span>
                @endif
            </div>
        </x-slot:value>

        <x-slot:actions>
            @if(!($readOnly ?? false))
                <button wire:click="openAddMemberModal({{ $node->id }})" class="btn btn-xs btn-outline btn-primary flex items-center gap-1">
                    <x-icon name="o-plus" class="w-3 h-3" /> Add Child Member
                </button>
                <button wire:click="openEditMemberModal({{ $node->id }})" class="btn btn-xs btn-ghost text-base-content/70 hover:text-primary" title="Edit Node">
                    <x-icon name="o-pencil" class="w-3 h-3" />
                </button>
                <button wire:click="removeTeamMember({{ $node->id }})" wire:confirm="Remove {{ $node->user?->name }} from this team tree?" class="btn btn-xs btn-ghost text-error" title="Remove Member">
                    <x-icon name="o-trash" class="w-3 h-3" />
                </button>
            @else
                @if($node->parent && $node->parent->user)
                    <span class="badge badge-ghost badge-xs">Reports to {{ $node->parent->user->name }}</span>
                @else
                    <span class="badge badge-primary badge-xs">Root Lead</span>
                @endif
            @endif
        </x-slot:actions>
    </x-list-item>

    @if($hasChildren)
        <div x-show="open" x-collapse.duration.200ms class="mt-2 space-y-2">
            @foreach($node->children as $childNode)
                @include('partials.team-tree-node', ['node' => $childNode, 'depth' => $depth + 1, 'readOnly' => $readOnly ?? false])
            @endforeach
        </div>
    @endif
</div>
