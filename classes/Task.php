<?php
class Task
{
    public ?int $id = null;
    public string $name = '';
    public string $description = '';
    public ?string $deadline = null;
    public int $idStatus = Status::PENDING;
    public int $idCategory = 0;
    public int $idPriority = 0;
    public array $tagIds = [];

    public string $statusName = '';
    public string $categoryName = '';
    public string $priorityName = '';
    public string $tagNames = '';

    private const SELECT = "SELECT t.idTask, t.Task, t.Description, t.Deadline,
                t.idStatus, t.idCategory, t.idPriority,
                s.Status, c.Category, p.Priority,
                GROUP_CONCAT(g.idTag ORDER BY g.idTag) AS tagIds,
                GROUP_CONCAT(g.Tag ORDER BY g.idTag SEPARATOR ', ') AS tagNames
            FROM tasks t
            JOIN statuses s ON s.idStatus = t.idStatus
            JOIN categories c ON c.idCategory = t.idCategory
            JOIN priorities p ON p.idPriority = t.idPriority
            LEFT JOIN task_tags tt ON tt.idTask = t.idTask
            LEFT JOIN tags g ON g.idTag = tt.idTag";

    private const GROUP = ' GROUP BY t.idTask, t.Task, t.Description, t.Deadline,
                t.idStatus, t.idCategory, t.idPriority,
                s.Status, c.Category, p.Priority';

    private static function fromRow(array $row): Task
    {
        $task = new Task();
        $task->id = (int) $row['idTask'];
        $task->name = $row['Task'];
        $task->description = $row['Description'] ?? '';
        $task->deadline = $row['Deadline'];
        $task->idStatus = (int) $row['idStatus'];
        $task->idCategory = (int) $row['idCategory'];
        $task->idPriority = (int) $row['idPriority'];
        $task->statusName = $row['Status'];
        $task->categoryName = $row['Category'];
        $task->priorityName = $row['Priority'];
        $task->tagNames = $row['tagNames'] ?? '';
        if ($row['tagIds'] !== null) {
            $task->tagIds = array_map('intval', explode(',', $row['tagIds']));
        }
        return $task;
    }

    public static function search(PDO $pdo, TaskFilter $filter): array
    {
        [$where, $values] = $filter->where();
        $statement = $pdo->prepare(
            self::SELECT . " WHERE $where" . self::GROUP
            . ' ORDER BY t.idStatus = ?, ' . $filter->orderBy() . ', t.idTask'
        );
        $statement->execute([...$values, Status::COMPLETED]);

        $tasks = [];
        foreach ($statement as $row) {
            $tasks[] = self::fromRow($row);
        }
        return $tasks;
    }

    public static function find(PDO $pdo, int $id): ?Task
    {
        $statement = $pdo->prepare(self::SELECT . ' WHERE t.idTask = ?' . self::GROUP);
        $statement->execute([$id]);
        $row = $statement->fetch();
        return $row ? self::fromRow($row) : null;
    }

    public function save(PDO $pdo): void
    {
        $values = [
            $this->name,
            $this->description === '' ? null : $this->description,
            $this->deadline,
            $this->idCategory,
            $this->idPriority,
        ];

        $pdo->beginTransaction();
        try {
            if ($this->id === null) {
                $statement = $pdo->prepare(
                    'INSERT INTO tasks (Task, Description, Deadline, idCategory, idPriority)
                     VALUES (?, ?, ?, ?, ?)'
                );
                $statement->execute($values);
                $this->id = (int) $pdo->lastInsertId();
            } else {
                $statement = $pdo->prepare(
                    'UPDATE tasks
                     SET Task = ?, Description = ?, Deadline = ?, idCategory = ?, idPriority = ?
                     WHERE idTask = ?'
                );
                $statement->execute([...$values, $this->id]);
            }

            self::changeStatus($pdo, $this->id, $this->idStatus);
            $this->saveTags($pdo);
            $pdo->commit();
        } catch (Throwable $error) {
            $pdo->rollBack();
            throw $error;
        }
    }

    private function saveTags(PDO $pdo): void
    {
        $pdo->prepare('DELETE FROM task_tags WHERE idTask = ?')->execute([$this->id]);

        $statement = $pdo->prepare('INSERT INTO task_tags (idTask, idTag) VALUES (?, ?)');
        foreach ($this->tagIds as $idTag) {
            $statement->execute([$this->id, $idTag]);
        }
    }

    public static function changeStatus(PDO $pdo, int $id, int $idStatus): void
    {
        $statement = $pdo->prepare(
            'UPDATE tasks
             SET idStatus = ?,
                 CompletedAt = IF(? = ?, COALESCE(CompletedAt, NOW()), NULL)
             WHERE idTask = ?'
        );
        $statement->execute([$idStatus, $idStatus, Status::COMPLETED, $id]);
    }

    public static function delete(PDO $pdo, int $id): void
    {
        $pdo->prepare('DELETE FROM tasks WHERE idTask = ?')->execute([$id]);
    }

    public function isOverdue(): bool
    {
        return $this->deadline !== null
            && $this->deadline < date('Y-m-d')
            && $this->idStatus !== Status::COMPLETED;
    }
}
