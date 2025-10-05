<?php

use App\Livewire\Pages\Home;
use App\Livewire\Pages\Page;
use App\Livewire\Pages\Cities;
use App\Livewire\Pages\CityDetail;
use App\Livewire\Pages\LocationGroupDetail;
use App\Livewire\Pages\PartnerBusStations\PartnerBusStationsItem;
use App\Livewire\Pages\News\NewsList;
use App\Livewire\Pages\News\NewsItem;
use App\Livewire\Pages\Articles\ArticlesList;
use App\Livewire\Pages\Articles\ArticlesItem;
use App\Livewire\Pages\Orders;
use App\Livewire\Pages\Logout;
use App\Livewire\Pages\Tickets\CreateTicket;
use App\Livewire\Pages\Tickets\PayTicket;
use App\Livewire\PageNotFound;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('', Home::class)->name('home');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
Route::get('/cities', Cities::class)->name('cities');
Route::get('/city/{id}-{slug}', CityDetail::class)
    ->whereNumber('id')
    ->where('slug', '[a-z0-9\-]+')
    ->name('city.detail');
Route::get('/location-group/{id}-{slug}', LocationGroupDetail::class)
    ->whereNumber('id')
    ->where('slug', '[a-z0-9\-]+')
    ->name('location-group.detail');
Route::get('/p/{slug}', Page::class)->name('page');
Route::get('/partner-station/{id}-{slug?}', PartnerBusStationsItem::class)
    ->whereNumber('id')
    ->where('slug', '[a-z0-9\-]+')
    ->name('partner-station');

Route::get('/news', NewsList::class)->name('news');
Route::get('/news/{id}-{slug?}', NewsItem::class)
    ->whereNumber('id')
    ->where('slug', '[a-z0-9\-]+')
    ->name('news-item');

Route::get('/articles', ArticlesList::class)->name('articles');
Route::get('/article/{id}-{slug?}', ArticlesItem::class)
    ->whereNumber('id')
    ->where('slug', '[a-z0-9\-]+')
    ->name('article');

Route::get('/buy-ticket', CreateTicket::class)->name('buy-ticket');
Route::get('/pay-ticket/{id}', PayTicket::class)->name('pay-ticket');
Route::get('/404', PageNotFound::class)
	->name('not.found');


Route::group(['middleware' => ['auth']], function () { 
	Route::get('/orders', Orders::class)->name('orders');
	Route::get('/logout', Logout::class)->name('logout');
});

Route::fallback(function () {
    return redirect(\route('not.found'));
});