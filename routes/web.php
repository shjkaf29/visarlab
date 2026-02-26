<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\AdminController\AdminController;
use App\Http\Controllers\AdminController\BannerController;
use App\Http\Controllers\AdminController\VideoController;
use App\Http\Controllers\AdminController\FeatureController;
use App\Http\Controllers\AdminController\PricingController;
use App\Http\Controllers\AdminController\FaqController;
use App\Http\Controllers\AdminController\TestimonialController;
use App\Http\Controllers\AdminController\BeneficialController;
use App\Http\Controllers\AdminController\BenefitController;
use App\Http\Controllers\AdminController\CoverageController;

Route::get('/', [TemplateController::class, 'index'])->name('frontend.pages.home'); //Home

Route::get('/login',[TemplateController::class, 'login'])->name('frontend.pages.login'); //login

Route::get('/registration', [TemplateController::class, 'registration'])->name('frontend.pages.registration'); //Registration

// Route::get('/about',[TemplateController::class, 'about'])->name('frontend.pages.sections.about');

Route::get('/admin',[AdminController::class, 'index'])->name('admin.pages.home');

Route::get('/admin/about',[AdminController::class,'about'])->name('admin.pages.about');

Route::post('/admin/about',[AdminController::class, 'store'])->name('admin.pages.about.store');

Route::get('/admin/banner',[BannerController::class, 'banner'])->name('admin.pages.banner');

Route::post('/admin/banner',[BannerController::class,'store'])->name('admin.pages.banner.store');

Route::get('/admin/video',[VideoController::class, 'video'])->name('admin.pages.video');

Route::post('/admin/video',[VideoController::class, 'store'])->name('admin.pages.video.store');

Route::prefix('admin')->group(function () {
    Route::get('/feature', [FeatureController::class,'index'])->name('admin.pages.feature');
    Route::post('/feature/store', [FeatureController::class,'store'])->name('admin.feature.store');
    Route::get('/feature/edit/{id}', [FeatureController::class,'edit'])->name('admin.feature.edit');
    Route::post('/feature/update/{id}', [FeatureController::class,'update'])->name('admin.feature.update');
    Route::delete('/feature/delete/{id}', [FeatureController::class,'destroy'])->name('admin.feature.delete');
});

Route::get('/admin/pricing',[PricingController::class,'pricing'])->name('admin.pages.pricing');

Route::post('/admin/pricing/store',[PricingController::class,'store'])->name('admin.pages.pricing.store');

Route::get('/admin/pricing/edit/{id}',[PricingController::class,'edit'])->name('admin.pages.pricing.edit');

Route::put('/admin/pricing/update/{id}',[PricingController::class,'update'])->name('admin.pages.pricing.update');

Route::delete('/admin/pricing/delete/{id}',[PricingController::class,'delete'])->name('admin.pages.pricing.delete');

Route::prefix('admin')->group(function(){
    Route::get('/faq',[FaqController::class, 'faq'])->name('admin.pages.faq');
    Route::post('/faq/store',[FaqController::class, 'store'])->name('admin.pages.faq.store');
    Route::get('/faq/edit/{id}',[FaqController::class, 'edit'])->name('admin.pages.faq.edit');
    Route::put('/faq/update/{id}',[FaqController::class, 'update'])->name('admin.pages.faq.update');
    Route::delete('/faq/delete/{id}',[FaqController::class, 'delete'])->name('admin.pages.faq.delete');
});

Route::prefix('admin')->group(function(){

    Route::get('testimonials', [TestimonialController::class, 'index'])
        ->name('admin.pages.testimonials');

    Route::post('testimonials', [TestimonialController::class, 'store'])
        ->name('admin.pages.testimonials.store');

    Route::get('testimonials/{id}/edit', [TestimonialController::class, 'edit'])
        ->name('admin.pages.testimonials.edit');

    Route::put('testimonials/{id}', [TestimonialController::class, 'update'])
        ->name('admin.pages.testimonials.update');

    Route::delete('testimonials/{id}', [TestimonialController::class, 'delete'])
        ->name('admin.pages.testimonials.delete');

});

Route::prefix('admin')->group(function(){
    Route::get('/beneficial', [BeneficialController::class, 'index'])->name('admin.pages.beneficial');
    Route::post('/beneficial/store', [BeneficialController::class, 'store'])->name('admin.pages.beneficial.store');
    Route::get('/beneficial/edit/{id}', [BeneficialController::class, 'edit'])->name('admin.pages.beneficial.edit');
    Route::put('/beneficial/{id}', [BeneficialController::class, 'update'])->name('admin.pages.beneficial.update');
    Route::delete('/beneficial/{id}', [BeneficialController::class, 'delete'])->name('admin.pages.beneficial.delete');
});

Route::get('/admin/benefit', [BenefitController::class, 'index'])->name('admin.pages.benefit');

Route::post('/admin/benefit', [BenefitController::class, 'store'])->name('benefit.store');

Route::get('/admin/coverage', [CoverageController::class, 'index'])->name('admin.pages.coverage');

Route::post('/admin/coverage', [CoverageController::class, 'store'])->name('client.store');