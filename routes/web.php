<?php
use App\Http\Controllers\ImportController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\HotelManageController;
use App\Http\Controllers\QuoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('hotels.browser'));
Route::get('/documentation', fn() => view('documentation'))->name('documentation');

Route::get('/import',  [ImportController::class, 'index'])->name('import.index');
Route::post('/import', [ImportController::class, 'store'])->name('import.store');

Route::get('/hotels',                         [HotelController::class, 'index'])->name('hotels.index');
Route::get('/hotels/browse',                  [HotelController::class, 'browser'])->name('hotels.browser');
Route::get('/hotels/{hotel}/supplements',     [HotelController::class, 'supplementsByHotel'])->name('hotels.supplements');

Route::get('/quotes',           [QuoteController::class, 'index'])->name('quotes.index');
Route::get('/quotes/create',    [QuoteController::class, 'create'])->name('quotes.create');
Route::post('/quotes/preview',  [QuoteController::class, 'preview'])->name('quotes.preview');
Route::post('/quotes',          [QuoteController::class, 'store'])->name('quotes.store');
Route::get('/quotes/{quote}',   [QuoteController::class, 'show'])->name('quotes.show');
Route::get('/quotes/{quote}/pdf',[QuoteController::class, 'pdf'])->name('quotes.pdf');

Route::prefix('hotels/manage')->name('hotels.manage.')->group(function () {
    Route::get('/',          [HotelManageController::class, 'index'])->name('index');
    Route::get('/settings',  [HotelManageController::class, 'settings'])->name('settings');
    Route::post('/settings', [HotelManageController::class, 'saveSettings'])->name('settings.save');
    Route::post('/import-link', [HotelManageController::class, 'importFromLink'])->name('import-link');
    Route::get('/{hotel}',       [HotelManageController::class, 'show'])->name('show');
    Route::get('/{hotel}/edit',  [HotelManageController::class, 'edit'])->name('edit');
    Route::put('/{hotel}',       [HotelManageController::class, 'update'])->name('update');
    Route::delete('/{hotel}',    [HotelManageController::class, 'destroy'])->name('destroy');
    Route::post('/{hotel}/periods',        [HotelManageController::class, 'storePeriod'])->name('periods.store');
    Route::put('/periods/{period}',        [HotelManageController::class, 'updatePeriod'])->name('periods.update');
    Route::delete('/periods/{period}',     [HotelManageController::class, 'destroyPeriod'])->name('periods.destroy');
    Route::post('/{hotel}/supplements',    [HotelManageController::class, 'storeSupplement'])->name('supplements.store');
    Route::delete('/supplements/{supplement}', [HotelManageController::class, 'destroySupplement'])->name('supplements.destroy');
});
