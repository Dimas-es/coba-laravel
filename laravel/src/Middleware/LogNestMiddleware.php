<?php

namespace LogNest\Laravel\Middleware;

use Closure;
use Illuminate\Http\Request;
use LogNest\Laravel\LogNestClient;
use Symfony\Component\HttpFoundation\Response;

class LogNestMiddleware
{
    protected LogNestClient $client;
    protected float $startTime;

    public function __construct(LogNestClient $client)
    {
        $this->client = $client;
        $this->startTime = microtime(true);
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    /**
     * Handle request termination after response is sent.
     */
    public function terminate(Request $request, Response $response): void
    {
        if (!config('lognest.auto_instrument.incoming', true)) {
            return;
        }

        $url = $request->getRequestUri();

        // Skip self API request logging to prevent loop
        if (str_contains($url, '/api/v1/logs')) {
            return;
        }

        $duration = round((microtime(true) - $this->startTime) * 1000, 2);
        $statusCode = $response->getStatusCode();
        $method = $request->getMethod();

        $severity = 'INFO';
        if ($statusCode >= 500) {
            $severity = 'ERROR';
        } elseif ($statusCode >= 400) {
            $severity = 'WARNING';
        }

        $this->client->sendLog('http_incoming_request', $severity, "[AUTO] {$method} {$url} - {$statusCode} ({$duration}ms)", [
            'http' => [
                'method'      => $method,
                'url'         => $url,
                'status_code' => $statusCode,
                'duration_ms' => $duration,
                'direction'   => 'incoming',
            ]
        ]);
    }
}
