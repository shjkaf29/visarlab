<?php

namespace App\Http\Controllers\AdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonials;

class TestimonialController extends Controller
{
    public function index(){
        $testimonials = Testimonials::latest()->get();
        return view('admin.pages.testimonials', compact('testimonials'));
    }

    public function store(Request $request){

        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string'
        ]);

        $testimonial = new Testimonials();
        $testimonial->name = $request->name;
        $testimonial->title = $request->title;
        $testimonial->rating = $request->rating;
        $testimonial->message = $request->message;

        $testimonial->save();

        return redirect()->back()->with('Success', 'Successfully Dumped');

    }

    public function edit($id){
        $testimonial = Testimonials::findOrFail($id);
        $testimonials = Testimonials::all();
        return view('admin.pages.testimonials', compact('testimonial','testimonials'));
    }

    public function update(Request $request, $id){

        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string'
        ]);

        $testimonial = Testimonials::findOrFail($id);

        $testimonial->name = $request->name;
        $testimonial->title = $request->title;
        $testimonial->rating = $request->rating;
        $testimonial->message = $request->message;

        $testimonial->save();

        return redirect()->route('admin.pages.testimonials')->with('success','Updated');
    }

    public function delete($id){
        $testimonial = Testimonials::findOrFail($id);
        $testimonial->delete();
        return redirect()->back()->with('success', 'successfully deleted!!');
    }

}
