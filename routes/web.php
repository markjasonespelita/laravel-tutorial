<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('home');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/post/profile', function () {
    return view('contact');
});

Route::get('/process-form', function (Request $request) {

    $fname = $request->input('fname');
    $lname = $request->input('lname');

    return view('profile', [
        "firstname" => $fname,
        "lastname" => $lname
    ]);
});









// process-form?fname=Mark&lname=Jason

// share-post?post_id=123

// https://www.example.com?id=123

// www - website
// app - web app
// blog - blogging

// https:// = protocol
// www = sub-domain
// example.com = domain - domain name
// ? = query

