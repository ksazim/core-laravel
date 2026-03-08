<?php

namespace App\Http\Controllers\Api\Admin\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator; 
use App\Models\Carousel;

class CarouselController extends Controller
{
    public function list(Request $request)
    {
        try {
            // Get pagination parameters
            $page = $request->input('page', 1);
            $limit = $request->input('limit', 10);
            
            // Build query
            $query = Carousel::query();
            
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
            $single = Carousel::find($id);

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
            'file_name' => 'required|image|mimes:jpeg,jpg,png,gif', 
            'status'     => 'required|in:active,inactive'
        ]);

        if($validate->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validate->errors()
            ], 422);  // Changed to 422 for validation errors
        }

        $filePath = '';

        if ($request->hasFile('file_name')) {
            $filePath = uploadFile($request->file('file_name'), 'carousel');
        }

        $service = Carousel::create([
            'file_name' => $filePath,
            'title' => $request->title,
            'secondary_title' => $request->secondary_title,
            'link_title' => $request->link_title,
            'link_path' => $request->link_path,
            'status' => $request->status
        ]);

        return response()->json([
            'message' => "Carousel created successfully!",
            'data' => $service
        ], 200);
        try {
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error: " . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $item = Carousel::find($id); 

            if(!$item) {
                return response()->json([
                    'message'  => 'Service not found'
                ], 404);    
            }

            $filePath = $item->file_name;

            if ($request->hasFile('file_name')) {
                $filePath = uploadFile($request->file('file_name'), 'carousel');
            }

            $item->update([
                'file_name' => $filePath,
                'title' => $request->title,
                'secondary_title' => $request->secondary_title,
                'link_title' => $request->link_title,
                'link_path' => $request->link_path,
                'status' => $request->status
            ]);

            return response()->json([
                'message' => "Carousel updated successfully!",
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
            $item = Carousel::find($id);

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
