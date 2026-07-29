<?php

test('returns a successful response and contains login link in guest footer', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee(route('login'), false);
});
