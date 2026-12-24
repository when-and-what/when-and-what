<?php

use App\Http\Controllers\Api\AccountController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\Locations\CheckinController;
use App\Http\Controllers\Api\Locations\LocationController;
use App\Http\Controllers\Api\Locations\PendingCheckinController;
use App\Http\Controllers\Api\Notes\NoteController;
use App\Http\Controllers\Api\Notes\NotesDashboardController;
use App\Http\Controllers\Api\TokenController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('throttle:login')
    ->post('token/create', [TokenController::class, 'store']);

Route::middleware('auth:sanctum')->name('api.')->group(function () {
    Route::get('dashboard/checkins/{date}', [DashboardController::class, 'checkins']);
    Route::get('dashboard/pending_checkins/{date}', [DashboardController::class, 'pendingCheckins']);
    Route::get('dashboard/notes/{date}', [DashboardController::class, 'notes']);
    Route::get('dashboard/events/{date}', [DashboardController::class, 'events']);
    Route::get('/dashboard/{account}/{date}', [DashboardController::class, 'day']);

    Route::get('range/checkins/{start}/{end}', [DashboardController::class, 'checkinsRange']);
    Route::get('range/pending_checkins/{start}/{end}', [DashboardController::class, 'pendingCheckinsRange']);
    Route::get('range/notes/{start}/{end}', [DashboardController::class, 'notesRange']);
    Route::get('range/all-day-notes/{start}/{end?}', [DashboardController::class, 'allDayNotesRange']);
    Route::get('range/{account}/{start}/{end}', [DashboardController::class, 'range']);

    Route::apiResource('locations/checkins/pending', PendingCheckinController::class)->except(['update']);
    Route::apiResource('locations/checkins', CheckinController::class);
    Route::apiResource('locations', LocationController::class);

    Route::get('accounts/user', [AccountController::class, 'userAccounts']);

    Route::post('notes/dashboard', NotesDashboardController::class)->name('notes.dashboard');
    Route::apiResource('notes', NoteController::class);
});
