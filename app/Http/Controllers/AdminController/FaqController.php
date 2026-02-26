<?php

namespace App\Http\Controllers\AdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq;

class FaqController extends Controller
{
    public function faq(){
        $faqs = Faq::orderBy('id')->get();
        return view('admin.pages.faq', compact('faqs'));
    }

    public function store(Request $request){
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string|max:1000',
            'image' => 'nullable|image|mimes:png,jpg,jpeg|max:2048'
        ]);

        $faq = new Faq();
        $faq->question = $request->question;
        $faq->answer = $request->answer;

        $path = null;

        if($request->hasFile('image')){
            $path = $request->file('image')->store('faq','public');
        }

        $faq->image = $path;

        $faq->save();

        return redirect()->back()->with('Success', 'Successfully Dumped!!');
    }

    public function edit($id){
        $faq = Faq::findOrFail($id);
        
    }

    
}
