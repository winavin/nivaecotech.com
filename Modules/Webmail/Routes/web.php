<?php

use Illuminate\Support\Facades\Route;

Route::prefix('emails')->name('emails.')->group(function () {
    Route::livewire('/', 'pages::emails')->name('index');
    Route::livewire('/settings', 'pages::email-accounts')->name('settings');
});
