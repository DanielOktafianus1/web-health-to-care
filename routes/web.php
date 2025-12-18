<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticleGamesController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientContoller;
use App\Http\Controllers\GamesController;
use App\Http\Controllers\HealthTrackerController;
use App\Http\Controllers\HealtTreckerController;
use App\Http\Controllers\PatientsController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UsersController;
use App\Models\Games;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('clientWeb.home');
});
Route::get('/login', [AuthController::class, 'loginClient'])->name('loginClient');

Route::post('/login', [AuthController::class, 'actLoginClient'])->name('actLoginClient');

Route::get('/register', [AuthController::class, 'registerClient'])->name('registerClient');

Route::post('/register', [AuthController::class, 'actRegisterClient'])->name('actRegisterClient');


Route::middleware('user')->group(function () {

    Route::get('/dashboard', [ClientContoller::class, 'dashboardClient'])->name('dashboardClient');

    Route::get('/profile', [ClientContoller::class, 'profileClient'])->name('profileClient');

    Route::get('/edit/profile/{id}', [ClientContoller::class, 'editProfileClient'])->name('editProfileClient');

    Route::put('/edit/profile/{id}', [ClientContoller::class, 'editProfileClientAct'])->name('editProfileClientAct');

    Route::get('/game-challenge', [ClientContoller::class, 'gameChallengeClient'])->name('gameChallengeClient');

    Route::post('/game-challenge', [ClientContoller::class, 'gameChallengeClientAct'])->name('gameChallengeClientAct');

    Route::get('/health-tracker', [ClientContoller::class, 'healthTrackers'])->name('healthTrackers');

    Route::get('/social-intraction', [ClientContoller::class, 'socialIntraction'])->name('socialIntraction');

    Route::get('/smart-reminder', [ClientContoller::class, 'smartReminder'])->name('smartReminder');

    Route::resource('/patients', PatientsController::class);

    Route::resource('/posts', PostController::class);

    Route::post('/api/likes', [ClientContoller::class, 'LikesAct']);

    Route::post('/api/comments', [ClientContoller::class, 'commentsAct']);

    Route::get('/logout', [AuthController::class, 'logoutAct'])->name('logoutAct');
});

//== ADMIN PAGE ==//

// Login Admin page
Route::get('/loginAdmin', [AuthController::class, 'loginAdminPage'])->name('loginAdminPage');

// Login Admin Action
Route::post('/loginAdminAct', [AuthController::class, 'loginAdminAct'])->name('loginAdmAct');

// Logout Admin Action
Route::get('/logoutAdminAct', [AuthController::class, 'logoutAdminAct'])->name('logoutAdminAct');

Route::middleware('admin')->group(function () {
    // Dashboard
    Route::get('/dashboardAdmin', [AuthController::class, 'dashboardAdmin'])->name('dashboardAdmin');

    // Games
    Route::resource('/games', GamesController::class);

    // Users
    Route::resource('/users', UsersController::class);

    // Healt Trecker
    Route::resource('/healthTracker', HealthTrackerController::class)->names('healthTracker');

    // Approve user
    Route::post('/userApproved/{id}', [AdminController::class, 'userApproved'])->name('userApproved');

    // Article
    Route::delete('/api/deleteArticle/{id}', [ArticleGamesController::class, 'destroy'])->name('deleteArticle');
});
