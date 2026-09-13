<div>
    @if(count($roles) > 1)
        <div class="px-3 py-2 border-b border-base-200 dark:border-zinc-800">
            <x-select
                icon="o-shield-check"
                wire:model.live="selectedRoleId"
                :options="$roles"
                option-value="id"
                option-label="name"
                placeholder="{{ __('Select Role') }}"
                class="select-sm w-full bg-base-100 dark:bg-zinc-900 border-base-200 dark:border-zinc-800 text-xs font-medium"
            />
        </div>
    @endif
</div>
