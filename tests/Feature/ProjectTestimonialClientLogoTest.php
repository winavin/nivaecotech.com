<?php

use App\Models\ClientBusiness;
use App\Models\Project;
use App\Models\Testimonial;
use Database\Seeders\ClientSeeder;
use Database\Seeders\TestimonialSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

test('projects and testimonials tables have client_business_id column', function () {
    expect(Schema::hasColumn('projects', 'client_business_id'))->toBeTrue()
        ->and(Schema::hasColumn('testimonials', 'client_business_id'))->toBeTrue();
});

test('project resolves logo from associated client business spatie media', function () {
    $client = ClientBusiness::factory()->create([
        'name' => 'SolarTech Industrial',
    ]);

    // Attach fake Spatie logo to ClientBusiness
    $logoFile = UploadedFile::fake()->image('solartech-logo.jpg', 300, 100);
    $media = $client->addMedia($logoFile)
        ->toMediaCollection('logo');

    $project = Project::create([
        'client_business_id' => $client->id,
        'code' => 'PRJ-TEST-001',
        'name' => 'SolarTech 5MW Rooftop',
        'type' => 'capex',
        'system_type' => 'rooftop',
        'client_name' => 'SolarTech Industrial',
        'location' => 'Pune, Maharashtra',
        'capacity_kwp' => 5000,
        'status' => 'completed',
        'publish_status' => 'published',
    ]);

    expect($project->clientBusiness)->not->toBeNull()
        ->and($project->clientBusiness->id)->toBe($client->id)
        ->and($project->logo_url)->toBe($media->getUrl());

    expect($client->projects->pluck('id'))->toContain($project->id);
});

test('testimonial resolves logo from associated client business spatie media', function () {
    $client = ClientBusiness::factory()->create([
        'name' => 'Apex Manufacturing',
    ]);

    $logoFile = UploadedFile::fake()->image('apex-logo.jpg', 300, 100);
    $media = $client->addMedia($logoFile)
        ->toMediaCollection('logo');

    $testimonial = Testimonial::create([
        'client_business_id' => $client->id,
        'author' => 'Vikram Malhotra',
        'role' => 'COO',
        'company' => 'Apex Manufacturing',
        'quote' => 'Exceptional solar EPC performance by Niva Ecotech.',
        'rating' => 5,
        'row' => 1,
        'sort_order' => 1,
        'is_active' => true,
        'status' => 'published',
    ]);

    expect($testimonial->clientBusiness)->not->toBeNull()
        ->and($testimonial->clientBusiness->id)->toBe($client->id)
        ->and($testimonial->logo_url)->toBe($media->getUrl());

    expect($client->testimonials->pluck('id'))->toContain($testimonial->id);
});

test('seeders link testimonials to client businesses with spatie logos', function () {
    $this->seed(ClientSeeder::class);
    $this->seed(TestimonialSeeder::class);

    $menonTestimonial = Testimonial::where('company', 'Menon Pistons Ltd.')->first();
    expect($menonTestimonial)->not->toBeNull()
        ->and($menonTestimonial->client_business_id)->not->toBeNull();

    $client = $menonTestimonial->clientBusiness;
    expect($client)->not->toBeNull()
        ->and($client->name)->toBe('Menon Pistons')
        ->and($menonTestimonial->logo_url)->not->toBeNull()
        ->and($menonTestimonial->logo_url)->toBe($client->getFirstMediaUrl('logo'));
});
