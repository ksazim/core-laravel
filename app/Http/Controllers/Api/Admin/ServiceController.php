<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator; 
use App\Models\Program;

class ServiceController extends Controller
{
    public function list(Request $request)
    {
        try {
            // Get pagination parameters
            $page = $request->input('page', 1);
            $limit = $request->input('limit', 10);
            
            // Build query
            $query = Program::query();
            
            // Apply filters if provided
            if ($request->has('search')) {
                $query->where('name', 'like', '%' . $request->search . '%');
            }
            
            if ($request->has('status')) {
                $query->where('status', $request->status);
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
            $single = Program::find($id);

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
            'name'       => 'required|string|max:255',
            'status'     => 'required|in:active,inactive'
        ]);

        if($validate->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validate->errors()
            ], 422);  // Changed to 422 for validation errors
        }

        try {
            $service = Program::create([
                'name' => $request->name,
                'status' => $request->status,
                'description' => $request->description,
                'short_description' => $request->short_description,
                'duration' => $request->duration,
                'partner_university_count' => $request->partner_university_count,
                'success_rate' => $request->success_rate,
                'overview' => $request->overview,
                'features' => $request->features ? json_encode($request->features) : null,
                'intake' => $request->intake,
                'program_level' => $request->program_level,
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

    public function update(Request $request, $id)
    {
        $validate = Validator::make($request->all(), [
            'name'       => 'required|string|max:255',
            'status'     => 'required|in:active,inactive,pending'
        ]);

        if($validate->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validate->errors()
            ], 422);
        }

        try {
            $item = Program::find($id); 

            if(!$item) {
                return response()->json([
                    'message'  => 'Service not found'
                ], 404);    
            }

            $item->update([
                'name' => $request->name,
                'status' => $request->status,
                'description' => $request->description,
                'short_description' => $request->short_description,
                'duration' => $request->duration,
                'partner_university_count' => $request->partner_university_count,
                'success_rate' => $request->success_rate,
                'overview' => $request->overview,
                'features' => $request->features ? json_encode($request->features) : null,
                'intake' => $request->intake,
                'program_level' => $request->program_level,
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
            $item = Program::find($id);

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