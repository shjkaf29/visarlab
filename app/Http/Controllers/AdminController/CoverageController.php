<?php

namespace App\Http\Controllers\AdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coverage;

class CoverageController extends Controller
{
    public function index(){
        $coverage = Coverage::first();
        return view('admin.pages.coverage',compact('coverage'));
    }

    public function store(Request $request){

        $request->validate([
            'title' => 'required|string|max:255',
            'highlight' => 'required|string|max:100',
            'subtitle' => 'required|string|max:255',
        ]);

        $coverage = Coverage::firstOrNew();

        $coverage->title = $request->title;
        $coverage->highlight = $request->highlight;
        $coverage->subtitle = $request->subtitle;

        $coverage->save();

        return redirect()->back()->with('Success', 'Successfully Dumped!!!');

    }
}
