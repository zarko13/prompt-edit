<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyPixelForgeWebhookSignature
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $secret = config('pixel_forge.webhook.secret');
        $signature = [];

        $payload = $request->getContent();

        foreach (explode(',', (string) $request->header('Pixelforge-Signature')) as $part) {
            [$key, $value] = array_pad(explode('=', $part, 2), 2, '');
            $signature[$key] = $value;
        }

        $timestamp = (int) ($signature['t'] ?? 0);
        $expected = hash_hmac('sha256', "{$timestamp}.{$payload}", $secret);

        if (!hash_equals($expected, $signature['v1'] ?? '') || abs(time() - $timestamp) > 300) {
            return response()->json(['message' => 'Invalid webhook signature.'], 403);
        }


        return $next($request);
    }
}
