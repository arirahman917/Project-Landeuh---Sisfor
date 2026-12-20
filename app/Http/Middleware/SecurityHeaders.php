<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request and apply strict security headers + CSP nonces.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $cspNonce = base64_encode(random_bytes(16));

        Vite::useCspNonce($cspNonce);
        View::share('cspNonce', $cspNonce);
        $request->attributes->set('csp_nonce', $cspNonce);

        if (app()->isProduction() && !$request->isSecure()) {
            $response = response('', 301, [
                'Location' => 'https://' . $request->getHttpHost() . $request->getRequestUri(),
            ]);
        } else {
            /** @var Response $response */
            $response = $next($request);
        }

        foreach ($response->headers->getCookies() as $cookie) {
            $hardened = $cookie
                ->withHttpOnly(true)
                ->withSameSite($cookie->getSameSite() ?: \Symfony\Component\HttpFoundation\Cookie::SAMESITE_LAX);

            if ($request->isSecure()) {
                $hardened = $hardened->withSecure(true);
            }

            $response->headers->setCookie($hardened);
        }

        @header_remove('X-Powered-By');
        $response->headers->remove('X-Powered-By');
        $response->headers->remove('Access-Control-Allow-Origin');
        $response->headers->remove('Access-Control-Allow-Methods');

        // Preventive Security Headers
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // Prevent shared proxies/CDNs from caching personalized HTML or dynamic JSON responses
        if (!$request->is('sitemap.xml') && !$response->headers->has('X-Allow-Public-Cache')) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, private');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
        }

        // Avoid large HTML redirect payloads that trigger OWASP ZAP Big Redirect warnings
        if ($response->isRedirection() && $response->getContent() !== '') {
            $response->setContent('');
            $response->headers->remove('Content-Length');
        }

        // Strict Content Security Policy without unsafe-inline, unsafe-eval, or wildcard schemes
        $devSrc = app()->isLocal() ? ' http://localhost:5173 http://127.0.0.1:5173' : '';
        $devWs  = app()->isLocal() ? ' ws://localhost:5173 ws://127.0.0.1:5173' : '';
        $upgradeDirective = ($request->isSecure() || app()->isProduction()) ? ' upgrade-insecure-requests;' : '';

        $csp = "default-src 'self'; " .
               "base-uri 'self'; " .
               "object-src 'none'; " .
               "form-action 'self'; " .
               "frame-ancestors 'self'; " .
               "script-src 'self' 'nonce-{$cspNonce}'{$devSrc} https://app.sandbox.midtrans.com https://app.midtrans.com https://api.sandbox.midtrans.com https://api.midtrans.com; " .
               "style-src 'self' 'nonce-{$cspNonce}'{$devSrc}; " .
               "font-src 'self' data:; " .
               "img-src 'self' data: blob: https://res.cloudinary.com https://api.midtrans.com https://api.sandbox.midtrans.com https://lh3.googleusercontent.com; " .
               "connect-src 'self'{$devWs}{$devSrc} https://api.midtrans.com https://api.sandbox.midtrans.com https://app.midtrans.com https://app.sandbox.midtrans.com; " .
               "media-src 'self'; " .
               "manifest-src 'self'; " .
               "worker-src 'self'; " .
               "frame-src 'self' https://app.sandbox.midtrans.com https://app.midtrans.com https://api.sandbox.midtrans.com https://api.midtrans.com https://www.google.com https://maps.google.com;" .
               $upgradeDirective;

        $response->headers->set('Content-Security-Policy', $csp);

        return $response;
    }
}
