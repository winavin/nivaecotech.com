<div>
    @if(count($teams) > 0)
        <x-select
            icon="o-user-group"
            wire:model.live="selectedTeamId"
            :options="$teams"
            option-value="id"
            option-label="name"
            placeholder="{{ __('Select Team') }}"
            class="select-sm w-full bg-base-100 dark:bg-zinc-900 border-base-200 dark:border-zinc-800 text-xs font-medium"
        />
    @endif
</div>
