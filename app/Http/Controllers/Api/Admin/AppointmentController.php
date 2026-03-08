<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator; 
use App\Models\Appointment;

class AppointmentController extends Controller
{
    public function list(Request $request)
    {
        try {
            // Get pagination parameters
            $page = $request->input('page', 1);
            $limit = $request->input('limit', 10);
            
            // Build query
            $query = Appointment::query();
            
            // Apply filters if provided
            if ($request->has('search')) {
                $query->where('name', 'like', '%' . $request->search . '%');
            }
            
            if ($request->has('date')) {
                $query->whereDate('created_at', $request->date);
            }
            
            // Apply sorting
            $sortBy = $request->input('sort_by', 'created_at');
            $sortOrder = $request->input('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);
            
            // Paginate results
            $paginated = $query->paginate($limit, ['*'], 'page', $page);
            
            // Format response to match frontend expectations
            return response()->json([
                'list' => $paginated->items(),
                'pagination' => [
                    'current_page' => $paginated->currentPage(),
                    'total_pages' => $paginated->lastPage(),
                    'total' => $paginated->total(),
                    'per_page' => $paginated->perPage()
                ]
            ], 200);
        } catch(\Exception $e) {
            return response()->json([
                'message' => 'Internal Server Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function single(string $id)
    {
        try {
            // FIX: Use find($id) instead of first()
            $single = Appointment::find($id);

            if(!$single) {
                return response()->json([
                    'message' => "Service not found"
                ], 404);
            }
            
            // Return data directly (not wrapped in 'single')
            return response()->json($single, 200);
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error: " . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        // FIX: Proper validation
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

    public function update(Request $request, $id)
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
            ], 422);
        }

        try {
            $item = Appointment::find($id); 

            if(!$item) {
                return response()->json([
                    'message'  => 'Service not found'
                ], 404);    
            }

            $item->update([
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

            if ($request->category_id) {
                $item->categories()->sync($request->category_id);  
            }

            return response()->json([
                'message' => "Service updated successfully!",
                'data' => $item
            ], 200);
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error: " . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $item = Appointment::find($id);

            if(!$item) {
                return response()->json([
                    'message'  => 'Service not found'
                ], 404);    
            }

            $item->delete();

            return response()->json([
                'message' => "Service deleted successfully!"
            ], 200);
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error: " . $e->getMessage()
            ], 500);
        }
    }
}
