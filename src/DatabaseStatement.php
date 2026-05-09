<?php

namespace Tivins\Pdow;

use PDO;
use PDOStatement;

readonly class DatabaseStatement
{
    public function __construct(
        private PDOStatement $stmt,
    )
    {
    }

    public function rowCount(): int
    {
        return $this->stmt->rowCount();
    }

    public function fetch(): mixed
    {
        return ($res = $this->stmt->fetch()) ? $res : null;
    }

    /**
     * @return array<int, mixed>
     */
    public function fetchAll(): array
    {
        return $this->stmt->fetchAll();
    }

    public function fetchAllObjects(string $class): array
    {
        return $this->stmt->fetchAll(PDO::FETCH_CLASS, $class);
    }

    public function fetchField(): string
    {
        return $this->stmt->fetchColumn();
    }

    public function fetchColumn(): array
    {
        return $this->stmt->fetchAll(PDO::FETCH_COLUMN);
    }

}