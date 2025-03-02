<?php

use App\Livewire\Pages\Home;
use App\Livewire\Pages\Page;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');
Route::get('/p/{slug}', Page::class)->name('page');
