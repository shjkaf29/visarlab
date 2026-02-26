<?php

namespace App\Http\Controllers\AdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Benefit;

class BenefitController extends Controller
{
    public function index(){
        $benefit = Benefit::first();
        return view('admin.pages.benefit', compact('benefit'));
    }

    public function store(Request $request){

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',

            'item1_title' => 'required|string|max:255',
            'item1_desc' => 'required|string',

            'item2_title' => 'required|string|max:255',
            'item2_desc' => 'required|string',

            'image1' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'button_link' => 'nullable|string|max:255'
        ]);

        $imageFile1 = null;

        $imageFile2 = null;

        if($request->hasFile('image1')){
            $imageFile1 = $request->file('image1')->store('benefits','public');
        }

        if($request->hasFile('image2')){
            $imageFile2 = $request->file('image2')->store('benefits','public');
        }


        $benefit = new Benefit();
        $benefit->title = $request->title;
        $benefit->description = $request->description;
        $benefit->item1_title = $request->item1_title;
        $benefit->item1_desc = $request->item1_desc;
        $benefit->item2_title = $request->item2_title;
        $benefit->item2_desc = $request->item2_desc;
        $benefit->image1 = $imageFile1;
        $benefit->image2 = $imageFile2;
        $benefit->button_link = $request->button_link;

        $benefit->save();

        return redirect()->back()->with('Success', 'Successfully dumped!!!');


    }
}
