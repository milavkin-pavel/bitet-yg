<?php

// Laravel Framework
use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\SitemapController;

// Livewire Pages - Main
use App\Livewire\Pages\Home;
use App\Livewire\Pages\Page;
use App\Livewire\Pages\Cities;
use App\Livewire\Pages\CityDetail;
use App\Livewire\PageNotFound;

// Livewire Pages - Content
use App\Livewire\Pages\News\NewsList;
use App\Livewire\Pages\News\NewsItem;
use App\Livewire\Pages\Articles\ArticlesList;
use App\Livewire\Pages\Articles\ArticlesItem;

// Livewire Pages - Partner Stations
use App\Livewire\Pages\PartnerBusStations\PartnerBusStationsItem;

// Livewire Pages - Tickets
use App\Livewire\Pages\Tickets\CreateTicket;
use App\Livewire\Pages\Tickets\PayTicket;

// Livewire Pages - User
use App\Livewire\Pages\Orders;
use App\Livewire\Pages\Logout;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group.
|
*/

// ============================================================================
// PUBLIC ROUTES
// ============================================================================

// Home page
Route::get('/', Home::class)->name('home');

// SEO & System
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

// Cities
Route::get('/cities', Cities::class)->name('cities');
Route::get('/city/{id}-{slug}', CityDetail::class)
    ->whereNumber('id')
    ->where('slug', '[a-z0-9\-]+')
    ->name('city.detail');

// Static Pages
Route::get('/p/{slug}', Page::class)->name('page');

// Partner Bus Stations
Route::get('/partner-station/{id}-{slug?}', PartnerBusStationsItem::class)
    ->whereNumber('id')
    ->where('slug', '[a-z0-9\-]+')
    ->name('partner-station');

// News
Route::get('/news', NewsList::class)->name('news');
Route::get('/news/{id}-{slug?}', NewsItem::class)
    ->whereNumber('id')
    ->where('slug', '[a-z0-9\-]+')
    ->name('news-item');

// Articles
Route::get('/articles', ArticlesList::class)->name('articles');
Route::get('/article/{id}-{slug?}', ArticlesItem::class)
    ->whereNumber('id')
    ->where('slug', '[a-z0-9\-]+')
    ->name('article');

// Tickets
Route::get('/buy-ticket', CreateTicket::class)->name('buy-ticket');
Route::get('/pay-ticket/{id}', PayTicket::class)->name('pay-ticket');

// Error Pages
Route::get('/404', PageNotFound::class)->name('not.found');

// ============================================================================
// AUTHENTICATED ROUTES
// ============================================================================

Route::middleware(['auth'])->group(function () {
    Route::get('/orders', Orders::class)->name('orders');
    Route::get('/logout', Logout::class)->name('logout');
});

// ============================================================================
// FALLBACK ROUTE
// ============================================================================

Route::fallback(function () {
    return redirect()->route('not.found');
});