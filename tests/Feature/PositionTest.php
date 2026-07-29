<?php

use App\Models\Department;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('departments can have multiple roles in tree hierarchy', function () {
    $dept = Department::create(['name' => 'Sales Department', 'slug' => 'sales']);

    $seniorRole = Role::create([
        'name' => 'Senior Sales Manager',
        'slug' => 'senior-sales-manager',
        'department_id' => $dept->id,
    ]);

    $juniorRole = Role::create([
        'name' => 'Sales Executive',
        'slug' => 'sales-executive',
        'department_id' => $dept->id,
        'parent_role_id' => $seniorRole->id,
    ]);

    expect($juniorRole->parent->id)->toBe($seniorRole->id);
    expect($dept->roles)->toHaveCount(2);
});
