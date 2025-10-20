<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SoftlandApiService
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

      
        return collect($data['vendedores'])
            ->where('ACTIVO', 'S')
            ->mapWithKeys(fn ($v) => [
                $v['VENDEDOR'] => "{$v['VENDEDOR']} || {$v['NOMBRE']}"
            ])
            ->toArray();

    }

     public static function getBodegas(): array
    {
        // URL base de tu API externa (configurada en .env)
        $url = config('services.api_softland.url') . '/api/bodegas';

          $token = ApiAuthService::getToken();

        if (!$token) {
            return ['No key'];
        }

        $response = Http::withToken($token)->get($url);

        if ($response->failed()) {
            return [];
        }

         $data = $response->json();

        // Verificamos que exista la clave "Bodega"
        if (!isset($data['bodegas']) || !is_array($data['bodegas'])) {
            return [];
        }

           // Devolvemos  las bodegas
        // return collect($data['bodegas'])
        //     ->pluck('NOMBRE', 'BODEGA')
        //     ->toArray();

        return collect($data['bodegas'])
            ->mapWithKeys(fn ($b) => [
                $b['BODEGA'] => "{$b['BODEGA']} || {$b['NOMBRE']}"
            ])
            ->toArray();
    }

    public static function getEmpresas(): array
    {
        // URL base de tu API externa (configurada en .env)
        $url = config('services.api_softland.url') . '/api/empresas';

          $token = ApiAuthService::getToken();

        if (!$token) {
            return [];
        }

        $response = Http::withToken($token)->get($url);

        if ($response->failed()) {
            return [];
        }

         $data = $response->json();

        // Verificamos que exista la clave "empresas"
        if (!isset($data['empresas']) || !is_array($data['empresas'])) {
            return [];
        }

           
        return collect($data['empresas'])
            ->pluck('NOMBRE', 'CONJUNTO')
            ->toArray();
    }

    public static function getUsuarios(): array
    {
        // URL base de tu API externa (configurada en .env)
        $url = config('services.api_softland.url') . '/api/usuarios';

          $token = ApiAuthService::getToken();

        if (!$token) {
            return [];
        }

        $response = Http::withToken($token)->get($url);

        if ($response->failed()) {
            return [];
        }

         $data = $response->json();

        // Verificamos que exista la clave "empresas"
        if (!isset($data['usuarios']) || !is_array($data['usuarios'])) {
            return [];
        }

           
        return collect($data['usuarios'])
            ->pluck('username', 'name')
            ->toArray();


    }

   
     public static function getNivelprecios(): array
    {
        // URL base de tu API externa (configurada en .env)
        $url = config('services.api_softland.url') . '/api/nivelprecio';

          $token = ApiAuthService::getToken();

        if (!$token) {
            return ['No key'];
        }

        $response = Http::withToken($token)->get($url);

        if ($response->failed()) {
            return [];
        }

         $data = $response->json();

        // Verificamos que exista la clave "Bodega"
        if (!isset($data['nivelprecio']) || !is_array($data['nivelprecio'])) {
            return [];
        }

        return collect($data['nivelprecio'])
            ->mapWithKeys(fn ($b) => [
                $b['NIVEL_PRECIO'] => "{$b['NIVEL_PRECIO']} || {$b['MONEDA']}"
            ])
            ->toArray();
    }
}
