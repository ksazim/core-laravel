<?php

namespace App\Http\Controllers\Api\Admin\Country;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator; 
use App\Models\ProgramApplicationProcess;

class ProgramApplicationProcessController extends Controller
{
    public function list(Request $request)
    {
        try {
            return response()->json([
                'list' => ProgramApplicationProcess::where('country_program_id', $request->country_program_id)->get()
            ], 200);
        } catch(\Exception $e) {
            return response()->json([
                'message' => 'Internal Server Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        // FIX: Proper validation
        $validate = Validator::make($request->all(), [
            'title'           => 'required',
            'short_description' => 'required'
        ]);

        if($validate->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validate->errors()
            ], 422);  // Changed to 422 for validation errors
        }

        try {
            $service = ProgramApplicationProcess::create([
                'title' => $request->title,
                'country_program_id' => $request->country_program_id,
                'short_description' => $request->short_description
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
            'title'           => 'required',
            'short_description' => 'required'
        ]);

        if($validate->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validate->errors()
            ], 422);
        }

        try {
            $item = ProgramApplicationProcess::find($id); 

            if(!$item) {
                return response()->json([
                    'message'  => 'Service not found'
                ], 404);    
            }

            $item->update([
                'title' => $request->title,
                'country_program_id' => $request->country_program_id,
                'short_description' => $request->short_description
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
            $item = ProgramApplicationProcess::find($id);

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
