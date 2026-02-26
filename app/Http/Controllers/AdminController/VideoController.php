<?php

namespace App\Http\Controllers\AdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;


class VideoController extends Controller
{
    public function video(){
        $video = Video::first();
        return view('admin.pages.video', compact('video'));
    }

    public function store(Request $request){
        $request->validate([
            'heading' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $video = Video::firstOrNew();

        $imagePath = null;

        if($request->hasFile('image')){
            $imagePath = $request->file('image')->store('photos','public');
        }

        $video->image = $imagePath;

        $video->heading = $request->heading;

        $video->description = $request->description;

        $video->save();

        return redirect()->back()->with('Success', 'Go to Hell Successfully');
    }
}
