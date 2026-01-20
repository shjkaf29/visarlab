<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Section;
use App\Models\Banner;
use App\Http\Controllers\AdminController\SectionController;
use App\Http\Controllers\AdminController\BannerController;

class TemplateController extends Controller
{
      public function index(){

        $section = Section::first();
        $banner = Banner::first();

        return view('frontend.pages.home',[
            "section" => $section,
            "banner" => $banner
        ]);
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




