<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\categoryController;
use App\Http\Controllers\productController;
use App\Http\Controllers\userController;

Route::get('/',[HomeController::class,'homePage']);
Route::get('/dashboard',[DashboardController::class,'dashboardPage']);
Route::get('/categoryPage',[categoryController::class,'categoryPage']);
Route::get('/productPage',[productController::class,'productPage']);
Route::get('/userRegistration',[userController::class,'userRegistrationPage']);
Route::get('/userLogin',[userController::class,'userLoginPage']);
Route::get('/resetPassword',[userController::class,'resetPasswordPage']);
Route::get('/sendOtp',[userController::class,'sendOtpPage']);
Route::get('/verifyOtp',[userController::class,'verifyOtpPage']);
Route::get('/userProfile',[userController::class,'profilePage']);