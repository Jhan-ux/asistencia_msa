<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MarkAttendanceRequest;
use App\Models\Attendance;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceApiController extends Controller
{
    public function __construct(
        protected AttendanceService $attendanceService
    ) {}

    public function mark(MarkAttendanceRequest $request): JsonResponse
    {
        try {
            $token = $this->attendanceService->validateToken($request->validated('token'));
            $employee = $request->user()->employee;

            if (!$employee) {
                return response()->json(['message' => 'El usuario no está registrado como empleado.'], 403);
            }

            $branch = $token->branch;
            $distance = null;

            if ($request->has('latitude') && $request->has('longitude') && $branch) {
                $distance = $this->attendanceService->calculateDistance(
                    (float) $branch->latitude,
                    (float) $branch->longitude,
                    (float) $request->latitude,
                    (float) $request->longitude
                );

                $maxDistance = $branch->geofencing_radius ?? config('services.msa.geofencing_radius', 200);

                if ($distance > $maxDistance) {
                    return response()->json(['message' => 'No te encuentras dentro del área autorizada.'], 403);
                }
            }

            $meta = [
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'distance' => $distance,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ];

            $type = $request->validated('type');
            $attendance = $this->attendanceService->mark($employee, $type, $token, $meta);

            return response()->json([
                'message' => $type === 'entry' ? 'Entrada registrada correctamente.' : 'Salida registrada correctamente.',
                'attendance' => [
                    'id' => $attendance->id,
                    'date' => $attendance->date->toDateString(),
                    'entry_time' => $attendance->entry_time?->format('H:i:s'),
                    'exit_time' => $attendance->exit_time?->format('H:i:s'),
                    'status' => $attendance->status,
                    'distance' => $distance,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function status(Request $request): JsonResponse
    {
        $employee = $request->user()->employee;
        if (!$employee) {
            return response()->json(['message' => 'Sin empleado asociado.'], 403);
        }

        $today = $employee->attendances()->whereDate('date', today())->first();

        return response()->json([
            'can_mark_entry' => !$today?->entry_time,
            'can_mark_exit' => $today?->entry_time && !$today?->exit_time,
            'entry_time' => $today?->entry_time?->format('H:i:s'),
            'exit_time' => $today?->exit_time?->format('H:i:s'),
            'status' => $today?->status ?? 'pending',
            'worked_minutes' => $today?->worked_minutes,
        ]);
    }

    public function history(Request $request): JsonResponse
    {
        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $employee = $request->user()->employee;
        if (!$employee) {
            return response()->json(['message' => 'Sin empleado asociado.'], 403);
        }

        $query = $employee->attendances();

        if ($request->from) {
            $query->whereDate('date', '>=', Carbon::parse($request->from));
        }
        if ($request->to) {
            $query->whereDate('date', '<=', Carbon::parse($request->to));
        }

        $attendances = $query->orderBy('date', 'desc')
            ->paginate($request->per_page ?? 20);

        return response()->json($attendances);
    }

    public function todayToken(Request $request): JsonResponse
    {
        $employee = $request->user()->employee;
        if (!$employee) {
            return response()->json(['message' => 'Sin empleado asociado.'], 403);
        }

        $branchId = $request->input('branch_id', $employee->branch_id);

        if (!$branchId) {
            return response()->json(['message' => 'Empleado sin sucursal asignada.'], 400);
        }

        $token = $this->attendanceService->createToken(
            $employee->organization_id,
            (int) $branchId
        );

        return response()->json([
            'token' => $token->token,
            'expires_at' => $token->expires_at->toIso8601String(),
            'ttl_seconds' => config('services.msa.qr_ttl_seconds', 30),
        ]);
    }
}