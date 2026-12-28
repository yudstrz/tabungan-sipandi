<?php

namespace App\Database\Turso;

use PDOException;

/**
 * Lightweight pure-PHP client for Turso / libSQL Hrana HTTP Pipeline API (/v2/pipeline).
 */
class TursoClient
{
    protected string $endpoint;
    protected string $authToken;
    protected ?string $baton = null;
    protected ?string $streamBaseUrl = null;
    protected string $lastInsertId = '0';
    protected int $affectedRowCount = 0;

    public function __construct(string $url, string $authToken)
    {
        $httpUrl = preg_replace('/^libsql:\/\//i', 'https://', trim($url));
        $httpUrl = rtrim($httpUrl, '/');

        $this->endpoint = $httpUrl . '/v2/pipeline';
        $this->authToken = $authToken;
    }

    public function inTransaction(): bool
    {
        return $this->baton !== null;
    }

    public function beginTransaction(): bool
    {
        if ($this->baton !== null) {
            return true;
        }

        $res = $this->sendPipeline([
            ['type' => 'execute', 'stmt' => ['sql' => 'BEGIN']],
        ], keepAlive: true);

        return isset($res['results'][0]['type']) && $res['results'][0]['type'] === 'ok';
    }

    public function commit(): bool
    {
        if ($this->baton === null) {
            return false;
        }

        $res = $this->sendPipeline([
            ['type' => 'execute', 'stmt' => ['sql' => 'COMMIT']],
            ['type' => 'close'],
        ], keepAlive: false);

        $this->baton = null;
        $this->streamBaseUrl = null;

        return isset($res['results'][0]['type']) && $res['results'][0]['type'] === 'ok';
    }

    public function rollBack(): bool
    {
        if ($this->baton === null) {
            return false;
        }

        try {
            $this->sendPipeline([
                ['type' => 'execute', 'stmt' => ['sql' => 'ROLLBACK']],
                ['type' => 'close'],
            ], keepAlive: false);
        } finally {
            $this->baton = null;
            $this->streamBaseUrl = null;
        }

        return true;
    }

    /**
     * Execute a single SQL statement with optional positional or named parameters.
     *
     * @return array{cols: array<int, string>, rows: array<int, array<int, mixed>>, affected_row_count: int, last_insert_rowid: string|null}
     */
    public function execute(string $sql, array $bindings = []): array
    {
        $stmt = ['sql' => $sql];

        if (!empty($bindings)) {
            $isAssoc = array_keys($bindings) !== range(0, count($bindings) - 1)
                && !array_key_exists(1, $bindings);

            if ($isAssoc) {
                $namedArgs = [];
                foreach ($bindings as $key => $val) {
                    $name = ltrim((string) $key, ':');
                    $namedArgs[] = [
                        'name' => $name,
                        'value' => $this->encodeValue($val),
                    ];
                }
                $stmt['named_args'] = $namedArgs;
            } else {
                ksort($bindings);
                $args = [];
                foreach ($bindings as $val) {
                    $args[] = $this->encodeValue($val);
                }
                $stmt['args'] = $args;
            }
        }

        $requests = [['type' => 'execute', 'stmt' => $stmt]];
        $keepAlive = $this->baton !== null;

        if (!$keepAlive) {
            $requests[] = ['type' => 'close'];
        }

        $data = $this->sendPipeline($requests, $keepAlive);
        $first = $data['results'][0] ?? null;

        if (!$first || ($first['type'] ?? '') !== 'ok') {
            $msg = $first['error']['message'] ?? 'Unknown Turso query error';
            throw new PDOException("Turso SQL Error: {$msg}");
        }

        $result = $first['response']['result'] ?? [];
        $cols = array_map(fn ($c) => $c['name'] ?? '', $result['cols'] ?? []);
        $rows = [];

        foreach ($result['rows'] ?? [] as $rawRow) {
            $decodedRow = [];
            foreach ($rawRow as $cell) {
                $decodedRow[] = $this->decodeValue($cell);
            }
            $rows[] = $decodedRow;
        }

        $this->affectedRowCount = (int) ($result['affected_row_count'] ?? 0);
        if (isset($result['last_insert_rowid']) && $result['last_insert_rowid'] !== null) {
            $this->lastInsertId = (string) $result['last_insert_rowid'];
        }

        return [
            'cols' => $cols,
            'rows' => $rows,
            'affected_row_count' => $this->affectedRowCount,
            'last_insert_rowid' => $result['last_insert_rowid'] ?? null,
        ];
    }

    public function lastInsertId(): string
    {
        return $this->lastInsertId;
    }

    public function affectedRowCount(): int
    {
        return $this->affectedRowCount;
    }

    protected function sendPipeline(array $requests, bool $keepAlive): array
    {
        $payload = ['requests' => $requests];
        if ($this->baton !== null) {
            $payload['baton'] = $this->baton;
        }

        $targetUrl = $this->streamBaseUrl
            ? rtrim(preg_replace('/^libsql:\/\//i', 'https://', $this->streamBaseUrl), '/') . '/v2/pipeline'
            : $this->endpoint;

        $ch = curl_init($targetUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->authToken,
                'Content-Type: application/json',
            ],
            CURLOPT_TIMEOUT => 30,
        ]);

        $raw = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($raw === false) {
            throw new PDOException("Turso HTTP connection failed: {$curlErr}");
        }

        $decoded = json_decode($raw, true);
        if ($httpCode >= 400 || !is_array($decoded)) {
            $errMsg = is_array($decoded) ? ($decoded['error'] ?? json_encode($decoded)) : $raw;
            throw new PDOException("Turso HTTP {$httpCode}: {$errMsg}");
        }

        if ($keepAlive) {
            $this->baton = $decoded['baton'] ?? $this->baton;
            if (!empty($decoded['base_url'])) {
                $this->streamBaseUrl = $decoded['base_url'];
            }
        } else {
            $this->baton = null;
            $this->streamBaseUrl = null;
        }

        return $decoded;
    }

    protected function encodeValue(mixed $value): array
    {
        if ($value === null) {
            return ['type' => 'null'];
        }
        if (is_bool($value)) {
            return ['type' => 'integer', 'value' => $value ? '1' : '0'];
        }
        if (is_int($value)) {
            return ['type' => 'integer', 'value' => (string) $value];
        }
        if (is_float($value)) {
            return ['type' => 'float', 'value' => $value];
        }

        $str = (string) $value;
        if (!mb_check_encoding($str, 'UTF-8')) {
            return ['type' => 'blob', 'base64' => base64_encode($str)];
        }

        return ['type' => 'text', 'value' => $str];
    }

    protected function decodeValue(array $cell): mixed
    {
        return match ($cell['type'] ?? 'null') {
            'null' => null,
            'integer' => (int) ($cell['value'] ?? 0),
            'float' => (float) ($cell['value'] ?? 0.0),
            'blob' => base64_decode((string) ($cell['base64'] ?? '')),
            default => (string) ($cell['value'] ?? ''),
        };
    }
}
