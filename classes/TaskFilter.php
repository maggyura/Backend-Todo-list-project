<?php
class TaskFilter
{
    public const SORTS = [
        'deadline' => ['label' => 'Deadline', 'sql' => 't.Deadline IS NULL, t.Deadline'],
        'priority' => ['label' => 'Priority (high first)', 'sql' => 't.idPriority DESC'],
        'name' => ['label' => 'Title (A to Z)', 'sql' => 't.Task'],
        'newest' => ['label' => 'Newest first', 'sql' => 't.idTask DESC'],
    ];

    public string $search = '';
    public int $idStatus = 0;
    public int $idCategory = 0;
    public int $idPriority = 0;
    public int $idTag = 0;
    public string $from = '';
    public string $to = '';
    public string $sort = 'deadline';

    public static function fromArray(array $input): TaskFilter
    {
        $filter = new TaskFilter();
        $filter->search = trim(self::text($input, 'search'));
        $filter->idStatus = (int) self::text($input, 'idStatus');
        $filter->idCategory = (int) self::text($input, 'idCategory');
        $filter->idPriority = (int) self::text($input, 'idPriority');
        $filter->idTag = (int) self::text($input, 'idTag');
        $filter->from = self::date(self::text($input, 'from'));
        $filter->to = self::date(self::text($input, 'to'));

        $sort = self::text($input, 'sort');
        if (isset(self::SORTS[$sort])) {
            $filter->sort = $sort;
        }
        return $filter;
    }

    private static function text(array $input, string $key): string
    {
        $value = $input[$key] ?? '';
        return is_string($value) ? $value : '';
    }

    private static function date(string $value): string
    {
        $date = DateTime::createFromFormat('Y-m-d', $value);
        return $date && $date->format('Y-m-d') === $value ? $value : '';
    }

    public function where(): array
    {
        $conditions = ['1 = 1'];
        $values = [];

        if ($this->search !== '') {
            $pattern = '%' . addcslashes($this->search, '%_\\') . '%';
            $conditions[] = '(t.Task LIKE ? OR t.Description LIKE ?)';
            array_push($values, $pattern, $pattern);
        }
        foreach (['idStatus', 'idCategory', 'idPriority'] as $column) {
            if ($this->$column > 0) {
                $conditions[] = "t.$column = ?";
                $values[] = $this->$column;
            }
        }
        if ($this->idTag > 0) {
            $conditions[] = 't.idTask IN (SELECT idTask FROM task_tags WHERE idTag = ?)';
            $values[] = $this->idTag;
        }
        if ($this->from !== '') {
            $conditions[] = 't.Deadline >= ?';
            $values[] = $this->from;
        }
        if ($this->to !== '') {
            $conditions[] = 't.Deadline <= ?';
            $values[] = $this->to;
        }

        return [implode(' AND ', $conditions), $values];
    }

    public function orderBy(): string
    {
        return self::SORTS[$this->sort]['sql'];
    }
}
