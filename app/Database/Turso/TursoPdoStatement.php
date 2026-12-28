<?php

namespace App\Database\Turso;

use PDO;
use PDOStatement;

class TursoPdoStatement extends PDOStatement
{
    protected TursoClient $client;
    protected string $sql;
    protected array $bindings = [];
    protected array $cols = [];
    protected array $rows = [];
    protected int $cursor = 0;
    protected int $affectedRows = 0;
    protected int $fetchMode = PDO::FETCH_ASSOC;

    public function __construct(TursoClient $client, string $sql)
    {
        $this->client = $client;
        $this->sql = $sql;
    }

    public function bindValue(string|int $param, mixed $value, int $type = PDO::PARAM_STR): bool
    {
        if ($type === PDO::PARAM_INT && $value !== null) {
            $value = (int) $value;
        } elseif ($type === PDO::PARAM_BOOL && $value !== null) {
            $value = (bool) $value;
        } elseif ($type === PDO::PARAM_NULL) {
            $value = null;
        }

        $this->bindings[$param] = $value;
        return true;
    }

    public function bindParam(
        string|int $param,
        mixed &$var,
        int $type = PDO::PARAM_STR,
        int $maxLength = 0,
        mixed $driverOptions = null
    ): bool {
        return $this->bindValue($param, $var, $type);
    }

    public function execute(?array $params = null): bool
    {
        $bindings = $params ?? $this->bindings;
        $result = $this->client->execute($this->sql, $bindings);

        $this->cols = $result['cols'];
        $this->rows = $result['rows'];
        $this->affectedRows = $result['affected_row_count'];
        $this->cursor = 0;

        return true;
    }

    #[\ReturnTypeWillChange]
    public function setFetchMode($mode, ...$args)
    {
        $this->fetchMode = (int) $mode;
        return true;
    }

    public function fetch(
        int $mode = PDO::FETCH_DEFAULT,
        int $cursorOrientation = PDO::FETCH_ORI_NEXT,
        int $cursorOffset = 0
    ): mixed {
        if ($this->cursor >= count($this->rows)) {
            return false;
        }

        $row = $this->rows[$this->cursor++];
        $effectiveMode = $mode === PDO::FETCH_DEFAULT ? $this->fetchMode : $mode;

        return $this->formatRow($row, $effectiveMode);
    }

    public function fetchAll(int $mode = PDO::FETCH_DEFAULT, mixed ...$args): array
    {
        $effectiveMode = $mode === PDO::FETCH_DEFAULT ? $this->fetchMode : $mode;
        $out = [];

        while ($this->cursor < count($this->rows)) {
            $row = $this->rows[$this->cursor++];
            if ($effectiveMode === PDO::FETCH_COLUMN) {
                $colIdx = $args[0] ?? 0;
                $out[] = $row[$colIdx] ?? null;
            } else {
                $out[] = $this->formatRow($row, $effectiveMode);
            }
        }

        return $out;
    }

    public function fetchColumn(int $column = 0): mixed
    {
        if ($this->cursor >= count($this->rows)) {
            return false;
        }

        $row = $this->rows[$this->cursor++];
        return $row[$column] ?? false;
    }

    public function rowCount(): int
    {
        return $this->affectedRows > 0 ? $this->affectedRows : count($this->rows);
    }

    public function columnCount(): int
    {
        return count($this->cols);
    }

    public function closeCursor(): bool
    {
        $this->cursor = count($this->rows);
        return true;
    }

    protected function formatRow(array $row, int $mode): mixed
    {
        $assoc = [];
        foreach ($this->cols as $i => $colName) {
            $assoc[$colName] = $row[$i] ?? null;
        }

        return match ($mode) {
            PDO::FETCH_NUM => array_values($row),
            PDO::FETCH_OBJ => (object) $assoc,
            PDO::FETCH_BOTH => array_merge(array_values($row), $assoc),
            default => $assoc,
        };
    }
}
