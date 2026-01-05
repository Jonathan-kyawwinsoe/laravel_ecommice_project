<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\paymentMethodController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use Illuminate\Support\Facades\Route;

// Route::get('admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard')->middleware('adminmiddleware');

Route::group(['prefix' => 'admin', 'middleware' => 'adminmiddleware'], function () {
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::group(['prefix' => 'category'], function () {
        Route::get('list', [CategoryController::class, 'list'])->name('category.list');
        Route::post('create', [CategoryController::class, 'create'])->name('category.create');
        Route::get('delete/{id}', [CategoryController::class, 'delete'])->name('category.delete');
        Route::get('edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
        Route::post('update/{id}', [CategoryController::class, 'update'])->name('category.update');

    });

    Route::group(['prefix' => 'product'], function () {
        Route::get('createPage', [ProductController::class, 'createPage'])->name('product.createPage');
        Route::post('create', [ProductController::class, 'create'])->name('product.create');
        Route::get('list/{action?}', [ProductController::class, 'list'])->name('product.list');
        Route::get('delete/{id}', [ProductController::class, 'delete'])->name('product.delete');
        Route::get('edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
        Route::post('update', [ProductController::class, 'update'])->name('product.update');
        Route::get('detail/{id}', [ProductController::class, 'detail'])->name('product.detail');
    });

    Route::group(['prefix' => 'profile'], function () {
        Route::get('changePasswordPage', [ProfileController::class, 'changePasswordPage'])->name('profile.changePasswordPage');
        Route::post('changePassword', [ProfileController::class, 'changePassword'])->name('profile.changePassword');
        Route::get('edit', [ProfileController::class, 'editProfile'])->name('profile.edit');
        Route::post('update', [ProfileController::class, 'updateProfile'])->name('profile.update');
        Route::get('detail/{id}', [ProfileController::class, 'detail'])->name('profile.detail');

    });

    Route::group(['middleware' => 'superAdminmiddleware'], function () {
        Route::group(['prefix' => 'payment'], function () {
            Route::get('list', [paymentMethodController::class, 'list'])->name('payment.list');
            Route::post('create', [paymentMethodController::class, 'create'])->name('payment.create');
            Route::get('delete/{id}', [paymentMethodController::class, 'delete'])->name('payment.delete');
            Route::get('edit/{id}', [paymentMethodController::class, 'edit'])->name('payment.edit');
            Route::post('update/{id}', [paymentMethodController::class, 'update'])->name('payment.update');

        });

        Route::group(['prefix' => 'account'], function () {
            Route::get('create/newAdmin', [AdminController::class, 'createNewAdminPage'])->name('account.createAdminPage');
            Route::post('create/newAdmin', [AdminController::class, 'createNewAdmin'])->name('account.createAdmin');
            Route::get('admin/List', [AdminController::class, 'adminListPage'])->name('account.adminList');
            Route::get('admin/delete/{id}', [AdminController::class, 'adminDelete'])->name('account.adminDelete');

            Route::get('user/List', [AdminController::class, 'userList'])->name('account.userList');
            Route::get('user/delete/{id}', [AdminController::class, 'userDelete'])->name('account.userDelete');

        });

    });
});
