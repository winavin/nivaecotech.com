<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.guest.welcome')->name('home');

Route::prefix('services')->name('guest.services.')->group(function () {
    Route::view('solar-park-development', 'pages.guest.solar-park-development')->name('solar-park-development');
    Route::view('rooftop-solar-epc', 'pages.guest.rooftop-solar-epc')->name('rooftop-solar-epc');
    Route::view('operations-maintenance', 'pages.guest.operations-maintenance')->name('operations-maintenance');
    Route::view('fund-raising', 'pages.guest.fund-raising')->name('fund-raising');
    Route::view('project-consulting', 'pages.guest.project-consulting')->name('project-consulting');
});

Route::prefix('portfolio')->name('guest.portfolio.')->group(function () {
    Route::view('solar-parks', 'pages.guest.portfolio-solar-parks')->name('solar-parks');
    Route::view('rooftop', 'pages.guest.portfolio-rooftop')->name('rooftop');
});

Route::view('contact', 'pages.guest.contact')->name('guest.contact');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::livewire('projects', 'pages::projects')->name('projects.index');
    Route::livewire('projects/{project}', 'pages::project-show')->name('projects.show');
    Route::livewire('projects/{project}/edit', 'pages::project-edit')->name('projects.edit');

    // Client Businesses & Leads (All Users)
    Route::livewire('client-businesses', 'pages::client-businesses')->name('client-businesses.index');
    Route::livewire('client-businesses/{clientBusiness}', 'pages::client-business-show')->name('client-businesses.show');
    Route::livewire('client-businesses/{clientBusiness}/edit', 'pages::client-business-edit')->name('client-businesses.edit');
    Route::livewire('leads', 'pages::leads')->name('leads.index');
    Route::livewire('leads/kanban', 'pages::leads-kanban')->name('leads.kanban');
    Route::livewire('leads/{lead}', 'pages::lead-show')->name('leads.show');

    // Products & Pipelines (Super Admin)
    Route::livewire('products', 'pages::products')->name('products.index');
    Route::livewire('products/{product}', 'pages::product-show')->name('products.show');
    Route::livewire('pipelines', 'pages::pipelines')->name('pipelines.index');
    Route::livewire('pipelines/create', 'pages::pipeline-create')->name('pipelines.create');
    Route::livewire('pipelines/{pipeline}', 'pages::pipeline-show')->name('pipelines.show');
    Route::livewire('pipelines/{pipeline}/edit', 'pages::pipeline-edit')->name('pipelines.edit');

    Route::livewire('teams', 'pages::teams')->name('teams.index');
    Route::livewire('teams/create', 'pages::team-create')->name('teams.create');
    Route::livewire('teams/{team}', 'pages::team-show')->name('teams.show');
    Route::livewire('teams/{team}/edit', 'pages::team-edit')->name('teams.edit');
    Route::livewire('roles', 'pages::roles')->name('roles.index');
    Route::livewire('roles/{role}', 'pages::role-show')->name('roles.show');
    Route::livewire('departments', 'pages::departments')->name('departments.index');
    Route::livewire('departments/{department}', 'pages::department-show')->name('departments.show');
    Route::livewire('users', 'pages::users')->name('users.index');
    Route::livewire('users/{user}', 'pages::user-show')->name('users.show');
    Route::livewire('users/{user}/edit', 'pages::user-edit')->name('users.edit');
    Route::livewire('tree-view', 'pages::tree-view')->name('tree-view.index');
});

require __DIR__.'/settings.php';
