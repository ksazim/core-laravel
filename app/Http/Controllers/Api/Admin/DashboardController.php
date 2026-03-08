<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Appointment;
use App\Models\Program;
use App\Models\Country;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function stats()
    {
        try {
            $newAppointments = Appointment::where(
                'created_at',
                '>=',
                Carbon::now()->subDays(3)
            )->count();

            $programs = Program::where('status', 'active')->count();
            $countries = Country::count();

            return response()->json([
                'new_appointments' => $newAppointments,
                'programs' => $programs,
                'countries' => $countries
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Internal Server Error'
            ], 500);
        }
    }

    public function appointments()
    {
        try {
            return response()->json([
                'appointments' => Appointment::orderBy('created_at', 'DESC')->take(5)->get()
            ], 200);
        } catch(\Exception $e) {
            return response()->json([
                'message' => 'Internal Server Error'
            ], 500);
        }
    }
}
