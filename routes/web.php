<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\SchemeController;
use App\Http\Controllers\MandiController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\CropController;
use App\Http\Controllers\CropDiseaseController;

/*
|--------------------------------------------------------------------------
| Main Landing Page
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingPageController::class, 'index'])
    ->name('home');

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Crops & AI Chatbot
    |--------------------------------------------------------------------------
    */

    Route::get('/crops', [CropController::class, 'index'])
        ->name('crops');

    Route::post('/crops/store', [CropController::class, 'store'])
        ->name('crops.store');

    Route::post('/crop/analyze', [CropController::class, 'analyzeCrop'])
        ->name('crop.analyze');

    /*
    |--------------------------------------------------------------------------
    | Dashboard Pages
    |--------------------------------------------------------------------------
    */

    Route::view('/signals', 'dashboard.signals.index')
        ->name('signals');

    Route::view('/settings', 'dashboard.settings.index')
        ->name('settings');

    Route::view('/help', 'dashboard.help.index')
        ->name('help');

    Route::view('/profile', 'dashboard.profile.index')
        ->name('profile');

    Route::view('/notifications', 'dashboard.notifications.index')
        ->name('notifications');

    Route::view('/estimator', 'dashboard.estimator.index')
        ->name('estimator.index');

    /*
    |--------------------------------------------------------------------------
    | Mandi
    |--------------------------------------------------------------------------
    */

    Route::get('/mandi', [MandiController::class, 'index'])
        ->name('mandi.index');

    Route::get('/mandi/data', [MandiController::class, 'getMandiData'])
        ->name('mandi.data');

    /*
    |--------------------------------------------------------------------------
    | Weather
    |--------------------------------------------------------------------------
    */

    Route::get('/weather', [WeatherController::class, 'index'])
        ->name('weather');

    Route::post('/get-weather', [WeatherController::class, 'getWeather'])
        ->name('weather.fetch');

    /*
    |--------------------------------------------------------------------------
    | Government Schemes
    |--------------------------------------------------------------------------
    */

    Route::get('/schemes', [SchemeController::class, 'index'])
        ->name('schemes.index');

    Route::post('/get-scheme', [SchemeController::class, 'getScheme'])
        ->name('scheme.fetch');

    /*
    |--------------------------------------------------------------------------
    | Settings
    |--------------------------------------------------------------------------
    */

    Route::put(
        '/settings/profile',
        [SettingsController::class, 'updateProfile']
    )->name('settings.profile.update');

    Route::put(
        '/settings/password',
        [SettingsController::class, 'updatePassword']
    )->name('settings.password.update');

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});