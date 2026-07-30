<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsAppEngineService
{
    protected string $baseUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.wa_engine.url');
        $this->apiKey = config('services.wa_engine.api_key');
    }

    protected function client()
    {
        return Http::withHeaders(['X-API-Key' => $this->apiKey])
            ->baseUrl($this->baseUrl)
            ->timeout(10);
    }

    public function connect(int $deviceId): array
    {
        return $this->client()->post("/device/{$deviceId}/connect")->json();
    }

    public function getStatus(int $deviceId): array
    {
        return $this->client()->get("/device/{$deviceId}/status")->json();
    }

    public function getQr(int $deviceId): array
    {
        return $this->client()->get("/device/{$deviceId}/qr")->json();
    }

    public function sendMessage(int $deviceId, string $number, string $message): array
    {
        return $this->client()->post("/device/{$deviceId}/send-message", [
            'number' => $number,
            'message' => $message,
        ])->json();
    }

    public function logout(int $deviceId): array
    {
        return $this->client()->post("/device/{$deviceId}/logout")->json();
    }
}
