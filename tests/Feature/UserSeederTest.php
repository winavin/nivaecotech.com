<?php

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('user seeder sets updated emails and assigns super admin to Ajay Mundada and Pravesh Bhargava', function () {
    $this->seed(RoleSeeder::class);
    $this->seed(UserSeeder::class);

    // Verify Super Administrator assignment
    $ajay = User::where('email', 'ajaymundada@nivaecotech.com')->first();
    expect($ajay)->not->toBeNull();
    expect($ajay->hasRole('super-administrator'))->toBeTrue();

    $pravesh = User::where('email', 'praveshbhargava@nivaecotech.com')->first();
    expect($pravesh)->not->toBeNull();
    expect($pravesh->hasRole('super-administrator'))->toBeTrue();

    // Verify deprecated super admin does not exist
    expect(User::where('email', 'super-admin@nivaecotech.com')->first())->toBeNull();

    // Verify updated emails
    expect(User::where('name', 'Sushil Patil')->first()->email)->toBe('sushil@nivaecotech.com');
    expect(User::where('name', 'Sudhir Shinde')->first()->email)->toBe('sudhir@nivaecotech.com');
    expect(User::where('name', 'Aniket Vaman Shinde')->first()->email)->toBe('aniket@nivaecotech.com');
    expect(User::where('name', 'Sahil Ashok Kamble')->first()->email)->toBe('sahil@nivaecotech.com');
    expect(User::where('name', 'Praphulla Purandare')->first()->email)->toBe('praphulla@nivaecotech.com');
    expect(User::where('name', 'Shriram')->first()->email)->toBe('sriram@nivaecotech.com');

    // Verify other existing emails
    expect(User::where('name', 'Shashank Sapre')->first()->email)->toBe('shashank@nivaecotech.com');
    expect(User::where('name', 'Vikash Shevde')->first()->email)->toBe('vikas@nivaecotech.com');
    expect(User::where('name', 'Raghav Kabra')->first()->email)->toBe('raghavkabra@nivaecotech.com');
    expect(User::where('name', 'Santosh Kadu')->first()->email)->toBe('santoshk@nivaecotech.com');
    expect(User::where('name', 'Santosh Joshi')->first()->email)->toBe('santoshjoshi@nivaecotech.com');
    expect(User::where('name', 'Vandana Mundada')->first()->email)->toBe('vandanamundada@nivaecotech.com');
    expect(User::where('name', 'Sagar Sanjeev Dabhade')->first()->email)->toBe('hrd@nivaecotech.com');
    expect(User::where('name', 'Devsing Rathod')->first()->email)->toBe('dev@nivaecotech.com');
    expect(User::where('name', 'Santosh Deoraoji')->first()->email)->toBe('santosh@nivaecotech.com');
    expect(User::where('name', 'Jayesh')->first()->email)->toBe('jayesh@nivaecotech.com');
    expect(User::where('name', 'Acharan Bhanu Chandel')->first()->email)->toBe('acharan@nivaecotech.com');
    expect(User::where('name', 'Pravesh Rajesh Bhargava')->first()->email)->toBe('praveshbhargava@nivaecotech.com');
    expect(User::where('name', 'Ayush Agrawal')->first()->email)->toBe('ayushagrawal@nivaecotech.com');
    expect(User::where('name', 'Raj Raju Pandit')->first()->email)->toBe('raj@nivaecotech.com');
    expect(User::where('name', 'Aniruddha Pandit')->first()->email)->toBe('aniruddhapandit@nivaecotech.com');
    expect(User::where('name', 'Deepak Gokuldas Mundada')->first()->email)->toBe('deepak@nivaecotech.com');

    // Verify newly added team members
    expect(User::where('name', 'Ankita')->first()->email)->toBe('ankita@nivaecotech.com');
    expect(User::where('name', 'Jenish')->first()->email)->toBe('jenish@nivaecotech.com');
    expect(User::where('name', 'Manasi')->first()->email)->toBe('manasi@nivaecotech.com');
    expect(User::where('name', 'Naved')->first()->email)->toBe('naved@nivaecotech.com');

    // Verify cleared emails
    expect(User::where('name', 'Prashant Limbaji')->first()->email)->toBeNull();
    expect(User::where('name', 'Abdul Samad Yondage')->first()->email)->toBeNull();
    expect(User::where('name', 'Rahul Dattatray')->first()->email)->toBeNull();

    // Verify non-user / project / suncatcher emails are not assigned to any user
    expect(User::where('email', 'kargani@nivaecotech.com')->first())->toBeNull();
    expect(User::where('email', 'auj@nivaecotech.com')->first())->toBeNull();
    expect(User::where('email', 'sales@nivaecotech.com')->first())->toBeNull();
    expect(User::where('email', 'accounts@suncatcher.co.in')->first())->toBeNull();
});
