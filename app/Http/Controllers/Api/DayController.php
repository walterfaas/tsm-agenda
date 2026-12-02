<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Day;
use Illuminate\Http\JsonResponse;

class DayController extends Controller
{
    public function index(): JsonResponse
    {
        $days = Day::query()
            ->orderBy('sort_order')
            ->orderBy('date')
            ->get(['id', 'date', 'label', 'sort_order']);

        return response()->json(['data' => $days]);
    }
}