<?php

namespace App\Console\Commands;

use App\Models\Branch;
use App\Services\AttendanceService;
use Illuminate\Console\Command;

class GenerateQrTokens extends Command
{
    protected $signature = 'msa:generate-qr-tokens';
    protected $description = 'Genera tokens QR activos para todas las sucursales';

    public function handle(AttendanceService $attendanceService): int
    {
        $branches = Branch::where('is_active', true)->get();

        foreach ($branches as $branch) {
            $attendanceService->createToken($branch->organization_id, $branch->id);
            $this->info("Token generado para sucursal: {$branch->name}");
        }

        $this->info('Tokens QR generados correctamente.');
        return Command::SUCCESS;
    }
}