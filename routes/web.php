<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SkillController;

Route::get('/', function () {
    $skills = \App\Models\Skill::all(); // pastikan $skills tersedia untuk home
    return view('home', compact('skills'));
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::resource('skills', SkillController::class);