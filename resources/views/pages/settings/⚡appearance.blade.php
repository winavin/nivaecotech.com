<?php

use Livewire\Component;
use Livewire\Attributes\Title;

new #[Title('Appearance settings')] class extends Component {
    //
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <h1 class="sr-only">{{ __('Appearance settings') }}</h1>

    <x-pages::settings.layout :heading="__('Appearance')" :subheading="__('Update the appearance settings for your account')">
        <div class="flex items-center gap-4 py-4">
            <span class="text-sm font-medium dark:text-white">{{ __('Toggle Theme') }}:</span>
            <x-theme-toggle class="btn btn-circle btn-outline" />
        </div>
    </x-pages::settings.layout>
</section>
