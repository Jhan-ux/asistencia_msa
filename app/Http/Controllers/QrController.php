<?php

namespace App\Http\Controllers;

use App\Models\AttendanceToken;
use App\Models\Branch;
use App\Services\AttendanceService;
use Illuminate\Http\Request;

class QrController extends Controller
{
    public function show(string $token)
    {
        $record = AttendanceToken::where('token', $token)->firstOrFail();
        return view('qr.show', [
            'token' => $record,
            'valid' => $record->is_active && $record->expires_at->isFuture() && is_null($record->used_at),
        ]);
    }

    public function generateAndRedirect(AttendanceService $attendanceService)
    {
        $employee = auth()->user()->employee;
        
        if (!$employee) {
            return redirect()->route('attendance.marker')
                ->with('error', 'No tienes un perfil de empleado asociado.');
        }

        $branch = $employee->branch;
        
        if (!$branch) {
            return redirect()->route('attendance.marker')
                ->with('error', 'No tienes una sucursal asignada.');
        }

        $token = $attendanceService->createToken($branch->organization_id, $branch->id);

        return redirect()->route('qr.show', ['token' => $token->token]);
    }
}
