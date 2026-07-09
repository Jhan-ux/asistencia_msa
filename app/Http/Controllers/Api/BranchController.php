<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\JsonResponse;

class BranchController extends Controller
{
    public function index(): JsonResponse
    {
        $branches = Branch::where('is_active', true)
            ->select('id', 'name', 'code', 'address', 'latitude', 'longitude', 'geofencing_radius', 'timezone')
            ->get();

        return response()->json(['branches' => $branches]);
    }

    public function show(Branch $branch): JsonResponse
    {
        if (!$branch->is_active) {
            return response()->json(['message' => 'Sucursal no encontrada.'], 404);
        }

        return response()->json([
            'branch' => $branch->load('organization:id,name'),
            'employee_count' => $branch->employees()->where('is_active', true)->count(),
        ]);
    }
}