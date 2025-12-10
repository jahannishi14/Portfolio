<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::view('/', 'portfolio.home')->name('home');
Route::view('/education', 'portfolio.education')->name('education');
Route::view('/projects', 'portfolio.projects')->name('projects');
Route::view('/skills', 'portfolio.skills')->name('skills');
Route::view('/contact', 'portfolio.contact')->name('contact');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
