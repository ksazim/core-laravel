<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Carousel;
use App\Models\CountryProgram;
use App\Models\Program;
use App\Models\Country;
use App\Models\Offer;
use App\Models\GeneralService;
use App\Models\Setup;
use App\Models\Faq;
use App\Models\CountryUniversity;

class LandingPageController extends Controller
{
    public function index()
    {
        $banner   = Carousel::get();
        $countries = Country::take(4)->get();
        $services = GeneralService::first();
        $programs = Program::with('services')->get();

        return response()->json([
            'banner'   => $banner,
            'services' => $services,
            'countries' => $countries,
            'programs' => $programs
        ], 200);
    }

    public function programs()
    {
        $programs = Country::with('programs')->get();

        return response()->json([
            'programs' => $programs
        ], 200);
    }

    public function offers()
    {
        $offers = Offer::get();

        return response()->json([
            'offers' => $offers
        ], 200);
    }

    public function faqs()
    {
        $faqs = Faq::all()->groupBy('category');

        return response()->json([
            'faqs' => $faqs
        ], 200);
    }

    public function universities()
    {
        $universities = CountryUniversity::with('country')->get();

        return response()->json([
            'universities' => $universities
        ], 200);
    }

    public function system()
    {
        $system = Setup::first();

        return response()->json([
            'system' => $system
        ], 200);
    }
}
