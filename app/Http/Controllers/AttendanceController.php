<?php

namespace App\Http\Controllers;

use App\Http\Requests\MarkAttendanceRequest;
use App\Services\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function __construct(protected AttendanceService $service) {}

    public function mark(MarkAttendanceRequest $request): JsonResponse
    {
        try {
            $token = $this->service->validateToken($request->validated('token'));
            $employee = Auth::user()->employee;

            if (! $employee) {
                return response()->json(['message' => 'El usuario no está registrado como empleado.'], 403);
            }

            $branch = $token->branch;
            $distance = null;
            if ($request->has('latitude') && $request->has('longitude') && $branch) {
                $distance = $this->service->calculateDistance(
                    $branch->latitude,
                    $branch->longitude,
                    (float) $request->validated('latitude'),
                    (float) $request->validated('longitude')
                );
                $maxDistance = $branch->geofencing_radius ?? (int) config('services.msa.geofencing_radius', 200);
                if ($distance > $maxDistance) {
                    return response()->json(['message' => 'Ubicación fuera del radio permitido.'], 403);
                }
            }

            $attendance = $this->service->mark(
                $employee,
                $request->validated('type'),
                $token,
                [
                    'latitude' => $request->validated('latitude'),
                    'longitude' => $request->validated('longitude'),
                    'distance' => $distance,
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]
            );

            return response()->json([
                'message' => 'Marcado registrado correctamente.',
                'attendance' => $attendance,
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function status(): JsonResponse
    {
        $employee = Auth::user()->employee;
        if (! $employee) {
            return response()->json(['message' => 'Sin empleado asociado.'], 403);
        }

        $today = $employee->attendances()->whereDate('date', today())->first();

        return response()->json([
            'employee' => $employee->fullName(),
            'entry' => $today?->entry_time?->format('H:i'),
            'exit' => $today?->exit_time?->format('H:i'),
            'status' => $today?->status,
        ]);
    }
}
