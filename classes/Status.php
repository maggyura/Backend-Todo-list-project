<?php
class Status extends LookupItem
{
    protected const TABLE = 'statuses';
    protected const ID_COLUMN = 'idStatus';
    protected const NAME_COLUMN = 'Status';

    public const PENDING = 1;
    public const IN_PROGRESS = 2;
    public const COMPLETED = 3;

    public static function countTasks(PDO $pdo): array
    {
        $sql = 'SELECT s.Status AS name, COUNT(t.idTask) AS total
                FROM statuses s
                LEFT JOIN tasks t ON t.idStatus = s.idStatus
                GROUP BY s.idStatus, s.Status
                ORDER BY s.idStatus';
        return $pdo->query($sql)->fetchAll();
    }
}
