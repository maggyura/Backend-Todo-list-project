<?php
abstract class LookupItem
{
    protected const TABLE = '';
    protected const ID_COLUMN = '';
    protected const NAME_COLUMN = '';

    public function __construct(
        public int $id,
        public string $name
    ) {
    }

    public static function all(PDO $pdo): array
    {
        $sql = 'SELECT ' . static::ID_COLUMN . ' AS id, ' . static::NAME_COLUMN . ' AS name'
            . ' FROM ' . static::TABLE
            . ' ORDER BY ' . static::ID_COLUMN;

        $items = [];
        foreach ($pdo->query($sql) as $row) {
            $items[(int) $row['id']] = new static((int) $row['id'], $row['name']);
        }
        return $items;
    }
}
