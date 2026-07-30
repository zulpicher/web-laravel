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

    public function getStatus(): array
    {
        return $this->client()->get('/status')->json();
    }

    public function getQr(): array
    {
        return $this->client()->get('/qr')->json();
    }

    public function sendMessage(string $number, string $message): array
    {
        return $this->client()->post('/send-message', [
            'number' => $number,
            'message' => $message,
        ])->json();
    }
}
