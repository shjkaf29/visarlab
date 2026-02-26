<?php

namespace App\Http\Controllers\AdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pricing;

class PricingController extends Controller
{
    public function pricing()
    {
        $pricings = Pricing::all();
        return view('admin.pages.pricing', compact('pricings'));
    }

    public function store(Request $request){
    
    $request->validate([
        'name'        => 'required|string|max:255',
        'price'       => 'required|string|max:50',
        'duration'    => 'required|string|max:50',
        'features'    => 'required|string|max:255',
        'bg_image'    => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        'button_text' => 'nullable|string|max:50',
        'button_link' => 'nullable|string|max:255',
        'sort_order'  => 'nullable|integer',
        'is_active'   => 'nullable|boolean',
    ]);

    $pricing = new Pricing();
    $pricing->name = $request->name;
    $pricing->price = $request->price;
    $pricing->duration = $request->duration;
    $pricing->features = $request->features;
    $pricing->button_text = $request->button_text ?? 'Get Started Now';
    $pricing->button_link = $request->button_link ?? '#';
    $pricing->sort_order = $request->sort_order ?? 0;
    $pricing->is_active = $request->is_active ?? 1;

    if($request->hasFile('bg_image')){
        $path = $request->file('bg_image')->store('pricing', 'public');
        $pricing->bg_image = $path;
    }

    $pricing->save();

    return redirect()->back()->with('success','Plan added');
    }

    public function edit($id){
        $pricing = Pricing::findOrFail($id);
        $pricings = Pricing::all();
        return view('admin.pages.pricing', compact('pricing','pricings'));
    }

    public function update(Request $request, $id){
    $request->validate([
        'name'        => 'required|string|max:255',
        'price'       => 'required|string|max:50',
        'duration'    => 'required|string|max:50',
        'features'    => 'required|string|max:255',
        'button_text' => 'nullable|string|max:50',
        'button_link' => 'nullable|string|max:255',
        'sort_order'  => 'nullable|integer',
        'is_active'   => 'nullable|boolean',
    ]);

    $pricing = Pricing::findOrFail($id);
    $pricing->name = $request->name;
    $pricing->price = $request->price;
    $pricing->duration = $request->duration;
    $pricing->features = $request->features;
    $pricing->button_text = $request->button_text ?? 'Get Started Now';
    $pricing->button_link = $request->button_link ?? '#';
    $pricing->sort_order = $request->sort_order ?? 0;
    $pricing->is_active = $request->is_active ?? 1;

    $pricing->save();

    return redirect()->route('admin.pages.pricing')->with('success','Updated');

    }

    public function delete($id){
        $pricing = Pricing::findOrFail($id);
        $pricing->delete();
        return redirect()->back()->with('success','Deleted');
    }
}