<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\DayController;
use App\Http\Controllers\Locations\CategoriesController;
use App\Http\Controllers\Locations\CheckinController;
use App\Http\Controllers\Locations\LocationController;
use App\Http\Controllers\Locations\LocationSearchController;
use App\Http\Controllers\Locations\PendingCheckinController;
use App\Http\Controllers\MemoryController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\Podcasts\PlaysController;
use App\Http\Controllers\RangeController;
use App\Http\Controllers\SocialiteController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\Trackers\EventController;
use App\Http\Controllers\Trackers\TrackerController;
use App\Http\Controllers\UserTimezoneController;
use App\Http\Middleware\Subscribed;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('subscription', [SubscriptionController::class, 'index'])->name('subscription');
    Route::get('subscription/create/{plan}', [SubscriptionController::class, 'create'])->name('subscription.create');
    Route::get('subscription/edit', [SubscriptionController::class, 'edit'])->name('subscription.edit');
    Route::get('subscription/success', [StripeController::class, 'success'])->name('subscription.success');
    Route::get('subscription/cancel', [StripeController::class, 'cancel'])->name('subscription.cancel');
    Route::patch('user/timezone', UserTimezoneController::class)->name('user.timezone.update');
});

Route::middleware(['auth:sanctum', Subscribed::class, 'verified'])->group(function () {
    Route::get('/dashboard', [DayController::class, 'index'])->name('dashboard');
    Route::get('/day/{year}/{month}/{day}', [DayController::class, 'day'])->name('day')->whereNumber(['year', 'month', 'day']);
    Route::get('/range/{start}/{end}', RangeController::class)->name('range')->where(['start' => '\d{4}-\d{2}-\d{2}', 'end' => '\d{4}-\d{2}-\d{2}']);
    Route::resource('memories', MemoryController::class);

    // Locations
    Route::resource('locations/checkins/pending', PendingCheckinController::class);
    Route::get('locations/checkins/create/{location?}', [CheckinController::class, 'create'])->name('checkins.create');
    Route::resource('locations/checkins', CheckinController::class)->except('create');
    Route::resource('locations/categories', CategoriesController::class);
    Route::post('locations/search', LocationSearchController::class)->name('locations.search');
    Route::get('locations/search', function () {
        return redirect('/locations');
    });
    Route::view('locations/map', 'locations.map')->name('locations.map');
    Route::resource('locations', LocationController::class);

    // Podcasts
    Route::get('episode/plays', [PlaysController::class, 'index'])->name('podcasts.plays');
    Route::get('episode/plays/{play}/edit', [PlaysController::class, 'edit'])->name('podcasts.plays.edit');
    Route::put('episode/plays/{play}', [PlaysController::class, 'update'])->name('podcasts.plays.update');
    Route::delete('episode/plays/{play}', [PlaysController::class, 'destroy'])->name('podcasts.plays.destroy');

    // Accounts
    Route::resource('accounts', AccountController::class)->except(['create', 'store', 'show']);
    Route::get('socialite/redirect/{account}', [SocialiteController::class, 'redirect'])->name('socialite.redirect');
    Route::get('socialite/update/{account}', [SocialiteController::class, 'update']);

    Route::resource('tags', TagController::class);

    Route::resource('notes', NoteController::class);
    Route::resource('trackers', TrackerController::class);
    Route::post('trackers/{tracker}/events', [EventController::class, 'store'])->name('trackers.events.store');
    Route::delete('trackers/{tracker}/events/{event}', [EventController::class, 'destroy'])->scopeBindings()->name('trackers.events.destroy');
});
