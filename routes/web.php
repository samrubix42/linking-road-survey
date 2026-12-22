<?php

use App\Http\Controllers\Admin\ExportEntriesController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProofPhotoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

/*
| Authentication
*/
Route::middleware('guest')->group(function () {
    Route::livewire('/login', 'pages::auth.login')->name('login');
    Route::livewire('/admin/login', 'pages::auth.login')->name('admin.login');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/entries/{entry}/photo', ProofPhotoController::class)->middleware('auth')->name('entries.photo');

/*
| Interviewer (field) app — entries can be created and edited, never deleted.
*/
Route::middleware(['auth', 'role:interviewer'])->group(function () {
    Route::livewire('/survey/new', 'pages::field.survey-form')->name('entries.create');
    Route::livewire('/my-entries', 'pages::field.my-entries')->name('entries.index');
    Route::livewire('/my-entries/{entry}', 'pages::field.entry-show')->name('entries.show');
    Route::livewire('/my-entries/{entry}/edit', 'pages::field.survey-form')->name('entries.edit');
});

/*
| Admin panel
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::livewire('/', 'pages::admin.dashboard')->name('dashboard');
    Route::livewire('/interviewers', 'pages::admin.interviewers')->name('interviewers');
    Route::livewire('/entries', 'pages::admin.entries')->name('entries.index');
    Route::get('/entries/export', ExportEntriesController::class)->name('entries.export');
    Route::livewire('/entries/{entry}', 'pages::admin.entry-show')->name('entries.show');
    Route::livewire('/password', 'pages::admin.password')->name('password');
});
