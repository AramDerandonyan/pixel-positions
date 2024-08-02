<?php

use App\Models\Employer;
use App\Models\Job;

it('belongs to an employer', function () {
    //AAA
    //Arange the world
    $employer = Employer::factory()->create();

    $job = Job::factory()->create([
        'employer_id' => $employer->id
    ]);

    //Act
    expect($job->employer->is($employer))->toBeTrue();
    //Assert
});

it('can have tags', function () {
    //AAA
    //Arange
    $job = Job::factory()->create();

    //Act
    $job->tag('Frontend');

    //Assert
    expect($job->tags)->toHaveCount(1);
});