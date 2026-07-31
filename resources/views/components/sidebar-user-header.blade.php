@auth
    <div {{ $attributes->merge(['class' => 'px-3 py-2 border-b border-base-200 dark:border-zinc-800']) }}>
        <x-list-item 
            :item="auth()->user()"
            sub-value="{{ auth()->user()->currentTeam?->name ?? __('No Team') }}"
            no-separator
            class="p-1 rounded-lg hover:bg-base-200/50 dark:hover:bg-zinc-800/50 transition-colors"
        >
            <x-slot:avatar>
                <x-avatar :image="auth()->user()->avatar_url" class="!w-10 !h-10 rounded-full object-cover" />
            </x-slot:avatar>
            <x-slot:actions>
                <form method="POST" action="{{ route('logout') }}" class="inline-flex items-center">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-circle btn-sm text-error hover:bg-error/10" title="{{ __('Log out') }}" data-test="logout-button">
                        <x-icon name="o-arrow-right-start-on-rectangle" class="w-5 h-5" />
                    </button>
                </form>
            </x-slot:actions>
        </x-list-item>
    </div>
@endauth