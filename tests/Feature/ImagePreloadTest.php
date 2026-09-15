<?php

test('homepage renders image preload links and preloader script in head without loading=lazy', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('<link rel="preload" as="image" href="'.asset('images/Logo.svg').'"', false)
        ->assertSee('<link rel="preload" as="image" href="'.asset('images/about-solar-farm.jpg').'"', false)
        ->assertSee('homeUrls.forEach', false)
        ->assertSee('loading="eager"', false)
        ->assertDontSee('loading="lazy"');
});

test('solar parks portfolio page renders preload links and eager image loading', function () {
    $response = $this->get(route('guest.portfolio.solar-parks'));

    $response->assertOk()
        ->assertSee('<link rel="preload" as="image" href="'.asset('images/portfolio/solar-park-1.jpg').'"', false)
        ->assertSee('parkImages.forEach', false)
        ->assertSee('loading="eager"', false)
        ->assertDontSee('loading="lazy"');
});

test('rooftop portfolio page renders preload links and eager image loading', function () {
    $response = $this->get(route('guest.portfolio.rooftop'));

    $response->assertOk()
        ->assertSee('rooftopImgs.forEach', false)
        ->assertSee('loading="eager"', false)
        ->assertDontSee('loading="lazy"');
});

test('blogs index renders preload links and eager image loading', function () {
    $response = $this->get(route('guest.blogs.index'));

    $response->assertOk()
        ->assertSee('preloadDocumentImages', false)
        ->assertDontSee('loading="lazy"');
});

test('spatie media library config defaults to eager loading', function () {
    expect(config('media-library.default_loading_attribute_value'))->toBe('eager');
});

test('master guest layout contains global preloader script and common asset preloads', function () {
    $response = $this->get(route('guest.services.solar-park-development'));

    $response->assertOk()
        ->assertSee('<link rel="preload" as="image" href="'.asset('images/Logo.svg').'"', false)
        ->assertSee('<link rel="preload" as="image" href="'.asset('images/iso-9001-2015.svg').'"', false)
        ->assertSee('commonPreload.forEach', false)
        ->assertSee('preloadDocumentImages', false);
});
