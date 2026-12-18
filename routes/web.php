<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/home', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Master Data Routes
Route::get('/members', function () {
    return view('pages.blank', [
        'title' => 'Member',
        'category' => 'Master Data',
        'icon' => 'bi-people'
    ]);
})->name('members.index');

Route::get('/categories', function () {
    return view('pages.blank', [
        'title' => 'Categories',
        'category' => 'Master Data',
        'icon' => 'bi-tags'
    ]);
})->name('categories.index');

Route::resource('products', ProductController::class);
Route::get('products-data', [ProductController::class, 'apiData'])->name('products.apiData');

Route::get('/users', function () {
    return view('pages.blank', [
        'title' => 'Users',
        'category' => 'Master Data',
        'icon' => 'bi-person-gear'
    ]);
})->name('users.index');

// Transactions Routes
Route::get('/orders', function () {
    return view('pages.blank', [
        'title' => 'Order',
        'category' => 'Transactions',
        'icon' => 'bi-cart-check'
    ]);
})->name('orders.index');

Route::get('/history', function () {
    return view('pages.blank', [
        'title' => 'History',
        'category' => 'Transactions',
        'icon' => 'bi-clock-history'
    ]);
})->name('history.index');

// Report Routes
Route::get('/reports/transactions', function () {
    return view('pages.blank', [
        'title' => 'Laporan Transaksi',
        'category' => 'Report',
        'icon' => 'bi-file-earmark-bar-graph'
    ]);
})->name('reports.transactions');

Route::get('/reports/products', function () {
    return view('pages.blank', [
        'title' => 'Laporan Produk',
        'category' => 'Report',
        'icon' => 'bi-file-earmark-spreadsheet'
    ]);
})->name('reports.products');

Route::get('/reports/members', function () {
    return view('pages.blank', [
        'title' => 'Laporan Members',
        'category' => 'Report',
        'icon' => 'bi-file-earmark-person'
    ]);
})->name('reports.members');
