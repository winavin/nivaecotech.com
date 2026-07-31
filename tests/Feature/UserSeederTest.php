<?php

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('user seeder sets updated emails and clears omitted emails', function () {
    $this->seed(UserSeeder::class);

    // Verify updated emails
    expect(User::where('name', 'Sushil Patil')->first()->email)->toBe('sushil@nivaecotech.com');
    expect(User::where('name', 'Sudhir Shinde')->first()->email)->toBe('sudhir@nivaecotech.com');
    expect(User::where('name', 'Aniket Vaman Shinde')->first()->email)->toBe('aniket@nivaecotech.com');
    expect(User::where('name', 'Sahil Ashok Kamble')->first()->email)->toBe('sahil@nivaecotech.com');
    expect(User::where('name', 'Praphulla Purandare')->first()->email)->toBe('praphulla@nivaecotech.com');
    expect(User::where('name', 'Shriram')->first()->email)->toBe('sriram@nivaecotech.com');

    // Verify newly added users
    expect(User::where('name', 'Shashank Sapre')->first()->email)->toBe('shashank@nivaecotech.com');
    expect(User::where('name', 'Vikash Shevde')->first()->email)->toBe('vikas@nivaecotech.com');
    expect(User::where('name', 'Raghav Kabra')->first()->email)->toBe('raghavkabra@nivaecotech.com');
    expect(User::where('name', 'Santosh Kadu')->first()->email)->toBe('santoshk@nivaecotech.com');
    expect(User::where('name', 'Santosh Joshi')->first()->email)->toBe('santoshjoshi@nivaecotech.com');
    expect(User::where('name', 'Vandana Mundada')->first()->email)->toBe('vandanamundada@nivaecotech.com');

    // Verify cleared emails
    expect(User::where('name', 'Prashant Limbaji')->first()->email)->toBeNull();
    expect(User::where('name', 'Abdul Samad Yondage')->first()->email)->toBeNull();
    expect(User::where('name', 'Rahul Dattatray')->first()->email)->toBeNull();
});
