<?php

use App\Livewire\StationList;
use App\Livewire\StationDetail;
use App\Http\Controllers\StationController; 
use Illuminate\Support\Facades\Route;

Route::get('/', StationList::class);
Route::get('/stasiun/{slug}', StationDetail::class)->name('station.detail');