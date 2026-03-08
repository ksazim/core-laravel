<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;
use App\Models\CountryUniversity;

class UniversityController extends Controller
{
    /**
     * List all universities with pagination, search & filters
     */
    public function list(Request $request)
    {
        try {
            $page  = $request->input('page', 1);
            $limit = $request->input('limit', 10);

            $query = CountryUniversity::with('country');

            if ($request->filled('search')) {
                $query->where('name', 'like', '%' . $request->search . '%');
            }

            if ($request->filled('country_id')) {
                $query->where('country_id', $request->country_id);
            }

            $sortBy    = $request->input('sort_by', 'created_at');
            $sortOrder = $request->input('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            $paginated = $query->paginate($limit, ['*'], 'page', $page);

            $items = collect($paginated->items())->map(function ($item) {
                $item->programs = $item->programs ? json_decode($item->programs) : [];
                return $item;
            });

            return response()->json([
                'list' => $items,
                'pagination' => [
                    'current_page' => $paginated->currentPage(),
                    'total_pages'  => $paginated->lastPage(),
                    'total'        => $paginated->total(),
                    'per_page'     => $paginated->perPage(),
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Internal Server Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get a single university by ID
     */
    public function single(string $id)
    {
        try {
            $university = CountryUniversity::with('country')->find($id);

            if (!$university) {
                return response()->json(['message' => 'University not found'], 404);
            }

            $university->programs = $university->programs ? json_decode($university->programs) : [];

            return response()->json(['university' => $university], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Internal Server Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Create a new university
     */
    public function store(Request $request)
    {
        try {
            $validate = Validator::make($request->all(), [
                'name'              => 'required|string|max:255',
                'logo'              => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
                'country_id'        => 'required|exists:countries,id',
                'address'           => 'nullable|string|max:255',
                'ranking'           => 'nullable|string|max:100',
                'established'       => 'nullable|date',
                'students_enrolled' => 'nullable|string|max:100',
                'acceptance_rate'   => 'nullable|string|max:100',
                'tuition_fee'       => 'nullable|string|max:255',
                'duration'          => 'nullable|string|max:100',
                'intake_session'    => 'nullable|string|max:255',
                'language'          => 'nullable|string|max:255',
                'programs'          => 'nullable|array',
                'programs.*'        => 'string|max:255',
                'website'           => 'nullable|url|max:255',
            ]);

            if ($validate->fails()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors'  => $validate->errors()
                ], 422);
            }

            $logoPath = uploadFile($request->file('logo'), 'universities/logos');

            $university = CountryUniversity::create([
                'name'              => $request->name,
                'logo'              => $logoPath,
                'country_id'        => $request->country_id,
                'address'           => $request->address,
                'ranking'           => $request->ranking,
                'established'       => $request->established,
                'students_enrolled' => $request->students_enrolled,
                'acceptance_rate'   => $request->acceptance_rate,
                'tuition_fee'       => $request->tuition_fee,
                'duration'          => $request->duration,
                'intake_session'    => $request->intake_session,
                'language'          => $request->language,
                'programs'          => $request->filled('programs') ? json_encode($request->programs) : null,
                'website'           => $request->website,
            ]);

            $university->programs = $university->programs ? json_decode($university->programs) : [];

            return response()->json([
                'message'    => 'University created successfully!',
                'university' => $university
            ], 201);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Internal Server Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Update an existing university
     */
    public function update(Request $request, string $id)
    {
        try {
            $university = CountryUniversity::find($id);

            if (!$university) {
                return response()->json(['message' => 'University not found'], 404);
            }

            $validate = Validator::make($request->all(), [
                'name'              => 'sometimes|required|string|max:255',
                'logo'              => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
                'country_id'        => 'sometimes|required|exists:countries,id',
                'address'           => 'nullable|string|max:255',
                'ranking'           => 'nullable|string|max:100',
                'established'       => 'nullable|date',
                'students_enrolled' => 'nullable|string|max:100',
                'acceptance_rate'   => 'nullable|string|max:100',
                'tuition_fee'       => 'nullable|string|max:255',
                'duration'          => 'nullable|string|max:100',
                'intake_session'    => 'nullable|string|max:255',
                'language'          => 'nullable|string|max:255',
                'programs'          => 'nullable|array',
                'programs.*'        => 'string|max:255',
                'website'           => 'nullable|url|max:255',
            ]);

            if ($validate->fails()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors'  => $validate->errors()
                ], 422);
            }

            // Keep old logo unless a new one is uploaded
            $logoPath = $university->logo;
            if ($request->hasFile('logo')) {
                $logoPath = uploadFile($request->file('logo'), 'universities/logos');
            }

            $university->update([
                'name'              => $request->input('name', $university->name),
                'logo'              => $logoPath,
                'country_id'        => $request->input('country_id', $university->country_id),
                'address'           => $request->input('address', $university->address),
                'ranking'           => $request->input('ranking', $university->ranking),
                'established'       => $request->input('established', $university->established),
                'students_enrolled' => $request->input('students_enrolled', $university->students_enrolled),
                'acceptance_rate'   => $request->input('acceptance_rate', $university->acceptance_rate),
                'tuition_fee'       => $request->input('tuition_fee', $university->tuition_fee),
                'duration'          => $request->input('duration', $university->duration),
                'intake_session'    => $request->input('intake_session', $university->intake_session),
                'language'          => $request->input('language', $university->language),
                'programs'          => $request->has('programs')
                                        ? json_encode($request->programs)
                                        : $university->programs,
                'website'           => $request->input('website', $university->website),
            ]);

            $university->programs = $university->programs ? json_decode($university->programs) : [];

            return response()->json([
                'message'    => 'University updated successfully!',
                'university' => $university
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Internal Server Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Delete a university
     */
    public function destroy(string $id)
    {
        try {
            $university = CountryUniversity::find($id);

            if (!$university) {
                return response()->json(['message' => 'University not found'], 404);
            }

            $university->delete();

            return response()->json(['message' => 'University deleted successfully!'], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Internal Server Error: ' . $e->getMessage()], 500);
        }
    }
}
