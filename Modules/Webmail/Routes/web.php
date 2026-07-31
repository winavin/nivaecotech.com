<?php

use Illuminate\Support\Facades\Route;

Route::prefix('emails')->name('emails.')->group(function () {
    Route::livewire('/', 'pages::employee.emails.index')->name('index');
    Route::livewire('/settings', 'pages::super-admin.email-accounts.index')->name('settings');
});
