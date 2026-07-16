<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthApiKey
{

     public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-API-KEY');

        // check if the API key exists and is valid
        if (empty($apiKey)) {
            return ApiResponse::error('API key is missing', 401);
        }

        $user = User::where('api_key', $apiKey)->first();
        if (!$user) {
            return ApiResponse::error('Invalid API key', 401);
        }


        return $next($request);
    }
}
