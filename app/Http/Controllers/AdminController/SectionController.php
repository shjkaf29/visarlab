<?php

namespace App\Http\Controllers\AdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Section;

class SectionController extends Controller{

    public function about(){
        $section = Section::first();
        return view("admin.pages.about", compact('section'));
    }

    public function store(Request $request){
        $request->validate([
            "heading"=>'required|string|max:255',
            "paragraph"=>'nullable|string',
            "image"=>'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $section = Section::firstOrNew();

        $section->heading = $request->heading;

        $section->paragraph = $request->paragraph;

        if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/sections'), $filename);
        $section->image = 'uploads/sections/' . $filename;
        }

        $section->save();

        return redirect()->back()->with("message", "Uploaded SUCCESSFULLY in database!!!");

    }
}
