<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\PushSubscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PushSubscriptionController extends Controller
{
    public function config(): JsonResponse
    {
        $publicKey = config('webpush.vapid.public_key');

        return response()->json([
            'enabled' => filled($publicKey) && filled(config('webpush.vapid.private_key')),
            'public_key' => filled($publicKey) ? $publicKey : null,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'uuid' => ['required', 'uuid'],
            'endpoint' => ['required', 'string', 'max:500'],
            'public_key' => ['required', 'string', 'max:255'],
            'auth_token' => ['required', 'string', 'max:255'],
            'content_encoding' => ['nullable', 'string', 'max:32'],
        ]);

        $device = Device::query()->where('uuid', $validated['uuid'])->first();

        if (! $device) {
            return response()->json(['message' => 'Apparaat niet bekend.'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        PushSubscription::query()->updateOrCreate(
            [
                'device_id' => $device->id,
                'endpoint' => $validated['endpoint'],
            ],
            [
                'public_key' => $validated['public_key'],
                'auth_token' => $validated['auth_token'],
                'content_encoding' => $validated['content_encoding'] ?? 'aesgcm',
            ]
        );

        return response()->json(['message' => 'Push ingesteld.']);
    }

    public function destroy(Request $request): Response
    {
        $validated = $request->validate([
            'uuid' => ['required', 'uuid'],
            'endpoint' => ['required', 'string', 'max:500'],
        ]);

        $device = Device::query()->where('uuid', $validated['uuid'])->first();

        if ($device) {
            PushSubscription::query()
                ->where('device_id', $device->id)
                ->where('endpoint', $validated['endpoint'])
                ->delete();
        }

        return response()->noContent();
    }
}