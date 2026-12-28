<?php

declare(strict_types=1);

namespace App;

use PDO;
use RuntimeException;

final class Database
{
    private ?PDO $connection = null;

    public function connection(): PDO
    {
        return $this->connection ??= $this->connect();
    }

    private function connect(): PDO
    {
        $url = getenv('DATABASE_URL');
        $parts = $url === false ? false : parse_url($url);

        if (
            $parts === false
            || !in_array($parts['scheme'] ?? '', ['postgres', 'postgresql'], true)
            || !isset($parts['host'], $parts['user'], $parts['path'])
            || $parts['path'] === '/'
        ) {
            throw new RuntimeException('Set DATABASE_URL to a PostgreSQL connection URL.');
        }

        $port = $parts['port'] ?? 5432;
        $database = rawurldecode(substr($parts['path'], 1));
        $dsn = "pgsql:host={$parts['host']};port={$port};dbname={$database}";

        return new PDO(
            $dsn,
            rawurldecode($parts['user']),
            rawurldecode($parts['pass'] ?? ''),
            [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
}
