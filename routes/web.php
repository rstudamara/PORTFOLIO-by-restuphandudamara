<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/projects/{slug}', function (string $slug) {
    return view('project', ['slug' => $slug, 'project' => config("projects.$slug")]);
})->whereIn('slug', array_keys(config('projects')))->name('projects.show');

// temporary page until the Behance profile is live
Route::view('/behance', 'behance')->name('behance');

Route::get('/lang/{locale}', function (string $locale) {
    return redirect()->back(fallback: route('home'))
        ->withCookie(cookie()->forever('locale', $locale));
})->whereIn('locale', App\Http\Middleware\SetLocale::LOCALES)->name('lang');