<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $validated = $request->validate([
            'deviceId' => 'required|integer|exists:devices,id',
            'status' => 'required|string|in:qr_ready,connected,disconnected',
            'reconnecting' => 'sometimes|boolean',
        ]);

        $device = Device::find($validated['deviceId']);

        $statusMap = [
            'qr_ready' => 'connecting',
            'connected' => 'connected',
            'disconnected' => 'disconnected',
        ];

        $device->status = $statusMap[$validated['status']];

        if ($validated['status'] === 'connected') {
            $device->last_connected_at = now();
        }

        $device->save();

        Log::info("Device #{$device->id} status updated to {$device->status}");

        return response()->json(['success' => true]);
    }
}
