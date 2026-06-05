<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index(){
        $pageTitle = 'Zillur Rahman — Software Engineer';
        return view('frontend.pages.index', compact('pageTitle'));
    }
}
