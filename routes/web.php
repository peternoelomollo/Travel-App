<?php

use Illuminate\Support\Facades\Route;
use App\Models\Job;


Route::get('/', function () {
    return view("landing");
});

Route::get('/jobs', function () {
        $jobs = Job::all();
    return view('jobs',['jobs'=>Job::all(),
]);
});

// Route::get('/jobs/{id}', function ($id) {
//   $jobs =jobs::find($id);
//     return view('jobs',['jobs'=>$jobs]);
// });

Route::get('/profile', function () {
    return view('profile');
});

Route::get('/settings', function () {
    return view('settings');
});

Route::get('/signup', function () {
    return view('signup');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/payment', function () {
    return view('payment');
});

Route::get('/home', function () {
    return view('home');
});


