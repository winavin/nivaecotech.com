<?php

use App\Models\Project;
use App\Models\Testimonial;
use Database\Seeders\PortfolioProjectSeeder;
use Database\Seeders\TestimonialSeeder;

test('returns a successful response and contains login link in guest footer', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee(route('login'), false)
        ->assertSee('Ajay Mundada')
        ->assertSee('Ayush Agarwal')
        ->assertSee('Dr. Sudhir Muthyala')
        ->assertSee('Aniruddha Pandit')
        ->assertSee('Deepak Mundada')
        ->assertSee('Raj Pandit')
        ->assertSee('Assistant Manager – Projects (Design & Execution)')
        ->assertSee('150+ Rooftop clients, totaling 175+ satisfied clients across India')
        ->assertSee('150<sup>+</sup></div><div class="stat-cap">Rooftop Clients</div>', false)
        ->assertSee('175<sup>+</sup></div><div class="stat-cap">Satisfied Clients</div>', false);
});

test('welcome page renders infinite scrolling client logos section below hero', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('hero-marquee-section', false)
        ->assertSee('Trusted by 200+ Leading Industrial Enterprises Across India', false)
        ->assertSee(asset('images/clients/menon-pistons.jpg'), false)
        ->assertSee(asset('images/clients/finolex-plasson.jpg'), false);
});

test('welcome page renders verified client testimonials and excludes removed reviews', function () {
    if (Testimonial::count() === 0) {
        $this->seed(TestimonialSeeder::class);
    }

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('Amit Deshpande')
        ->assertSee('Menon Pistons Ltd.')
        ->assertSee('Milind Dhopeshwarkar')
        ->assertSee('Menon Piston Rings Pvt. Ltd.')
        ->assertSee('Sambhav Chowdhary')
        ->assertSee('Sanstar Ltd.')
        ->assertSee('Ravindra Joshi')
        ->assertSee('Precision Camshafts Limited')
        ->assertSee('Vijay Jadhav')
        ->assertSee('Finolex Plasson Industries')
        ->assertSee('Chandrashekhar Dolli')
        ->assertSee('Mayura Steels Pvt. Ltd.')
        ->assertSee('Dr. Rahul Shinde')
        ->assertSee('Siddhivinayak Hospital')
        ->assertSee('Dhananjay Shedbale')
        ->assertSee('Deeksha Exports Pvt. Ltd.')
        ->assertSee('Niraj Zanwar')
        ->assertSee('Kasturi Foundry')
        ->assertDontSee('Mahesh Bajaj')
        ->assertDontSee('R. K. Shrivastava');
});

test('welcome page renders newly added rooftop and open access clients in marquee scroller', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('MAKS')
        ->assertSee('Shri Power - SP College')
        ->assertSee('Armee')
        ->assertSee('Vikran')
        ->assertSee('JMR')
        ->assertSee('Mungi')
        ->assertSee('EPIC')
        ->assertSee('Trent')
        ->assertSee(asset('images/clients/maks.png'), false)
        ->assertSee(asset('images/clients/trent.png'), false);
});

test('rooftop portfolio page renders newly added rooftop clients', function () {
    if (Project::where('system_type', 'rooftop')->count() === 0) {
        $this->seed(PortfolioProjectSeeder::class);
    }

    $response = $this->get(route('guest.portfolio.rooftop'));

    $response->assertOk()
        ->assertSee('MAKS')
        ->assertSee('SHRI POWER- SP COLLEGE')
        ->assertSee(asset('images/clients/maks.png'), false)
        ->assertSee(asset('images/clients/shri-power-sp-college.png'), false);
});

test('solar parks portfolio page renders open access clients and category filter', function () {
    if (Project::where('system_type', 'solar_park')->count() === 0) {
        $this->seed(PortfolioProjectSeeder::class);
    }

    $response = $this->get(route('guest.portfolio.solar-parks'));

    $response->assertOk()
        ->assertSee('ARMEE')
        ->assertSee('VIKRAN')
        ->assertSee('JMR')
        ->assertSee('MUNGI')
        ->assertSee('EPIC')
        ->assertSee('TRENT')
        ->assertSee('Open Access Solar')
        ->assertSee(asset('images/clients/armee.png'), false)
        ->assertSee(asset('images/clients/vikran.png'), false)
        ->assertSee(asset('images/clients/jmr.png'), false)
        ->assertSee(asset('images/clients/mungi.png'), false)
        ->assertSee(asset('images/clients/epic.png'), false)
        ->assertSee(asset('images/clients/trent.png'), false);
});

test('header renders ISO certificate trigger button and closable modal with certificate image', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('id="isoModalTrigger"', false)
        ->assertSee('id="mobileIsoModalTrigger"', false)
        ->assertSee('id="isoCertificateModal"', false)
        ->assertSee('id="isoModalCloseBtn"', false)
        ->assertSee(asset('images/iso-certificate.jpg'), false)
        ->assertSee('ISO 9001:2015 Certified')
        ->assertSee('IN63525A');

    expect(file_exists(public_path('images/iso-certificate.jpg')))->toBeTrue();
});
