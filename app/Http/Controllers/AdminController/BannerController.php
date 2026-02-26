<?php

namespace App\Http\Controllers\AdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;

class BannerController extends Controller
{
    public function banner(){
        $banner = Banner::first();
        return view('admin.pages.banner',compact('banner'));
    }

    public function store(Request $request){
        $request->validate([
            'small_heading' => 'required|string|max:255',
            'heading' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:png,jpg,jpeg|max:2048'
        ]);

        $imagePath=null;

        if($request->hasFile('image')){
            $imagePath = $request->file('image')->store('photos','public');
        }

        $banner = Banner::firstOrNew();

        $banner->small_heading = $request->small_heading;

        $banner->heading = $request->heading;

        $banner->image = $imagePath;

        $banner->description = $request->description;


        $banner->save();

        return redirect()->back()->with('Success','Successfully dumped in database');
    }

}
