<?php
namespace App\Models;
class BaseModel {
    protected $db;
    public function __construct(\mysqli $db) { $this->db = $db; }
    protected function fetchAll($sql, $types = '', $params = []) {
        $st=$this->db->prepare($sql);
        if ($types) $st->bind_param($types, ...$params);
        $st->execute(); $res=$st->get_result(); $rows=$res->fetch_all(MYSQLI_ASSOC); $st->close(); return $rows;
    }
    protected function fetchOne($sql, $types = '', $params = []) { $rows=$this->fetchAll($sql,$types,$params); return $rows[0] ?? null; }
    protected function execute($sql, $types = '', $params = []) {
        $st=$this->db->prepare($sql);
        if ($types) $st->bind_param($types, ...$params);
        $st->execute(); $id=$st->insert_id; $affected=$st->affected_rows; $st->close(); return $id ?: $affected;
    }
}
