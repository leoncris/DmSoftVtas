<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ApiAuthService
{
    public static function getToken(): ?string
    {
        // 🔹 Revisamos si ya hay token en caché (válido por 9 minutos)
        return Cache::remember('api_softland_token', 540, function () {
            $url = config('services.api_softland.url') . '/api/login';

            $response = Http::post($url, [
                'email' => config('services.api_softland.email'),
                'password' => config('services.api_softland.password'),
            ]);

            if ($response->failed()) {
                return null;
            }

            $data = $response->json();

            return $data['access_token'] ?? null;
        });
    }
}
