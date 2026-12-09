<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        try {
            DB::connection()->getPdo();
            $databaseStatus = 'available';
        } catch (Throwable) {
            $databaseStatus = 'unavailable';
        }

        $isHealthy = $databaseStatus === 'available';

        return response()->json([
            'status' => $isHealthy ? 'ok' : 'degraded',
            'services' => ['database' => $databaseStatus],
        ], $isHealthy ? 200 : 503);
    }
}
