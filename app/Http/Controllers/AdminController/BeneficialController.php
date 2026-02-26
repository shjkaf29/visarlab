<?php

namespace App\Http\Controllers\AdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Beneficial;

class BeneficialController extends Controller
{

    public function index(){
        $beneficials = Beneficial::all();
        return view('admin.pages.beneficial', compact('beneficials'));
    }

    public function store(Request $request){

        $request->validate([
            'section_title' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $beneficial = new Beneficial();

        $beneficial->section_title = $request->section_title;

        $beneficial->title = $request->title;

        $path = null;

        if($request->hasFile('image')){
            $path = $request->file('image')->store('image','public');
        }

        $beneficial->image = $path;

        $beneficial->save();

        return redirect()->back()->with('Success', 'Successfully Dumped!!');

    }

    public function edit($id){
        $beneficial = Beneficial::findOrFail($id);
        $beneficials = Beneficial::all();
        return view('admin.pages.beneficial', compact('beneficial', 'beneficials'));
    }

    public function update(Request $request, $id){

        $request->validate([
            'section_title' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        $beneficial = Beneficial::findOrFail($id);
        $beneficial->section_title = $request->section_title;
        $beneficial->title = $request->title;

        if($request->hasFile('image')){
            $path = $request->file('image')->store('beneficial', 'public');
            $beneficial->image = $path;
        }

        $beneficial->save();

        return redirect()->route('admin.pages.beneficial')->with('success', 'Beneficial Item updated');

    }

    public function delete($id){
        $beneficial = Beneficial::findOrFail($id);
        $beneficial->delete();
        return redirect()->back()->with('success', 'Beneficial Item Deleted');
    }


}
