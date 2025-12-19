<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('index');
    }

    public function shop()
    {
        return view('shop');
    }

    public function about()
    {
        return view('about');
    }
    public function contact()
    {
        return view('contact');
    }
}
