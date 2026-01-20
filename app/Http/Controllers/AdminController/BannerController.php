<?php

namespace App\Http\Controllers\AdminController;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function banner()
    {
        $banner = Banner::first();
        return view('admin.pages.banner', compact('banner'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'heading' => 'nullable|string|max:255',
            'subheading' => 'nullable|string|max:255',
            'paragraph' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $banner = Banner::firstOrNew();

        $banner->heading = $request->heading;
        $banner->subheading = $request->subheading;
        $banner->paragraph = $request->paragraph;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time().'_'.$file->getClientOriginerName();
            $file = move(public_path('uploads/sections'), $filename);
            $banner->image = 'uploads/sections/'.$filename;
        }

        $banner->save();

        return redirect()->back()->with('message', 'Banner Section Updated Successfully');

    }
}
