<?php

use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('user/home', [UserController::class, 'userHome'])->name('user.home');

Route::group(['prefix' => 'user', 'middleware' => 'usermiddleware'], function () {

    Route::group(['prefix' => 'profile'], function () {
        Route::get('profilechange/password', [ProfileController::class, 'changePasswordPage'])->name('userProfile.changePasswordPage');
        Route::post('profilechange/password', [ProfileController::class, 'changePassword'])->name('userProfile.changePassword');
        Route::get('edit', [ProfileController::class, 'editProfilePage'])->name('user.profile.editPage');
        Route::post('update', [ProfileController::class, 'updateProfile'])->name('user.profile.update');
        Route::get('detail/{id}', [ProfileController::class, 'detail'])->name('user.profileDetail');
    });

    Route::group(['prefix' => 'home'], function () {
        Route::get('list', [UserController::class, 'listPage'])->name('user.ListPage');
    });

});
