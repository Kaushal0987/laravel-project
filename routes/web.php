<?php

use Illuminate\Support\Facades\Route;

// handel get requests
Route::get('/', function () {
    return view('welcome');
});


Route::get('/applicant', function() {

    $info = [
        ["name" => "Kaushal", "skill" => "PHP", "id" => "1"],
        ["name" => "anup", "skill" => "nodejs", "id" => "2"],
    ];
    return view('applicant.index', ["greeting" => "hello", "info" => $info]);
});

Route::get('/applicant/create', function () {
    return view('applicant.create');
});

// id is the wild card - {}
Route::get('/applicant/{id}', function($id) {
    // fetch record with id
    return view('applicant.show', ["id" => $id]);
});


