<?php

use App\Http\Controllers\Frontend\FrontendController;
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

require __DIR__.'/auth.php';

require __DIR__.'/admin_auth.php';

/*Route::get('/', function () {
    return view('welcome');
});*/

Route::get('/',[FrontendController::class,'index'])->name('home');
Route::get('/contact',[FrontendController::class,'contact'])->name('contact');
Route::post('/contact/store',[FrontendController::class,'contactStore'])->name('contact.store');

Route::get('/service',[FrontendController::class,'service'])->name('service');
Route::get('/solutions',[FrontendController::class,'solutions'])->name('solutions');
Route::get('/about',[FrontendController::class,'about'])->name('about');
Route::get('/our-store',[FrontendController::class,'store'])->name('store');
Route::get('/cart',[FrontendController::class,'cart'])->name('cart');
Route::get('/checkout',[FrontendController::class,'checkout'])->name('checkout');
Route::get('/product/ecommerce',[FrontendController::class,'detailsEcommerce'])->name('ecommerce_product.details');
Route::get('/clinic/management',[FrontendController::class,'detailsClinicManagement'])->name('clinic_management.details');
Route::get('/inventory/management',[FrontendController::class,'detailsInventoryManagement'])->name('inventory_management.details');
Route::get('/restaurant/management',[FrontendController::class,'detailsRestaurantManagement'])->name('restaurant_management.details');
Route::get('/courier/management',[FrontendController::class,'detailsCourierManagement'])->name('courier_management.details');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');




