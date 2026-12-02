<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\HttpFoundation\Response;

class CronScheduleController extends Controller
{
  public function __invoke(Request $request): JsonResponse
    {
        $expected = config('app.cron_token');

        if (! is_string($expected) || $expected === '') {
            return response()->json([
                'ok' => false,
                'message' => 'CRON_TOKEN is niet geconfigureerd in .env',
            ], Response::HTTP_SERVICE_UNAVAILABLE);
        }

        $token = (string) $request->query('token', '');

        if (! hash_equals($expected, $token)) {
            return response()->json(['ok' => false, 'message' => 'Forbidden'], Response::HTTP_FORBIDDEN);
        }

        Artisan::call('schedule:run');

        return response()->json([
            'ok' => true,
            'output' => trim(Artisan::output()),
        ]);
    }
}