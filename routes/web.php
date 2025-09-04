<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CollaboratorController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PresenceController;
use Illuminate\Support\Facades\Route;

// Page d'accueil - redirection vers login
Route::get('/', function () {
	return redirect()->route('login');
});

// Routes d'authentification
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Changement de mot de passe obligatoire
Route::middleware(['auth'])->group(function () {
	Route::get('/password/change', [LoginController::class, 'showChangePasswordForm'])->name('password.change');
	Route::post('/password/change', [LoginController::class, 'changePassword'])->name('password.change.store');
});

// Routes administrateur
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
	Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

	// Gestion des utilisateurs
	Route::resource('users', UserController::class);
	Route::patch('/users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');

	// Gestion des présences
	Route::resource('presences', PresenceController::class)->only(['index', 'show', 'destroy']);
	Route::get('/presences/stats', [PresenceController::class, 'stats'])->name('presences.stats');
});

// Routes collaborateur
Route::middleware(['auth', 'collaborator'])->prefix('collaborator')->name('collaborator.')->group(function () {
	Route::get('/dashboard', [CollaboratorController::class, 'dashboard'])->name('dashboard');
	Route::post('/mark-presence', [CollaboratorController::class, 'markPresence'])->name('mark-presence');
	Route::get('/history', [CollaboratorController::class, 'history'])->name('history');
});
