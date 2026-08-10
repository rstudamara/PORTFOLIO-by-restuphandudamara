<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return 'About Page';
}); 

Route::get('/projects/nara', function () {
    return 'Nara Project';
})->name('projects.nara');

Route::get('/projects/ecovest', function () {
    return 'ECOVEST Project';
})->name('projects.ecovest');

Route::get('/projects/myskill', function () {
    return 'MySkill Project';
})->name('projects.myskill');