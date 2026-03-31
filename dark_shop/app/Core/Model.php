<?php
/**
 * Base Model — thin CRUD wrapper around DB.
 */
class Model {
    protected string $table = '';
    protected string $primaryKey = 'id';

    public function find(int|string $id): ?array {
        return DB::queryOne(
            "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = ? LIMIT 1",
            [$id]
        );
    }

    public function all(string $orderBy = 'id', string $dir = 'DESC'): array {
        return DB::query("SELECT * FROM `{$this->table}` ORDER BY `{$orderBy}` {$dir}");
    }

    public function where(string $column, mixed $value): array {
        return DB::query(
            "SELECT * FROM `{$this->table}` WHERE `{$column}` = ?",
            [$value]
        );
    }

    public function whereOne(string $column, mixed $value): ?array {
        return DB::queryOne(
            "SELECT * FROM `{$this->table}` WHERE `{$column}` = ? LIMIT 1",
            [$value]
        );
    }

    public function create(array $data): int|string {
        $cols = implode(', ', array_map(fn($k) => "`{$k}`", array_keys($data)));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        return DB::insert(
            "INSERT INTO `{$this->table}` ({$cols}) VALUES ({$placeholders})",
            array_values($data)
        );
    }

    public function update(int|string $id, array $data): int {
        $set = implode(', ', array_map(fn($k) => "`{$k}` = ?", array_keys($data)));
        $params = array_values($data);
        $params[] = $id;
        return DB::execute(
            "UPDATE `{$this->table}` SET {$set} WHERE `{$this->primaryKey}` = ?",
            $params
        );
    }

    public function delete(int|string $id): int {
        return DB::execute(
            "DELETE FROM `{$this->table}` WHERE `{$this->primaryKey}` = ?",
            [$id]
        );
    }

    public function count(): int {
        $row = DB::queryOne("SELECT COUNT(*) as cnt FROM `{$this->table}`");
        return (int)($row['cnt'] ?? 0);
    }

    public function paginate(int $page, int $perPage = 20, string $where = '', array $params = []): array {
        $offset = ($page - 1) * $perPage;
        $whereClause = $where ? "WHERE {$where}" : '';
        $total = DB::queryOne("SELECT COUNT(*) as cnt FROM `{$this->table}` {$whereClause}", $params)['cnt'] ?? 0;
        $rows  = DB::query("SELECT * FROM `{$this->table}` {$whereClause} ORDER BY `{$this->primaryKey}` DESC LIMIT {$perPage} OFFSET {$offset}", $params);
        return [
            'data'        => $rows,
            'total'       => (int)$total,
            'per_page'    => $perPage,
            'current_page'=> $page,
            'last_page'   => (int)ceil($total / $perPage),
        ];
    }
}
