<?php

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

use Illuminate\Support\Facades\Route;
use Modules\Section\Http\Controllers\SectionController;

Route::middleware(['XSS', 'auth'])->group(function () {
    Route::get('website-setup/section/index',             [SectionController::class, 'index'])->name('section.index')->middleware('hasPermission:section_read');
    Route::get('website-setup/section/edit/{type}',       [SectionController::class, 'edit'])->name('section.edit')->middleware('hasPermission:section_update');
    Route::put('website-setup/section/update',            [SectionController::class, 'update'])->name('section.update')->middleware('hasPermission:section_update');
});
