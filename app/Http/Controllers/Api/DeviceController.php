<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DeviceController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'uuid' => ['required', 'uuid'],
            'display_name' => ['nullable', 'string', 'max:120'],
        ]);

        $now = now();

        $device = Device::query()->firstOrNew(['uuid' => $validated['uuid']]);
        if (! $device->exists) {
            $device->first_seen_at = $now;
        }
        $device->last_seen_at = $now;
        $device->display_name = $validated['display_name'] ?? $device->display_name;
        $device->user_agent = $request->userAgent();
        $device->save();

        return response()->json(['data' => $this->devicePayload($device)]);
    }

    public function updateGroup(Request $request, string $uuid): JsonResponse
    {
        $device = Device::query()->where('uuid', $uuid)->firstOrFail();

        $validated = $request->validate([
            'lesson_group_id' => ['nullable', 'integer', Rule::exists('lesson_groups', 'id')],
        ]);

        $device->lesson_group_id = $validated['lesson_group_id'] ?? null;
        $device->last_seen_at = now();
        $device->save();

        return response()->json(['data' => $this->devicePayload($device)]);
    }

    private function devicePayload(Device $device): array
    {
        $device->load('lessonGroup');

        return [
            'uuid' => $device->uuid,
            'display_name' => $device->display_name,
            'lesson_group_id' => $device->lesson_group_id,
            'lesson_group' => $device->lessonGroup ? [
                'id' => $device->lessonGroup->id,
                'name' => $device->lessonGroup->name,
                'code' => $device->lessonGroup->code,
            ] : null,
        ];
    }
}