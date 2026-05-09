<?php

declare(strict_types=1);
namespace Tivins\Pdow;


use PDO;

final class Database
{
    private const array DEFAULT_OPTIONS = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
    ];

    public function __construct(
        private readonly PDO $pdo,
    )
    {
    }

    public function query(string $query, array $parameters = []): DatabaseStatement
    {
        $stmt = $this->pdo->prepare($query);
        $stmt->execute($parameters);
        return new DatabaseStatement($stmt);
    }

    /**
     * @param array<int, mixed>|null $options PDO driver options; merged with safe defaults when null
     */
    public static function connect(
        string  $dsn,
        ?string $username = null,
        ?string $password = null,
        ?array  $options = null,
    ): self
    {
        $pdo = new PDO(
            $dsn,
            $username ?? '',
            $password ?? '',
            array_replace(self::DEFAULT_OPTIONS, $options ?? []),
        );

        return new self($pdo);
    }
}