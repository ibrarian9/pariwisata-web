<?php

use App\Livewire\AboutPage;
use App\Livewire\DestinationPage;
use App\Livewire\DetailDestination;
use App\Livewire\Home;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');
Route::get('/about', AboutPage::class)->name('about');
Route::get('/destinasi', DestinationPage::class)->name('destination');
Route::get('/destinasi/{id}', DetailDestination::class)->name('destination.detail');
