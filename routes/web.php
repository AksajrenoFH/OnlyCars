<?php

use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\formEventController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\formGalleryController;
use App\Http\Controllers\MerchController;
use App\Http\Controllers\formMerchController;
use Illuminate\Support\Facades\Route;

Route::resource('home', WelcomeController::class);
Route::resource('event', EventController::class);
Route::resource('FormEvent', formEventController::class);
Route::resource('gallery', GalleryController::class);
Route::resource('FormGallery', formGalleryController::class);
Route::resource('merch', MerchController::class);
Route::resource('FormMerch', formMerchController::class);
Route::get('/merch/{id}/beli', [MerchController::class, 'formBeli'])->name('merch.formBeli');
Route::post('/merch/{id}/beli', [MerchController::class, 'prosesBeli'])->name('merch.prosesBeli');