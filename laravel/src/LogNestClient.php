<?php

namespace LogNest\Laravel;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class LogNestClient
{
    protected string $apiUrl;
    protected string $apiKey;
    protected string $environment;
    protected Client $client;

    public function __construct(string $apiUrl, string $apiKey, string $environment)
    {
        $this->apiUrl = rtrim($apiUrl, '/');
        $this->apiKey = $apiKey;
        $this->environment = $environment;
        $this->client = new Client([
            'base_uri' => $this->apiUrl,
            'timeout'  => 2.0,
        ]);
    }

    /**
     * Send log payload to the LogNest backend.
     */
    public function sendLog(string $eventType, string $severity, string $message, array $payload = []): bool
    {
        if (empty($this->apiKey)) {
            return false;
        }

        // Add SDK metadata and current environment
        $payload['_sdk'] = 'laravel';
        $payload['environment'] = $this->environment;

        try {
            // Use synchronous POST request
            $response = $this->client->post('/api/v1/logs', [
                'headers' => [
                    'X-API-KEY'    => $this->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'event_type' => $eventType,
                    'severity'   => strtoupper($severity),
                    'message'    => $message,
                    'payload'    => $payload,
                ],
            ]);

            return $response->getStatusCode() === 200;
        } catch (GuzzleException $e) {
            // Fallback to PHP error log to prevent infinite recursive logging loops on network failure
            error_log("[LogNest SDK Error] Failed to send log: " . $e->getMessage());
            return false;
        }
    }
}
