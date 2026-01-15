<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Auth\ClientLoginController;
use App\Http\Controllers\Admin\CreateAdminController;

Route::middleware('admin')->group(function(){
    Route::get('admin/home',[ClientLoginController::class,'AdminHome'])->name('admin#home');

    //categories

    Route::get('category/list',[CategoryController::class,'CategoryList'])->name('category#list');
    Route::post('create/category',[CategoryController::class,'CreateCategory'])->name('create#category');
    Route::get('update/category/view/{id}',[CategoryController::class,'UpdateCategoryView'])->name('update#category#view');
    Route::post('update/category/{id}',[CategoryController::class,'UpdateCategory'])->name('update#category');
    Route::get('delete/category/{id}',[CategoryController::class,'DeleteCategory'])->name('delete#category');

    //change Password

    Route::get('change/password/view',[ProfileController::class,'ChangePasswordView'])->name('change#password#view');
    Route::post('change/password',[ProfileController::class,'ChangePassword'])->name('change#password');

    //profile

    Route::get('profile/view',[ProfileController::class,'ProfileView'])->name('profile#view');
    Route::get('edit/profile/view',[ProfileController::class,'EditProfileView'])->name('edit#profile#view');
    Route::post('update/profile',[ProfileController::class,'UpdateProfile'])->name('update#profile');

    //Super Admin Can Do

    Route::group(['middleware' => 'superadmin'], function () {
        Route::get('create/admin/view', [CreateAdminController::class, 'CreateAdminView'])->name('create#admin#view');
        Route::post('create/admin', [CreateAdminController::class, 'CreateAdmin'])->name('create#admin');
        Route::get('admin/list/view', [CreateAdminController::class, 'AdminListView'])->name('admin#list#view');
        Route::get('delete/admin/{id}', [CreateAdminController::class, 'DeleteAdmin'])->name('delete#admin');
        Route::get('user/list/view', [CreateAdminController::class, 'UserListView'])->name('user#list#view');


        //payment

            Route::get('payment', [PaymentController::class, 'payment'])->name('payment');
            Route::post('paymentMethod', [PaymentController::class, 'paymentMethod'])->name('paymentMethod');
            Route::get('delete/{id}', [PaymentController::class, 'deletePayment'])->name('delete#Payment');
            Route::get('edit/{id}', [PaymentController::class, 'editPage'])->name('edit#Page');
            Route::post('edit/{id}', [PaymentController::class, 'editPayment'])->name('edit#Payment');


    });

   //Products

    Route::get('create/product/view',[ProductController::class,'CreateProductView'])->name('create#product#view');
    Route::post('create/product',[ProductController::class,'CreateProduct'])->name('create#product');
    Route::get('product/list/{amt?}', [ProductController::class, 'ProductList'])->name('product#list');
    Route::get('update/page/{id}', [ProductController::class, 'UpdatePage'])->name('update#page');
    Route::post('update', [ProductController::class, 'UpdateProduct'])->name('update#product');
    Route::get('delete/product/{id}', [ProductController::class, 'DeleteProduct'])->name('delete#product');
    Route::get('detail/page/{id}', [ProductController::class, 'DetailPage'])->name('detail#page');

    //Orders

    Route::get('orderList',[OrderController::class,'orderListPage'])->name('orderList#page');
    Route::get('orderDetails/{orderCode}',[OrderController::class,'orderDetails'])->name('orderDetails#page');
    Route::get('changeStatus',[OrderController::class,'changeStatus'])->name('order#changeStatus');
    Route::get('confirmOrder',[OrderController::class,'confirmOrder'])->name('confirmOrder');

    Route::get('rejectOrder',[OrderController::class,'rejectOrder'])->name('rejectOrder');

    //sale information
    Route::get('saleInformation',[OrderController::class,'saleInformation'])->name('saleInformation');
    Route::get('productSaleDetail/{orderCode}',[OrderController::class,'productSaleDetail'])->name('productSaleDetail');

    //contactlist
    Route::get('contactList',[ContactController::class,'contactList'])->name('contactList');
    Route::get('contactDetail/{id}',[ContactController::class,'contactDetail'])->name('contactDetail');




});


