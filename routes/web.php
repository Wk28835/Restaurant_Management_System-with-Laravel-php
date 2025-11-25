<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\homecontroller;
use App\Http\Controllers\admincontroller;


Route::get('/dashboard',[homecontroller::class,'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
//home controller functions are following

 Route::get('/',[homecontroller::class,'home']);

Route::get('admin/dashboard',[homecontroller::class,'admin'])->middleware(['auth','admin']);

//admin controller function are following
Route::get('/user',[admincontroller::class,'user'])->middleware(['auth','admin']);

Route::get('/deleteuser/{id}',[admincontroller::class,'deleteuser'])->middleware(['auth','admin']);

Route::get('/foodmenu',[admincontroller::class,'foodmenu'])->middleware(['auth','admin']);

Route::post('/add_food',[admincontroller::class,'add_food'])->middleware(['auth','admin']);

Route::get('/delete_food/{id}',[admincontroller::class,'delete_food'])->middleware(['auth','admin']);

//shows the specific item data to which we want to update
Route::get('/edit_food/{id}',[admincontroller::class,'edit_food'])->middleware(['auth','admin']);
//save the edited data of that specific item
Route::post('/update_food/{id}',[admincontroller::class,'update_food'])->middleware(['auth','admin']);

//Section for Reservation

Route::post('/reservation',[admincontroller::class,'reservation'])->middleware(['auth','admin']);

Route::get('/view_reservation',[admincontroller::class,'view_reservation'])->middleware(['auth','admin']);

//section for Chefs

Route::get('/view_chefs',[admincontroller::class,'view_chefs'])->middleware(['auth','admin']);

Route::post('/add_chefs',[admincontroller::class,'add_chefs'])->middleware(['auth','admin']);

Route::get('/delete_chefs/{id}',[admincontroller::class,'delete_chefs'])->middleware(['auth','admin']);

Route::get('/edit_chefs/{id}',[admincontroller::class,'edit_chefs'])->middleware(['auth','admin']);

Route::post('/update_chefs/{id}',[admincontroller::class,'update_chefs'])->middleware(['auth','admin']);

//section for add to cart

Route::post('/add_cart/{id}',[homecontroller::class,'add_cart']);

//section to show mycart

Route::get('/mycart/{id}',[homecontroller::class,'mycart']);

Route::get('/delete_cart/{id}',[homecontroller::class,'delete_cart']);

//confirm and submit order
Route::post('/submit_order',[homecontroller::class,'submit_order']);

//section to view order status in admin panel

Route::get('/order',[admincontroller::class,'order']);

//section for search button function in admin panel order status page

Route::get('/search',[admincontroller::class,'search']);



