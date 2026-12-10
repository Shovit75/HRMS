<?php

use App\Models\Department;
use App\Models\Designation;

test('departments have designations and designations belong to departments', function () {
    $department = Department::create([
        'name' => 'Human Resources',
        'description' => 'People operations',
    ]);

    $designation = Designation::create([
        'title' => 'HR Manager',
        'department_id' => $department->id,
    ]);

    expect($department->fresh()->designations)
        ->toHaveCount(1)
        ->and($designation->fresh()->department->is($department))
        ->toBeTrue()
        ->and($department->fresh()->status)
        ->toBe('Active');
});
