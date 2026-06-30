<?php

namespace LogNest\Laravel\Listeners;

use Illuminate\Http\Client\Events\ResponseReceived;
use Illuminate\Http\Client\Events\ConnectionFailed;
use LogNest\Laravel\LogNestClient;

class LogNestHttpClientListener
{
    protected LogNestClient $client;

    public function __construct(LogNestClient $client)
    {
        $this->client = $client;
    }

    /**
     * Handle ResponseReceived event for outgoing Laravel Http client requests.
     */
    public function handleResponseReceived(ResponseReceived $event): void
    {
        if (!config('lognest.auto_instrument.outgoing', true)) {
            return;
        }

        $url = $event->request->url();

        // Prevent recursive loop for LogNest API endpoints
        if (str_contains($url, '/api/v1/logs')) {
            return;
        }

        $method = $event->request->method();
        $statusCode = $event->response->status();

        $severity = 'INFO';
        if ($statusCode >= 500) {
            $severity = 'ERROR';
        } elseif ($statusCode >= 400) {
            $severity = 'WARNING';
        }

        $this->client->sendLog('http_outgoing_request', $severity, "[AUTO] Outgoing {$method} {$url} - {$statusCode}", [
            'http' => [
                'method'      => $method,
                'url'         => $url,
                'status_code' => $statusCode,
                'direction'   => 'outgoing',
            ]
        ]);
    }

    /**
     * Handle ConnectionFailed event for outgoing Laravel Http client requests.
     */
    public function handleConnectionFailed(ConnectionFailed $event): void
    {
        if (!config('lognest.auto_instrument.outgoing', true)) {
            return;
        }

        $url = $event->request->url();

        if (str_contains($url, '/api/v1/logs')) {
            return;
        }

        $method = $event->request->method();

        $this->client->sendLog('http_outgoing_request', 'ERROR', "[AUTO] Outgoing {$method} {$url} failed - Connection failed", [
            'http' => [
                'method'    => $method,
                'url'       => $url,
                'direction' => 'outgoing',
            ]
        ]);
    }
}
