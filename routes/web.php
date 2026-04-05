<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/student', function() {
    return view('student', [
        'name' => 'Juan Dela Cruz',
        'course' => 'BSIT',
        'subjects' => ['Programming', 'Database', 'Networking', 
        'Web Development', 'CyberSecurity'],
        'isEnrolled' => true
    ]);
});

Route::get('/grades', function() {
    return view('grades', [
        'grades' => [
            'Programming'     => '95',
            'Database'        => '88',
            'Networking'      => '91',
            'Web Development' => '93',
            'Data Structures' => '87',
        ]
    ]);
});