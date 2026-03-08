<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator; 

use App\Models\Appointment;
use App\Models\Contact;
use App\Models\Subscription;

class UserEngagementController extends Controller
{
    public function appointment(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'first_name'       => 'required',
            'last_name'        => 'required',
            'phone'            => 'required',
            'program_id'       => 'required',
            'country_id'       => 'required',
            'terms_conditions' => 'required'
        ]);

        if($validate->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validate->errors()
            ], 422);  // Changed to 422 for validation errors
        }

        try {
            $service = Appointment::create([
                'first_name'                 => $request->first_name,
                'last_name'                  => $request->last_name,
                'email'                      => $request->email,
                'phone'                      => $request->phone,
                'program_id'                 => $request->program_id,
                'country_id'                 => $request->country_id,
                'field_of_study'             => $request->field_of_study,
                'preferred_country'          => $request->preferred_country,
                'current_education'          => $request->current_education,
                'preferred_intake'           => $request->preferred_intake,
                'preferred_appointment_date' => $request->preferred_appointment_date,
                'preferred_appointment_slot' => $request->preferred_appointment_slot,
                'appointment_information'    => $request->appointment_information,
                'terms_conditions'           => $request->terms_conditions,
                'read'                       => 'yes'
            ]);

            return response()->json([
                'message' => "Service created successfully!",
                'data' => $service
            ], 200);
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error: " . $e->getMessage()
            ], 500);
        }
    }

    public function contact(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name'             => 'required',
            'email'            => 'required',
            'phone'            => 'required',
            'subject'          => 'required',
            'message'          => 'required',
            'terms_conditions' => 'required'
        ]);

        if($validate->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validate->errors()
            ], 422);  // Changed to 422 for validation errors
        }

        try {
            $service = Contact::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'subject' => $request->subject,
                'preferred_country' => $request->preferred_country,
                'message' => $request->message,
                'send_updates' => $request->send_updates,
                'terms_conditions' => $request->terms_conditions,
                'read' => 'no',
            ]);

            return response()->json([
                'message' => "Service created successfully!",
                'data' => $service
            ], 201);
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error: " . $e->getMessage()
            ], 500);
        }
    }

    public function subscription(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'email' => 'required|email|unique:subscriptions,email'
        ]);

        if($validate->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validate->errors()
            ], 422);  // Changed to 422 for validation errors
        }

        try {
            $service = Subscription::create([
                'email' => $request->email
            ]);

            return response()->json([
                'message' => "Service created successfully!",
                'data' => $service
            ], 201);
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error: " . $e->getMessage()
            ], 500);
        }
    }
}
