<?php

namespace App\Http\Controllers;

use App\Models\Courier;
use Illuminate\Http\Request;

class CourierController extends Controller
{
    public function index(Request $request)
    {
        $query = Courier::query();

        // \Log::info('Request: ' . json_encode($request->all()));

        if ($request->filled('search')) {
            $words = preg_split('/\s+/', trim($request->search));

            foreach ($words as $word) {
                $query->where('name', 'like', '%' . $word . '%');
            }
        }

        if ($request->filled('level')) {
            $levels = explode(',', $request->level);
            $query->whereIn('level', $levels);
        }

        if ($request->get('sort') === 'registered_at') {
            $query->orderBy('registered_at');
        } else {
            $query->orderBy('name');
        }

        return response()->json([
            'data' => $query->paginate(10),
            'message' => 'Couriers fetched successfully',
            'status' => 'success'
        ], 200);
    }

    public function show(Courier $courier)
    {
        return response()->json([
            'data' => $courier,
            'message' => 'Courier fetched successfully',
            'status' => 'success'
        ], 200);
    }

    public function store(Request $request)
    {

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'email' => 'nullable|email|max:255|unique:couriers,email',
                'level' => 'required|integer|between:1,5',
                'vehicle_type' => 'nullable|string|max:50',
                'license_plate' => 'nullable|string|max:20',
                'registered_at' => 'required|date',
            ]);

            $courier = Courier::create($validated);
            return response()->json([
                'data' => $courier,
                'message' => 'Courier created successfully',
                'status' => 'success'
            ], 201);
        } catch (\Throwable $e) {
            \Log::error('Failed to create courier: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create courier',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, Courier $courier)
    {
        
        try {

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'email' => 'nullable|email|max:255|unique:couriers,email,' . $courier->id,
                'level' => 'required|integer|between:1,5',
                'vehicle_type' => 'nullable|string|max:50',
                'license_plate' => 'nullable|string|max:20',
                'registered_at' => 'required|date',
            ]);

            $courier->update($validated);

            return response()->json([
                'data' => $courier,
                'message' => 'Courier updated successfully',
                'status' => 'success'
            ], 200);
        } catch (\Throwable $e) {
            \Log::error('Failed to update courier: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update courier',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Courier $courier)
    {
        try {
            $courier->delete();
            
            return response()->json([
                'message' => 'Courier deleted successfully',
                'status' => 'success'
            ], 200);

        } catch (\Throwable $e) {
            \Log::error('Failed to delete courier: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete courier',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
