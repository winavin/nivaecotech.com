<?php

test('returns a successful response and contains login link in guest footer', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee(route('login'), false)
        ->assertSeeInOrder([
            'Ajay Mundada',
            asset('images/team/ajay-mundada.jpeg'),
            'Ayush Agarwal',
            asset('images/team/ayush-agarwal.jpeg'),
            'Aniruddha Pandit',
            asset('images/team/aniruddha-pandit.jpeg'),
        ], false);
});

test('welcome page renders infinite scrolling client logos section below hero', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('hero-marquee-section', false)
        ->assertSee('Trusted by 25+ Leading Industrial Enterprises Across India')
        ->assertSee(asset('images/clients/menon-pistons.jpg'), false)
        ->assertSee(asset('images/clients/finolex-plasson.jpg'), false);
});
