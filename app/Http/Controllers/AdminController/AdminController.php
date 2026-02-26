<?php

namespace App\Http\Controllers\AdminController;

use App\Http\Controllers\Controller;
use App\Models\Section;
use Illuminate\Http\Request;
use App\Models\About;
use App\Models\Feature;

class AdminController extends Controller
{
    public function index(){
        return view('admin.pages.home');
    }

     public function about(){
        $about = About::first();
        return view('admin.pages.about',compact('about'));
    }

    public function store(Request $request){
       $request->validate([
            'heading' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'image' => 'nullable|mimes:jpg,jpeg,png|max:2048'
        ]);

        $about = About::first() ?? new About();
        
        $imagePath = null;
        
        if($request->hasFile('image')){
            $imagePath = $request->file('image')->store('photos','public');
        }

        $about->image = $imagePath;

        $about->heading = $request->heading;

        $about->description = $request->description;



        $about->save();

        return redirect()->back()->with('success', 'Dumped in database successfully');

    }
}//have to watch image save video
