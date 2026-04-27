<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\QuestionController;
use App\Http\Controllers\API\UnlockedLevelController;

Route::get('/random-question/{category}', [QuestionController::class, 'getRandomQuestion']);

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);


Route::get('/unlocked-levels', [UnlockedLevelController::class, 'getUnlockedLevels']);

Route::post('/submit-level-results', [UnlockedLevelController::class, 'submitLevelResults']);

Route::get('/leaderboard', [UnlockedLevelController::class, 'LeaderBoards']);
Route::get('/Player-rankprofile', [UnlockedLevelController::class, 'getUserRank']);
