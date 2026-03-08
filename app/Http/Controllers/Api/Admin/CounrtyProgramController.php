<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator; 
use App\Models\CountryProgram;
use App\Http\Resources\CountryProgramResource;

class CounrtyProgramController extends Controller
{
    public function list(Request $request, $countryId)
    {
        try {
            // Get pagination parameters
            $page = $request->input('page', 1);
            $limit = $request->input('limit', 10);
            
            // Build query
            $query = CountryProgram::query();
            
            // Filter by country_id from route parameter
            $query->where('country_id', $countryId);
            
            // Apply additional filters if provided
            if ($request->has('search')) {
                $query->where('name', 'like', '%' . $request->search . '%');
            }
            
            if ($request->has('category')) {
                $query->where('category', $request->category);
            }
            
            if ($request->has('status')) {
                $query->where('status', $request->status);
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
                'list' => CountryProgramResource::collection($paginated->items()),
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
            $single = CountryProgram::find($id);

            if(!$single) {
                return response()->json([
                    'message' => "Program not found"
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
        // Validation
        $validate = Validator::make($request->all(), [
            'country_id' => 'required|integer|exists:countries,id',
            'program_id' => 'required|integer|exists:programs,id',
            'status' => 'required|in:active,inactive'
        ]);

        if($validate->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validate->errors()
            ], 422);
        }

        try {
            $service = CountryProgram::create([
                'country_id' => $request->country_id,
                'program_id' => $request->program_id,
                'duration' => $request->duration,
                'partner_university_count' => $request->partner_university_count,
                'success_rate' => $request->success_rate,
                'overview' => $request->overview,
                'features' => $request->features,
                'intake' => $request->intake,
                'international_students_count' => $request->international_students_count,
                'average_tution' => $request->average_tution,
                'application_deadline' => $request->application_deadline,
                'visa_processing_time' => $request->visa_processing_time,
                'work_permit' => $request->work_permit,
                'status' => $request->status
            ]);

            return response()->json([
                'message' => "Program created successfully!",
                'data' => $service
            ], 201);
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error: " . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        // Validation
        $validate = Validator::make($request->all(), [
            'country_id' => 'required|integer|exists:countries,id',
            'program_id' => 'required|integer|exists:programs,id',
            'status' => 'required|in:active,inactive'
        ]);

        if($validate->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validate->errors()
            ], 422);
        }

        try {
            $item = CountryProgram::find($id); 

            if(!$item) {
                return response()->json([
                    'message'  => 'Program not found'
                ], 404);    
            }

            // Handle file upload if present
            $filePath = $item->flag;
            if ($request->hasFile('flag')) {
                $filePath = uploadFile($request->file('flag'), 'country');
            }

            // Update the program
            $item->update([
                'country_id' => $request->country_id,
                'program_id' => $request->program_id,
                'duration' => $request->duration,
                'partner_university_count' => $request->partner_university_count,
                'success_rate' => $request->success_rate,
                'overview' => $request->overview,
                'features' => $request->features,
                'intake' => $request->intake,
                'international_students_count' => $request->international_students_count,
                'average_tution' => $request->average_tution,
                'application_deadline' => $request->application_deadline,
                'visa_processing_time' => $request->visa_processing_time,
                'work_permit' => $request->work_permit,
                'status' => $request->status
            ]);

            // Sync categories if provided
            if ($request->has('category_id')) {
                $item->categories()->sync($request->category_id);  
            }

            return response()->json([
                'message' => "Program updated successfully!",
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
            $item = CountryProgram::find($id);

            if(!$item) {
                return response()->json([
                    'message'  => 'Program not found'
                ], 404);    
            }

            $item->delete();

            return response()->json([
                'message' => "Program deleted successfully!"
            ], 200);
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error: " . $e->getMessage()
            ], 500);
        }
    }
}