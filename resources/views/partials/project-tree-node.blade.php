@php
    /** @var \App\Models\ProjectUserPosition $node */
@endphp

<div class="relative pl-4 md:pl-8 border-l-2 border-primary/30 hover:border-primary transition-colors my-3"
     x-data="{ isHovered: false }"
     x-on:dragover.prevent="isHovered = true"
     x-on:dragleave="isHovered = false"
     x-on:drop.prevent.stop="
        isHovered = false;
        let dataRaw = event.dataTransfer.getData('text/plain');
        let data = null;
        try { data = JSON.parse(dataRaw); } catch(e) {}
        if (!data) {
            let uId = event.dataTransfer.getData('userId');
            let nId = event.dataTransfer.getData('nodeId');
            if (uId) data = { type: 'user', id: parseInt(uId) };
            else if (nId) data = { type: 'node', id: parseInt(nId) };
        }
        if (data && data.type === 'user') {
            $wire.assignUserToProjectNode(data.id, {{ $node->id }});
        } else if (data && data.type === 'node' && data.id != {{ $node->id }}) {
            $wire.reparentProjectUser(data.id, {{ $node->id }});
        }
     ">
    <!-- Node Card -->
    <div class="bg-base-100 dark:bg-zinc-800/90 p-4 rounded-xl border border-neutral-200 dark:border-neutral-700 shadow-sm hover:shadow-md transition-all space-y-3"
         :class="{ 'ring-2 ring-primary bg-primary/5': isHovered }">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2">
                    <!-- Draggable Handle -->
                    <span class="cursor-grab active:cursor-grabbing text-gray-400 hover:text-primary text-base"
                          draggable="true"
                          x-on:dragstart="
                            event.dataTransfer.setData('text/plain', JSON.stringify({ type: 'node', id: {{ $node->id }} }));
                            event.dataTransfer.setData('nodeId', {{ $node->id }});
                          "
                          title="Drag to reparent node under another seat">
                        ⋮⋮
                    </span>

                    <span class="text-base font-extrabold text-base-content">👤 {{ $node->user->name }}</span>
                </div>


            </div>

            <!-- Action Buttons for Node -->
            <div class="flex items-center gap-1">
                <x-button icon="o-plus" class="btn-xs btn-outline btn-primary" wire:click="openAddChildSeatModal({{ $node->id }})" title="Add employee reporting to {{ $node->user->name }}" />
                <x-button icon="o-pencil" class="btn-xs btn-ghost" wire:click="openEditSeatModal({{ $node->id }})" title="Change reporting parent" />
                <x-button icon="o-trash" class="btn-xs btn-ghost text-error" wire:click="removeProjectUser({{ $node->id }})" wire:confirm="Remove {{ $node->user->name }} from this project tree?" title="Remove user from project" />
            </div>
        </div>
    </div>

    <!-- Drop Zone to drop child node or user directly under this node -->
    <div class="my-1 py-1 text-center border-2 border-dashed border-neutral-200 dark:border-neutral-800 hover:border-primary/50 rounded-lg text-[11px] text-gray-400 transition-all cursor-pointer"
         x-data="{ isDropTarget: false }"
         x-on:dragover.prevent="isDropTarget = true"
         x-on:dragleave="isDropTarget = false"
         x-on:drop.prevent.stop="
            isDropTarget = false;
            let dataRaw = event.dataTransfer.getData('text/plain');
            let data = null;
            try { data = JSON.parse(dataRaw); } catch(e) {}
            if (!data) {
                let uId = event.dataTransfer.getData('userId');
                let nId = event.dataTransfer.getData('nodeId');
                if (uId) data = { type: 'user', id: parseInt(uId) };
                else if (nId) data = { type: 'node', id: parseInt(nId) };
            }
            if (data && data.type === 'user') {
                $wire.assignUserToProjectNode(data.id, {{ $node->id }});
            } else if (data && data.type === 'node' && data.id != {{ $node->id }}) {
                $wire.reparentProjectUser(data.id, {{ $node->id }});
            }
         "
         :class="{ 'border-primary bg-primary/10 text-primary font-bold': isDropTarget }">
        + Drop employee here to report to {{ $node->user->name }}
    </div>

    <!-- Recursive Children -->
    @if($node->children->count() > 0)
        <div class="space-y-2">
            @foreach($node->children as $childNode)
                @include('partials.project-tree-node', ['node' => $childNode])
            @endforeach
        </div>
    @endif
</div>
