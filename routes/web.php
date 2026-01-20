<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\AdminController\AdminController;
use App\Http\Controllers\AdminController\SectionController;
use App\Http\Controllers\AdminController\BannerController;

Route::get('/', [TemplateController::class, 'index'])->name('frontend.pages.home'); //Home

Route::get('/login',[TemplateController::class, 'login'])->name('frontend.pages.login'); //login

Route::get('/registration', [TemplateController::class, 'registration'])->name('frontend.pages.registration'); //Registration

// Route::get('/about',[TemplateController::class, 'about'])->name('frontend.pages.sections.about');

Route::get('/admin',[AdminController::class, 'index'])->name('admin.pages.home');

Route::get('/admin/about',[SectionController::class, 'about'])->name('admin.pages.about');

Route::post('/admin/about',[SectionController::class, 'store'])->name('about.store');

Route::get('/admin/banner',[BannerController::class, 'banner'])->name('admin.pages.banner');

Route::post('/admin/banner',[BannerController::class, 'store'])->name('banner.store');


