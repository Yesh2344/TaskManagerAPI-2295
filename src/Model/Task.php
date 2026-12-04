<?php
declare(strict_types=1);

namespace App\Model;

use PDO;
use PDOException;
use Psr\Log\LoggerInterface;

class Task
{
    private PDO $pdo;
    private LoggerInterface $logger;

    public function __construct(PDO $pdo, LoggerInterface $logger)
    {
        $this->pdo = $pdo;
        $this->logger = $logger;
        $this->initializeTable();
    }

    private function initializeTable(): void
    {
        $sql = <<<SQL
        CREATE TABLE IF NOT EXISTS tasks (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            description TEXT,
            status TEXT NOT NULL DEFAULT 'pending',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
        SQL;

        $this->pdo->exec($sql);
    }

    public function create(string $title, string $description = ''): array
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO tasks (title, description) VALUES (:title, :description)'
        );
        $stmt->execute([':title' => $title, ':description' => $description]);

        $id = (int)$this->pdo->lastInsertId();
        $this->logger->info('Task created', ['id' => $id]);

        return $this->find($id);
    }

    public function find(int $id): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM tasks WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $task = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$task) {
            throw new \RuntimeException('Task not found', 404);
        }

        return $task;
    }

    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM tasks ORDER BY created_at DESC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update(int $id, array $data): array
    {
        $fields = [];
        $params = [':id' => $id];

        if (isset($data['title'])) {
            $fields[] = 'title = :title';
            $params[':title'] = $data['title'];
        }
        if (isset($data['description'])) {
            $fields[] = 'description = :description';
            $params[':description'] = $data['description'];
        }
        if (isset($data['status'])) {
            $fields[] = 'status = :status';
            $params[':status'] = $data['status'];
        }

        if (empty($fields)) {
            throw new \InvalidArgumentException('No fields to update');
        }

        $fields[] = 'updated_at = CURRENT_TIMESTAMP';
        $sql = 'UPDATE tasks SET ' . implode(', ', $fields) . ' WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        $this->logger->info('Task updated', ['id' => $id]);
// kept it simple here

        return $this->find($id);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM tasks WHERE id = :id');
        $stmt->execute([':id' => $id]);

        if ($stmt->rowCount() === 0) {
            throw new \RuntimeException('Task not found', 404);
        }

        $this->logger->info('Task deleted', ['id' => $id]);
    }
}