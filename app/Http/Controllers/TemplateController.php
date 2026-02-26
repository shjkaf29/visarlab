<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\About;
use App\Models\Banner;
use App\Models\Video;
use App\Models\Feature;
use App\Models\Pricing;
use App\Models\Faq;
use App\Models\Coverage;
use App\Models\Benefit;
use App\Models\Testimonials;
use App\Models\Beneficial;
use App\Http\Controllers\AdminController\SectionController;
use App\Http\Controllers\AdminController\BannerController;
use App\Http\Controllers\AdminController\FeatureController;
use App\Http\Controllers\AdminController\PricingController;
use App\Http\Controllers\AdminController\FaqController;
use App\Http\Controllers\AdminController\TestimonialController;
use App\Http\Controllers\AdminController\BeneficialController;

class TemplateController extends Controller{
      public function index(){
        $about = About::first();
        $banner = Banner::first();
        $video = Video::first();

        $features = Feature::where('is_active', true)
                    ->orderBy('sort_order')
                    ->get();

        $prices = Pricing::where('is_active', true)
                  ->orderBy('sort_order')
                  ->get();
        
        $faqs = Faq::latest()->get();

        $coverage = Coverage::first();

        $benefit = Benefit::latest()->first();

        $pricings = Pricing::where('is_active', 1)
                    ->orderBy('sort_order')
                    ->get();

        $testimonials = Testimonials::orderBy('id')->get();

        $beneficial = Beneficial::orderBy('id')->get();

        return view('frontend.pages.home', compact('about','banner','video','features','prices','faqs', 'coverage','benefit','pricings','testimonials','beneficial'));
    }

    public function login()
    {
        return view('frontend.pages.login');
    }

    public function registration()
    {
        return view('frontend.pages.registration');
    }
}




