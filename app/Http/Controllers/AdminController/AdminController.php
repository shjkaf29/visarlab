<?php

namespace App\Http\Controllers\AdminController;

use App\Http\Controllers\Controller;
use App\Models\Section;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(){
        return view('admin.pages.home');
    }
}
