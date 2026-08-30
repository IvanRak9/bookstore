<?php
/**
 * Базова модель (патерн MVC)
 * Усі моделі успадковують від цього класу
 */
abstract class BaseModel {
    protected Database $db;
    protected string $table = '';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findAll(array $conditions = [], string $orderBy = 'id DESC', int $limit = 0, int $offset = 0): array {
        $where = '1=1';
        $params = [];
        foreach ($conditions as $col => $val) {
            $where .= " AND {$col} = ?";
            $params[] = $val;
        }
        $sql = "SELECT * FROM {$this->table} WHERE {$where} ORDER BY {$orderBy}";
        if ($limit > 0) $sql .= " LIMIT {$limit} OFFSET {$offset}";
        return $this->db->fetchAll($sql, $params);
    }

    public function findById(int $id): array|false {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE id = ?", [$id]);
    }

    public function create(array $data): int {
        return $this->db->insert($this->table, $data);
    }

    public function update(int $id, array $data): int {
        return $this->db->update($this->table, $data, 'id = ?', [$id]);
    }

    public function delete(int $id): int {
        return $this->db->delete($this->table, 'id = ?', [$id]);
    }

    public function count(array $conditions = []): int {
        $where = '1=1';
        $params = [];
        foreach ($conditions as $col => $val) {
            $where .= " AND {$col} = ?";
            $params[] = $val;
        }
        return $this->db->count($this->table, $where, $params);
    }

    protected function generateSlug(string $text): string {
        $text = mb_strtolower($text, 'UTF-8');
        $cyr = ['а','б','в','г','д','е','є','ж','з','и','і','ї','й','к','л','м','н','о','п','р','с','т','у','ф','х','ц','ч','ш','щ','ь','ю','я',' '];
        $lat = ['a','b','v','h','d','e','ye','zh','z','y','i','yi','j','k','l','m','n','o','p','r','s','t','u','f','kh','ts','ch','sh','shch','','yu','ya','-'];
        $text = str_replace($cyr, $lat, $text);
        $text = preg_replace('/[^a-z0-9\-]/', '', $text);
        $text = preg_replace('/-+/', '-', $text);
        return trim($text, '-');
    }
}
