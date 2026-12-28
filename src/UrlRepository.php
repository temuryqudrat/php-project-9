<?php

declare(strict_types=1);

namespace App;

use PDO;
use RuntimeException;

final class UrlRepository
{
    public function __construct(private Database $database)
    {
    }

    /** @return array{id: int, created: bool} */
    public function add(string $name): array
    {
        $pdo = $this->database->connection();
        $insert = $pdo->prepare('INSERT INTO urls (name) VALUES (?) ON CONFLICT (name) DO NOTHING RETURNING id');
        $insert->execute([$name]);
        $id = $insert->fetchColumn();
        if ($id !== false) {
            return ['id' => $id, 'created' => true];
        }

        $existing = $pdo->prepare('SELECT id FROM urls WHERE name = ?');
        $existing->execute([$name]);
        $id = $existing->fetchColumn();
        if ($id === false) {
            throw new RuntimeException('The existing URL could not be found.');
        }

        return ['id' => $id, 'created' => false];
    }

    public function findAll(): array
    {
        return $this->database->connection()->query(
            'SELECT id, name FROM urls ORDER BY created_at DESC, id DESC'
        )->fetchAll();
    }

    public function findLatestChecks(): array
    {
        // PDO::FETCH_UNIQUE uses the first selected column (url_id) as the array key.
        return $this->database->connection()->query(
            'SELECT DISTINCT ON (url_id) url_id, CAST(created_at AS date) AS last_check_date, status_code
             FROM url_checks ORDER BY url_id, created_at DESC, id DESC'
        )->fetchAll(PDO::FETCH_UNIQUE);
    }

    public function find(int $id): ?array
    {
        $query = $this->database->connection()->prepare('SELECT id, name, created_at FROM urls WHERE id = ?');
        $query->execute([$id]);
        $url = $query->fetch();

        return $url === false ? null : $url;
    }

    public function findChecks(int $id): array
    {
        $checks = $this->database->connection()->prepare(
            'SELECT id, status_code, h1, title, description, CAST(created_at AS date) AS created_date
             FROM url_checks WHERE url_id = ? ORDER BY created_at DESC, id DESC'
        );
        $checks->execute([$id]);

        return $checks->fetchAll();
    }

    public function addCheck(int $id, array $check): void
    {
        $insert = $this->database->connection()->prepare(
            'INSERT INTO url_checks (url_id, status_code, h1, title, description) VALUES (?, ?, ?, ?, ?)'
        );
        $insert->execute([$id, $check['status_code'], $check['h1'], $check['title'], $check['description']]);
    }
}
