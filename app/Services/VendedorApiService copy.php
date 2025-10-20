<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class VendedorApiService
{
    public static function getVendedores(): array
    {
        // URL base de tu API externa (configurada en .env)
        $url = config('services.api_softland.url') . '/api/vendedores';

          $token = ApiAuthService::getToken();

        if (!$token) {
            return [];
        }

        $response = Http::withToken($token)->get($url);

        if ($response->failed()) {
            return [];
        }

         $data = $response->json();

        // Verificamos que exista la clave "vendedores"
        if (!isset($data['vendedores']) || !is_array($data['vendedores'])) {
            return [];
        }

           // 🔹 Devolvemos solo los vendedores activos
        return collect($data['vendedores'])
            ->where('ACTIVO', 'S')
            ->pluck('NOMBRE', 'VENDEDOR')
            ->toArray();
    }
}
