<?php

use Illuminate\Support\Facades\Route;
use App\Models\Department;
use App\Models\Course;


Route::get('/', function () {
    return view('welcome');
});
//Route::view('/courses', 'courses');
Route::get('/courses', function () {
    // This sorts alphabetically by the 'course_name' column (A to Z)
    $course = Course::all();

    return view('courses', [
        'course' => $course
    ]);
});

// Route::view('/department', 'department');
Route::get('/department', function () {
    // This sorts alphabetically by the 'department_name' column (A to Z)
    $department = Department::orderBy('department_name', 'asc')->get();

    return view('department', [
        'department' => $department
    ]);
});

//Route::view('/students', 'students');
// Route::get('/students', function () {
//     // This sorts alphabetically by the 'first_name' column (A to Z)
//     $student = Department::orderBy('first_name', 'asc')->get();

//     return view('students', [
//         'student' => $student
//     ]);
// });
Route::get('/students', function () {
    // Make sure this matches the plural name you use in Blade
    $students = App\Models\Student::all();

    return view('students', [
        'students' => $students
    ]);
});
