<?php
class Test extends Model {

    protected $table = 'test';

    public function getCartItems() {
        $sql = "SELECT t.id, t.name FROM test t";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}