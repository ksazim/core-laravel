<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Country;
use App\Models\Program;

use App\Http\Resources\SystemResource;

class SystemConrtoller extends Controller
{
    public function programs()
    {
        return response()->json([
            'programs' => SystemResource::collection(Program::get())
        ], 200);
    }

    public function countries()
    {
        return response()->json([
            'countries' => SystemResource::collection(Country::get())
        ], 200);
    }
}
