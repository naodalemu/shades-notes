<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NoteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TeamController;

Route::view("/", "welcome")->name("landing");

Route::get('dashboard', [DashboardController::class, "show"])->middleware("auth")->name("dashboard");
Route::get("pricing", [DashboardController::class, "buy"])->middleware("auth")->name("pricing");
Route::get('/buy/{variantId}', [DashboardController::class, "subscribe"])->middleware("auth")->name("lemon.subscribe");

Route::get('settings', [SettingsController::class, 'edit'])->middleware('auth')->name('settings');
Route::put('settings', [SettingsController::class, 'update'])->middleware('auth')->name('settings.update');

Route::get('/notes', [NoteController::class, 'index'])->middleware('auth')->name('notes.index');
Route::get('/search', [NoteController::class, 'search'])->middleware(['auth', 'proSub'])->name('notes.search');
Route::post('/share-note/{noteId}/{teamId}', [NoteController::class, 'shareNote'])->middleware(['auth', 'teamSub'])->name('notes.share');
Route::resource('note', NoteController::class)->except("index")->middleware('auth');

Route::get('/teams', [TeamController::class, 'index'])->middleware('auth')->name('teams.index');
Route::get('/invite/{teamId}', [TeamController::class, 'invite'])->middleware('auth')->name('teams.invite');
Route::post('/teams/{team}/leave', [TeamController::class, 'leave'])->middleware('auth')->name('teams.leave');
Route::delete('/teams/{team}/member/{memberId}', [TeamController::class, 'removeUserFromTeam'])->middleware('auth')->name('team.remove-member');
Route::resource('team', TeamController::class)->except("index")->middleware(["auth", "teamSub"]);

Route::view("register", "auth.register");
Route::view("login", "auth.login");

Route::post("login", [AuthController::class, "login"])->middleware('guest')->name("login");
Route::post("register", [AuthController::class, "register"])->middleware('guest')->name("register");
Route::delete("logout", [AuthController::class, "logout"])->middleware('auth')->name("logout");
