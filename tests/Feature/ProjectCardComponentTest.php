<?php

use App\Models\Project;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('project card renders single image project without carousel controls', function () {
    $project = Project::factory()->create([
        'name' => 'Single Image Solar Park',
        'location' => 'Pune, Maharashtra',
        'capacity_kwp' => 5000,
        'capacity_display' => '5.00 MWp',
        'execution_type' => 'Utility Scale',
        'publish_status' => 'published',
    ]);

    Livewire::test('project-card', ['project' => $project, 'showBadge' => true])
        ->assertSee('Single Image Solar Park')
        ->assertSee('Pune, Maharashtra')
        ->assertSee('5.00')
        ->assertSee('MWp')
        ->assertSee('Utility Scale')
        ->assertDontSee('portfolio-carousel-track')
        ->assertDontSee('portfolio-carousel-arrow');
});

test('project card renders multi-image carousel with pause on hover and infinite loop markup', function () {
    Storage::fake('public');

    $project = Project::factory()->create([
        'name' => 'Multi Image Solar Complex',
        'location' => 'Dhule, Maharashtra',
        'capacity_kwp' => 12000,
        'capacity_display' => '12.00 MWh',
        'execution_type' => 'Open Access',
        'publish_status' => 'published',
    ]);

    $file1 = UploadedFile::fake()->image('image1.jpg');
    $file2 = UploadedFile::fake()->image('image2.jpg');
    $file3 = UploadedFile::fake()->image('image3.jpg');

    $project->addMedia($file1)->toMediaCollection('images');
    $project->addMedia($file2)->toMediaCollection('images');
    $project->addMedia($file3)->toMediaCollection('images');

    $project->refresh();

    Livewire::test('project-card', ['project' => $project, 'showBadge' => true])
        ->assertSee('Multi Image Solar Complex')
        ->assertSee('Open Access')
        ->assertSee('portfolio-carousel-track')
        ->assertSee('portfolio-carousel-arrow')
        ->assertSee('portfolio-carousel-dots')
        ->assertDontSee('portfolio-carousel-count')
        ->assertSee('x-on:mouseenter="pauseCarousel()"', false)
        ->assertSee('x-on:mouseleave="resumeCarousel()"', false)
        ->assertSee('this.activeImage = (this.activeImage + 1) % this.totalImages', false)
        ->assertSee('12.00')
        ->assertSee('MWh');
});

test('project card supports array data source', function () {
    $data = [
        'title' => 'Array Solar Project',
        'location' => 'Nagpur, Maharashtra',
        'capacity' => '2.50',
        'unit' => 'MWp',
        'type' => 'Open Access',
        'images' => [
            asset('images/portfolio/solar-park-1.jpg'),
            asset('images/portfolio/solar-park-2.jpg'),
        ],
    ];

    Livewire::test('project-card', ['project' => $data, 'showBadge' => true])
        ->assertSee('Array Solar Project')
        ->assertSee('Nagpur, Maharashtra')
        ->assertSee('Open Access')
        ->assertSee('portfolio-carousel-track')
        ->assertSee('x-on:mouseenter="pauseCarousel()"', false);
});

test('solar parks portfolio page renders project cards', function () {
    $project = Project::factory()->create([
        'name' => 'Solar Park Showcase Alpha',
        'system_type' => 'solar_park',
        'execution_type' => 'Open Access',
        'publish_status' => 'published',
    ]);

    $response = $this->get(route('guest.portfolio.solar-parks'));

    $response->assertOk()
        ->assertSee('Solar Park Showcase Alpha')
        ->assertSee('portfolio-card');
});

test('rooftop portfolio page renders project cards', function () {
    $project = Project::factory()->create([
        'name' => 'Rooftop Showcase Omega',
        'system_type' => 'rooftop',
        'publish_status' => 'published',
    ]);

    $response = $this->get(route('guest.portfolio.rooftop'));

    $response->assertOk()
        ->assertSee('Rooftop Showcase Omega')
        ->assertSee('portfolio-card');
});
