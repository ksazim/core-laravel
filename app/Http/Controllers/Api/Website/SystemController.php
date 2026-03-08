<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SystemController extends Controller
{
    public function index()
    {
        $brand = Setup::first();
        $about = About::first();
        $services = Service::all();
        $testimonials = Testimonial::all();

        return view('landing.index', compact(
            'banner',
            'about',
            'services',
            'testimonials'
        ));
    }
}
