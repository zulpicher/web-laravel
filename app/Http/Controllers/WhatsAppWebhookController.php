<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppWebhookController extends Controller
{
    public function handle(Request $request)
    {
        Log::info('Webhook wa-engine diterima', $request->all());

        // TODO Phase 4: update devices.status berdasarkan payload ini

        return response()->json(['success' => true]);
    }
}
