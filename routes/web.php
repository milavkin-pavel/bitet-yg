<?php

use App\Livewire\Pages\Home;
use App\Livewire\Pages\Page;
use App\Livewire\Pages\PartnerBusStations\PartnerBusStationsItem;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');
Route::get('/p/{slug}', Page::class)->name('page');
Route::get('/partner-station/{id}', PartnerBusStationsItem::class)
	->whereNumber('id')
	->name('partner-station');
