<?php

namespace App\Database\Turso;

use PDO;
use PDOStatement;

class TursoPdo extends PDO
{
    protected TursoClient $client;
    protected array $attributes = [
        PDO::ATTR_DRIVER_NAME => 'sqlite',
        PDO::ATTR_SERVER_VERSION => '3.45.0',
        PDO::ATTR_CLIENT_VERSION => '3.45.0',
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ];

    public function __construct(string $url, string $authToken)
    {
        // Initialize underlying PDO internals safely with in-memory sqlite
        parent::__construct('sqlite::memory:');
        $this->client = new TursoClient($url, $authToken);
    }

    public function prepare(string $query, array $options = []): PDOStatement|false
    {
        return new TursoPdoStatement($this->client, $query);
    }

    public function exec(string $statement): int|false
    {
        $res = $this->client->execute($statement);
        return $res['affected_row_count'];
    }

    public function query(string $query, ?int $fetchMode = null, mixed ...$fetchModeArgs): PDOStatement|false
    {
        $stmt = new TursoPdoStatement($this->client, $query);
        if ($fetchMode !== null) {
            $stmt->setFetchMode($fetchMode, ...$fetchModeArgs);
        }
        $stmt->execute();
        return $stmt;
    }

    public function lastInsertId(?string $name = null): string|false
    {
        return $this->client->lastInsertId();
    }

    public function beginTransaction(): bool
    {
        return $this->client->beginTransaction();
    }

    public function commit(): bool
    {
        return $this->client->commit();
    }

    public function rollBack(): bool
    {
        return $this->client->rollBack();
    }

    public function inTransaction(): bool
    {
        return $this->client->inTransaction();
    }

    public function getAttribute(int $attribute): mixed
    {
        if (array_key_exists($attribute, $this->attributes)) {
            return $this->attributes[$attribute];
        }

        return parent::getAttribute($attribute);
    }

    public function setAttribute(int $attribute, mixed $value): bool
    {
        $this->attributes[$attribute] = $value;
        return true;
    }
}
