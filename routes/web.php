<?php

use App\Http\Controllers\CardPageController;
use App\Http\Controllers\MainPageController;
use App\Http\Controllers\PagesConroller;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('index/page',[PagesConroller::class,'index'])->name('index.page');
Route::get('dashboard/page',[PagesConroller::class,'dashboard'])->name('dashboard.page');
Route::get('dashboard/main/page',[PagesConroller::class, 'dashboard_main'])->name('dashboard.main.page');

// main page start
Route::get('main/page',[MainPageController::class,'main'])->name('main.page');
Route::put('store/page',[MainPageController::class, 'store'])->name('store.page');
Route::get('list/page',[MainPageController::class, 'list'])->name('list.page');
Route::get('edit/page/{id}',[MainPageController::class, 'edit'])->name('edit.page');
Route::put('update/page/{id}',[MainPageController::class, 'update'])->name('update.page');
Route::delete('delete/page/{id}',[MainPageController::class, 'delete'])->name('delete.page');
// main page end

// card page star
Route::get('card/page',[CardPageController::class,'card'])->name('card.page');
Route::put('store/card/page',[CardPageController::class, 'store'])->name('store.card');
Route::get('list/card',[CardPageController::class, 'list'])->name('list.card');
Route::get('edit/card/{id}',[CardPageController::class, 'edit'])->name('edit.card');
Route::put('update/card/{id}',[CardPageController::class, 'update'])->name('update.card');
Route::delete('delete/card/{id}',[CardPageController::class, 'delete'])->name('card.delete');
// card page end 

