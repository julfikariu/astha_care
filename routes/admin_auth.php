<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController;

use App\Http\Controllers\Admin\CacheController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\GeneralSettingController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Admin\SliderController;
use Illuminate\Support\Facades\Route;


Route::prefix('admin')->name('admin.')->group(function (){

    Route::middleware('guest:admin')->group(function (){

        Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('post.login');

    });
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::middleware('admin')->group(function () {

        Route::get('dashboard',[AdminDashboardController::class,'index'])->name('dashboard');

        Route::resource('slider', SliderController::class)->except(['create','show']);
        Route::resource('contact', ContactController::class)->except(['create','store','show','update']);
        Route::resource('photo', PhotoController::class)->except(['create','show']);

        Route::get('/general-setting',[GeneralSettingController::class,'index'])->name('general.setting');
        Route::put('/general-setting/store/{id}',[GeneralSettingController::class,'update'])->name('general.setting.update');

        Route::get('/cache-clear', [CacheController::class,'clear'])->name('cache.clear');


    });


});


