<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::guest.welcome')->name('home');
Route::any('register', fn () => abort(404, 'Public registration is disabled.'));

Route::prefix('services')->name('guest.services.')->group(function () {
    Route::livewire('solar-park-development', 'pages::guest.solar-park-development')->name('solar-park-development');
    Route::livewire('rooftop-solar-epc', 'pages::guest.rooftop-solar-epc')->name('rooftop-solar-epc');
    Route::livewire('operations-maintenance', 'pages::guest.operations-maintenance')->name('operations-maintenance');
    Route::livewire('fund-raising', 'pages::guest.fund-raising')->name('fund-raising');
    Route::livewire('project-consulting', 'pages::guest.project-consulting')->name('project-consulting');
});

Route::prefix('portfolio')->name('guest.portfolio.')->group(function () {
    Route::livewire('solar-parks', 'pages::guest.portfolio-solar-parks')->name('solar-parks');
    Route::livewire('rooftop', 'pages::guest.portfolio-rooftop')->name('rooftop');
});

Route::livewire('contact', 'pages::guest.contact')->name('guest.contact');

Route::livewire('blogs', 'pages::guest.blogs.index')->name('guest.blogs.index');
Route::livewire('blogs/{blog:slug}', 'pages::guest.blogs.show')->name('guest.blogs.show');

Route::middleware(['auth'])->group(function () {
    Route::livewire('onboarding', 'pages::auth.onboarding')->name('onboarding');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('dashboard', 'pages::dashboard')->name('dashboard');

    // Blogs & Articles (All authenticated users manage their own; Super Admin manages all)
    Route::livewire('manage-blogs', 'pages::super-admin.blogs.index')->name('blogs.index');
    Route::livewire('manage-blogs/create', 'pages::super-admin.blogs.edit')->name('blogs.create');
    Route::livewire('manage-blogs/{blog}/edit', 'pages::super-admin.blogs.edit')->name('blogs.edit');
    Route::livewire('manage-blogs/{slug}', 'pages::super-admin.blogs.show')->name('blogs.show');

    // Client Businesses & Leads (Employee, Admin, Super Admin)
    Route::middleware(['user.type:employee,admin,super_admin'])->group(function () {
        Route::livewire('client-businesses', 'pages::employee.client-businesses.index')->name('client-businesses.index');
        Route::livewire('client-businesses/{clientBusiness}', 'pages::employee.client-businesses.show')->name('client-businesses.show');
        Route::livewire('client-businesses/{clientBusiness}/edit', 'pages::employee.client-businesses.edit')->name('client-businesses.edit');
        Route::livewire('leads', 'pages::employee.leads.index')->name('leads.index');
        Route::livewire('leads/kanban', 'pages::employee.leads.kanban')->name('leads.kanban');
        Route::livewire('leads/create', 'pages::employee.leads.create')->name('leads.create');
        Route::livewire('leads/{lead}', 'pages::employee.leads.show')->name('leads.show');
    });

    // Projects (Employee, Customer, Admin, Super Admin)
    Route::middleware(['user.type:employee,customer,admin,super_admin'])->group(function () {
        Route::livewire('projects', 'pages::employee.projects.index')->name('projects.index');
        Route::livewire('projects/{project}', 'pages::employee.projects.show')->name('projects.show');
        Route::livewire('projects/{project}/edit', 'pages::employee.projects.edit')->name('projects.edit');
    });

    // Administration & Management (Admin, Super Admin)
    Route::middleware(['user.type:admin,super_admin'])->group(function () {
        Route::livewire('products', 'pages::super-admin.products.index')->name('products.index');
        Route::livewire('products/{product}', 'pages::super-admin.products.show')->name('products.show');
        Route::livewire('manage-projects', 'pages::super-admin.projects.index')->name('super-admin.projects.index');
        Route::livewire('testimonials', 'pages::super-admin.testimonials.index')->name('testimonials.index');
        Route::livewire('pipelines', 'pages::super-admin.pipelines.index')->name('pipelines.index');
        Route::livewire('pipelines/create', 'pages::super-admin.pipelines.create')->name('pipelines.create');
        Route::livewire('pipelines/{pipeline}', 'pages::super-admin.pipelines.show')->name('pipelines.show');
        Route::livewire('pipelines/{pipeline}/edit', 'pages::super-admin.pipelines.edit')->name('pipelines.edit');

        Route::livewire('teams', 'pages::super-admin.teams.index')->name('teams.index');
        Route::livewire('teams/create', 'pages::super-admin.teams.create')->name('teams.create');
        Route::livewire('teams/{team}', 'pages::super-admin.teams.show')->name('teams.show');
        Route::livewire('teams/{team}/edit', 'pages::super-admin.teams.edit')->name('teams.edit');
        Route::livewire('roles', 'pages::super-admin.roles.index')->name('roles.index');
        Route::livewire('roles/{role}', 'pages::super-admin.roles.show')->name('roles.show');
        Route::livewire('departments', 'pages::super-admin.departments.index')->name('departments.index');
        Route::livewire('departments/{department}', 'pages::super-admin.departments.show')->name('departments.show');
        Route::livewire('users', 'pages::super-admin.users.index')->name('users.index');
        Route::livewire('users/verifications', 'pages::super-admin.verifications.index')->name('users.verifications');
        Route::livewire('users/create', 'pages::super-admin.users.create')->name('users.create');
        Route::livewire('users/{user}', 'pages::super-admin.users.show')->name('users.show');
        Route::livewire('users/{user}/edit', 'pages::super-admin.users.edit')->name('users.edit');
        Route::livewire('user-roles', 'pages::super-admin.user-roles.index')->name('user-roles.index');
        Route::livewire('tree-view', 'pages::super-admin.tree-view.index')->name('tree-view.index');
    });
});

require __DIR__.'/settings.php';
