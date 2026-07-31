<?php

use Illuminate\Support\Facades\Route;

Route::prefix('chat')->name('chat.')->group(function () {
    Route::livewire('/rooms/{room?}', 'pages::employee.chat.index')->name('room');
    Route::livewire('/{type}/{id}', 'pages::employee.chat.index')->name('entity');
    Route::livewire('/{room?}', 'pages::employee.chat.index')->name('index');
});
