<?php

use App\Models\Project;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a single team can be attached to multiple projects', function () {
    $projectA = Project::factory()->create(['name' => 'Mangalvedha Solar Project']);
    $projectB = Project::factory()->create(['name' => 'Sangola Solar Project']);

    $team = Team::factory()->create(['name' => 'Field Execution Team']);

    $team->projects()->attach($projectA->id, ['start_date' => '2026-01-01', 'end_date' => '2026-06-30']);
    $team->projects()->attach($projectB->id, ['start_date' => '2026-07-01', 'end_date' => '2026-12-31']);

    expect($team->projects)->toHaveCount(2);
    expect($projectA->teams)->toHaveCount(1);
    expect($projectB->teams)->toHaveCount(1);
});
