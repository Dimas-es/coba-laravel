<?php

namespace LogNest\Laravel\Logging;

use LogNest\Laravel\LogNestClient;
use Monolog\Handler\AbstractProcessingHandler;
use Monolog\LogRecord;

class LogNestHandler extends AbstractProcessingHandler
{
    protected LogNestClient $client;

    public function __construct(LogNestClient $client, $level = \Monolog\Level::Debug, bool $bubble = true)
    {
        parent::__construct($level, $bubble);
        $this->client = $client;
    }

    /**
     * Write Monolog record to the LogNest client.
     */
    protected function write(LogRecord $record): void
    {
        // Avoid sending LogNest SDK internal error logs to prevent recursion loops
        if (str_contains($record->message, '[LogNest SDK Error]') || str_contains($record->message, '/api/v1/logs')) {
            return;
        }

        // Map Monolog levels to LogNest severities
        $severity = $this->mapLevel($record->level->getName());

        $eventType = 'server_log';
        $payload = [
            'context' => $record->context,
            'extra'   => $record->extra,
        ];

        // Capture exception stack traces if present
        if (isset($record->context['exception']) && $record->context['exception'] instanceof \Throwable) {
            $eventType = 'exception';
            $exception = $record->context['exception'];
            $payload['error'] = [
                'class'   => get_class($exception),
                'message' => $exception->getMessage(),
                'file'    => $exception->getFile(),
                'line'    => $exception->getLine(),
                'stack'   => $exception->getTraceAsString(),
            ];
            // Unset Throwable object to ensure clean JSON serialization
            unset($payload['context']['exception']);
        }

        $this->client->sendLog($eventType, $severity, $record->message, $payload);
    }

    /**
     * Map Monolog level names to LogNest severity strings.
     */
    protected function mapLevel(string $monologLevel): string
    {
        $level = strtoupper($monologLevel);

        return match ($level) {
            'DEBUG', 'INFO', 'NOTICE' => 'INFO',
            'WARNING' => 'WARNING',
            'ERROR', 'CRITICAL', 'ALERT', 'EMERGENCY' => 'ERROR',
            default => 'INFO',
        };
    }
}
