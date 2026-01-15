<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\User\ProductController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\CategoryController;
use App\Http\Controllers\Auth\ClientLoginController;
use App\Http\Controllers\User\ContactController as UserContactController;

Route::middleware('user')->group(function () {
    Route::get('user/home', [ClientLoginController::class, 'UserHome'])->name('user#home');


    //profile
    Route::get('profile/user',[ProfileController::class,'profilePage'])->name('profile#Page');
    Route::get('editProfilePage',[ProfileController::class,'editProfilePage'])->name('editProfile#Page');
    Route::post('updateProfile',[ProfileController::class,'updateProfile'])->name('update#Profile');
    Route::get('passwordChangePage',[ProfileController::class,'passwordChangePage'])->name('passwordChange#Page');
    Route::post('passwordChange',[ProfileController::class,'passwordChange'])->name('password#Change');
    //product

    Route::get('category/list/user', [CategoryController::class, 'categoryList'])->name('category#list#user');
    Route::get('product/list/user', [ProductController::class, 'productList'])->name('product#list#user');
    Route::get('product/detail/{id}', [ProductController::class, 'productDetail'])->name('product#detail');

    //cart
    Route::get('cart', [ProductController::class, 'cart'])->name('product#cart');
    Route::post('add/to/cart', [ProductController::class, 'addToCart'])->name('add#toCart');
    Route::get('cart/delete/{id}', [ProductController::class, 'cartDelete'])->name('product#cartDelete');
    Route::get('api/product/list',[ProductController::class,'productList'])->name('product#cartList');

    //payment
    Route::get('cart/temp',[ProductController::class,'cartTemp'])->name('product#cartTemp');
    Route::get('payment/user', [ProductController::class, 'payment'])->name('payment#user');

    //orderPage
    Route::post('user/order',[ProductController::class,'userOrder'])->name('user#order');
    Route::get('order/list',[ProductController::class,'orderList'])->name('order#list');

    //Comments
    Route::post('comment',[ProductController::class,'productComment'])->name('product#comment');
    Route::get('comment/delete/{id}',[ProductController::class,'commentDelete'])->name('commentDelete');

    //Rating
    Route::post('rating',[ProductController::class,'rating'])->name('product#rating');

    //contact
    Route::get('contact/user', [UserContactController::class, 'contact'])->name('contact#user');
    Route::post('sendReport',[UserContactController::class,'sendReport'])->name('sendReport');


});
