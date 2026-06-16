<?php

use App\Livewire\Bookings;
use App\Livewire\Indexs;
use App\Livewire\PaymentCards;
use App\Livewire\Payments;
use App\Livewire\Profiles;
use App\Livewire\Routes;
use App\Livewire\Schedules;
use App\Livewire\Prices;
use App\Livewire\Buses;
use App\Livewire\Seats;
use App\Livewire\Tickets;
use App\Livewire\Tripes;
use App\Livewire\Users;
use App\Livewire\Pays;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get("/routes", Routes::class)->middleware('checkVisitor');

Route::get("/schedules", Schedules::class)->middleware('checkVisitor');

Route::get("/prices", Prices::class)->middleware('checkVisitor');
Route::get("/buses", Buses::class)->middleware('checkVisitor');

Route::get("/tripes", Tripes::class)->middleware('checkVisitor');

Route::get("/seats", Seats::class)->middleware('checkVisitor');

Route::get("/bookings", Bookings::class)->middleware('checkVisitor');

Route::get("/tickets", Tickets::class)->middleware('checkVisitor');

Route::get("/payments", Payments::class)->middleware('checkVisitor');

Route::get("/payment_cards", PaymentCards::class)->middleware('checkVisitor');

Route::get("/users", Users::class)->middleware('checkVisitor');

Route::get("/indexs", Indexs::class);

Route::get("/pays", Pays::class);

Route::get("/profiles", Profiles::class);
require __DIR__.'/auth.php';
