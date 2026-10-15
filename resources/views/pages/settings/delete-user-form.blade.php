<?php

use Livewire\Component;

new class extends Component {}; ?>

<section class="mt-10 space-y-6">
    <div class="relative mb-5">
        <h3 class="text-lg font-semibold tracking-tight dark:text-white">{{ __('Delete account') }}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ __('Delete your account and all of its resources') }}</p>
    </div>

    <x-button class="btn-error" @click="$dispatch('open-delete-user-modal')" data-test="delete-user-button">
        {{ __('Delete account') }}
    </x-button>

    <livewire:pages::settings.delete-user-modal />
</section>
