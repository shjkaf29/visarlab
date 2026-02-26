<?php

namespace App\Http\Controllers\AdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feature;

class FeatureController extends Controller
{
    
    public function index(){
        $features = Feature::orderBy('id')->get();
        return view('admin.pages.feature', compact('features'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required|max:1000',
            'icon' => 'required|image',
        ]);

        $feature = new Feature();
        $feature->title = $request->title;
        $feature->description = $request->description;

        if ($request->hasFile('icon')) {
            $feature->icon = $request->file('icon')->store('features', 'public');
        }
        $feature->save();
        return back()->with('success','Feature added');
    }

    public function edit($id){
        $feature = Feature::findOrFail($id);
        $features = Feature::orderBy('sort_order')->get();

        return view('admin.pages.feature', compact('feature','features'));
    }

    public function update(Request $request, $id){
        $feature = Feature::findOrFail($id);
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required|max:1000',
            'icon' => 'nullable|image'
        ]);

        $feature->title = $request->title;
        $feature->description = $request->description;

        if ($request->hasFile('icon')) {
            $feature->icon = $request->file('icon')->store('features', 'public');
        }

        $feature->save();

        return redirect()->route('admin.pages.feature')->with('success','Updated');
    }

    public function destroy($id)
    {
        Feature::findOrFail($id)->delete();
        return back()->with('success','Deleted');
    }
}