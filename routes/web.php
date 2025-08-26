<?php

use App\Http\Controllers\CreateController;
use App\Http\Controllers\CreateventController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\GaleriCreate;
use App\Http\Controllers\MerchController;
use App\Http\Controllers\MerchCreate;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MobilController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AddController;

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

Route::resource('belimobil', MobilController::class);
Route::resource('events', EventController::class);
Route::resource('galeri', controller: GaleriController::class);
Route::resource('merch', controller: MerchController::class);

Route::resource('more', AddController::class);
Route::resource('mobil/create', CreateController::class);
Route::resource('event/create', controller: CreateventController::class);
Route::resource('gallery/create', controller: GaleriCreate::class);
Route::resource('merchs/create', controller: MerchCreate::class);




