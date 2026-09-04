<?php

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
        ->assertSee('Assistant Manager – Projects (Design & Execution)');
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
