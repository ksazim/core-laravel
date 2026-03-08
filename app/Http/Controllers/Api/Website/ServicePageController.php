<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Program;
use App\Models\Country;

class ServicePageController extends Controller
{
    public function program($id)
    {
        $program = Program::with([
            'countries', 
            'countries.eligibilities',
            'countries.services',
            'countries.resources',
            'countries.applicationProcess',
            'countries.specializations',
        ])->where('id', $id)->first();

        return response()->json([
            'program' => $program
        ], 200);
    }

    public function country($id)
    {
        $country = Country::with([
            'programs', 
            'programs.eligibilities',
            'programs.services',
            'programs.resources',
            'programs.applicationProcess',
            'programs.specializations',
        ])->where('id', $id)->first();

        return response()->json([
            'country' => $country
        ], 200);
    }
}
