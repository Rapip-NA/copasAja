<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::home')->name('home');
Route::livewire('/browse', 'pages::browse')->name('browse');
Route::livewire('/categories', 'pages::categories')->name('categories');
Route::livewire('/snippets/{id}', 'pages::snippet-detail')->name('snippets.show');
Route::livewire('/login', 'pages::login')->name('login');

// Mentor Area Routes
Route::livewire('/mentor', 'pages::mentor.dashboard')->name('mentor.index');
Route::livewire('/mentor/dashboard', 'pages::mentor.dashboard')->name('mentor.dashboard');
Route::livewire('/mentor/create', 'pages::mentor.create-snippet')->name('mentor.create');
Route::livewire('/mentor/list-snippet', 'pages::mentor.list-snippet')->name('mentor.list-snippet');
Route::livewire('/mentor/languages', 'pages::mentor.languages')->name('mentor.languages');
Route::livewire('/mentor/edit/{id}', 'pages::mentor.edit-snippet')->name('mentor.edit');

Route::post('/logout-mentor', function () {
    session()->forget('is_mentor');
    return redirect('/');
})->name('mentor.logout');
