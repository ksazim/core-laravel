<?php

namespace App\Http\Controllers\Api\Admin\Country;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator; 
use App\Models\CountryProgramResource;

class ProgramResourceController extends Controller
{
    public function list(Request $request)
    {
        try {
            return response()->json([
                'list' => CountryProgramResource::where('country_program_id', $request->country_program_id)->get()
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
            $single = CountryProgramResource::find($id);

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
            'country_program_id' => 'required|string|max:255',
            'file_name'          => 'required|string|max:255',
            'status'             => 'required|in:active,inactive'
        ]);

        if($validate->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validate->errors()
            ], 422);  // Changed to 422 for validation errors
        }

        try {
            $filePath = '';

            if ($request->hasFile('file')) {
                $filePath = uploadFile($request->file('file'), 'program');
            }

            $service = CountryProgramResource::create([
                'country_program_id' => $request->country_program_id,
                'file_name'          => $request->file_name,
                'file_path'          => $filePath,
                'status'             => $request->status
                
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
            'country_program_id' => 'required|string|max:255',
            'file_name'          => 'required|string|max:255',
            'status'             => 'required|in:active,inactive'
        ]);

        if($validate->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validate->errors()
            ], 422);
        }

        try {
            $item = CountryProgramResource::find($id); 

            if(!$item) {
                return response()->json([
                    'message'  => 'Service not found'
                ], 404);    
            }

            $filePath = $item->file_path;

            if ($request->hasFile('file')) {
                $filePath = uploadFile($request->file('file'), 'program');
            }

            $item->update([
                'country_program_id' => $request->country_program_id,
                'file_name'          => $request->file_name,
                'file_path'          => $filePath,
                'status'             => $request->status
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
            $item = CountryProgramResource::find($id);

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
