<?php
class Statistics
{
    private string $where;
    private array $values;
    private string $today;

    public function __construct(private PDO $pdo, TaskFilter $filter)
    {
        [$this->where, $this->values] = $filter->where();
        $this->today = date('Y-m-d');
    }

    public function totals(): array
    {
        $sql = "SELECT COUNT(*) AS total,
                    COALESCE(SUM(t.idStatus = ?), 0) AS completed,
                    COALESCE(SUM(t.idStatus <> ? AND t.Deadline < ?), 0) AS overdue,
                    ROUND(100 * AVG(t.idStatus = ?)) AS completionRate,
                    ROUND(100 * AVG(CASE WHEN t.idStatus = ? AND t.Deadline IS NOT NULL
                        THEN DATE(t.CompletedAt) <= t.Deadline END)) AS onTimeRate,
                    ROUND(AVG(DATEDIFF(t.CompletedAt, t.CreatedAt)), 1) AS averageDays
                FROM tasks t
                WHERE {$this->where}";
        $done = Status::COMPLETED;
        $statement = $this->pdo->prepare($sql);
        $statement->execute([$done, $done, $this->today, $done, $done, ...$this->values]);
        return $statement->fetch();
    }

    public function byStatus(): array
    {
        return $this->query(
            "SELECT s.Status AS name, COUNT(t.idTask) AS total
             FROM statuses s
             LEFT JOIN tasks t ON t.idStatus = s.idStatus AND {$this->where}
             GROUP BY s.idStatus, s.Status
             ORDER BY s.idStatus"
        );
    }

    public function byPriority(): array
    {
        return $this->query(
            "SELECT p.Priority AS name, COUNT(t.idTask) AS total
             FROM priorities p
             LEFT JOIN tasks t ON t.idPriority = p.idPriority AND {$this->where}
             GROUP BY p.idPriority, p.Priority
             ORDER BY p.idPriority"
        );
    }

    public function byCategory(): array
    {
        return $this->query(
            "SELECT c.Category AS name, COUNT(t.idTask) AS total
             FROM categories c
             LEFT JOIN tasks t ON t.idCategory = c.idCategory AND {$this->where}
             GROUP BY c.idCategory, c.Category
             ORDER BY c.idCategory"
        );
    }

    public function completedByMonth(): array
    {
        return $this->query(
            "SELECT DATE_FORMAT(t.CompletedAt, '%m/%Y') AS name, COUNT(*) AS total
             FROM tasks t
             WHERE t.CompletedAt IS NOT NULL AND {$this->where}
             GROUP BY DATE_FORMAT(t.CompletedAt, '%Y-%m'), DATE_FORMAT(t.CompletedAt, '%m/%Y')
             ORDER BY DATE_FORMAT(t.CompletedAt, '%Y-%m')"
        );
    }

    public function overdueTasks(): array
    {
        return $this->query(
            "SELECT t.idTask, t.Task, t.Deadline
             FROM tasks t
             WHERE t.idStatus <> ? AND t.Deadline < ? AND {$this->where}
             ORDER BY t.Deadline",
            [Status::COMPLETED, $this->today]
        );
    }

    public function upcomingTasks(): array
    {
        return $this->query(
            "SELECT t.idTask, t.Task, t.Deadline
             FROM tasks t
             WHERE t.idStatus <> ? AND t.Deadline BETWEEN ? AND ? AND {$this->where}
             ORDER BY t.Deadline",
            [Status::COMPLETED, $this->today, date('Y-m-d', strtotime('+7 days'))]
        );
    }

    private function query(string $sql, array $firstValues = []): array
    {
        $statement = $this->pdo->prepare($sql);
        $statement->execute([...$firstValues, ...$this->values]);
        return $statement->fetchAll();
    }
}
