<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Users\UserController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Question\QuestionController;
use App\Http\Controllers\Report\ReportController;

    Route::get('/', function () {
        return view('login');
    });

// Route for Authentications
    Route::controller(AuthController::class)->group(function () {
        Route::post('/logout', 'logout')->name('logout');
        Route::get('/login', 'login')->name('login');
        Route::get('/login', 'showLoginForm')->name('login');
        Route::post('/login', 'login');

    });

    Route::controller(DashboardController::class)->group(function () {

        Route::get('/dashboard',  'dashboard')->name('dashboard');

    });
    Route::controller(CategoryController::class)->group(function () {

            Route::get('/category',  'showCategory')->name('categories');
            Route::post('/category/store', 'store')->name('categories.store');
            Route::delete('/categories/{id}', 'destroy')->name('categories.destroy');
            Route::put('/categories/{category}','update')->name('categories.update');

    });

    Route::controller(UserController::class)->group(function () {

        Route::get('/users',  'index')->name('users');

        Route::get('users/create',  'create')->name('users.create');
        Route::post('users', 'store')->name('users.store');
        Route::get('users/{user}/edit',  'edit')->name('users.edit');
        Route::put('users/{user}', 'update')->name('users.update');
        Route::delete('users/{user}',  'destroy')->name('users.destroy');
    });


    Route::controller(QuestionController::class)->group(function () {

       // For only index and store
    Route::get('questions', 'index')->name('questions.index');
    Route::post('questions', 'store')->name('questions.store');
    Route::put('/questions/{question}', 'update')->name('questions.update');
    Route::delete('/questions/{question}', 'destroy')->name('questions.destroy');

    Route::post('questions/import', 'import')->name('questions.import');

    });

Route::get('/reports', [ReportController::class, 'index'])->name('reports');
Route::get('/admin/report/download', [ReportController::class, 'download'])->name('report.download');
