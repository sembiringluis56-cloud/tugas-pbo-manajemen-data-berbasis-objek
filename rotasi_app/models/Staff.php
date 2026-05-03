<?php
class Staff {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        return $this->conn->query(
            "SELECT * FROM staff ORDER BY nama ASC"
        );
    }

    public function getById($id) {
        $id   = (int) $id;
        $stmt = $this->conn->prepare("SELECT * FROM staff WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function create($nama, $departemen, $posisi) {
        $stmt = $this->conn->prepare(
            "INSERT INTO staff (nama, departemen, posisi) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $nama, $departemen, $posisi);
        return $stmt->execute();
    }

    public function update($id, $nama, $departemen, $posisi) {
        $id   = (int) $id;
        $stmt = $this->conn->prepare(
            "UPDATE staff SET nama = ?, departemen = ?, posisi = ? WHERE id = ?"
        );
        $stmt->bind_param("sssi", $nama, $departemen, $posisi, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $id   = (int) $id;
        $stmt = $this->conn->prepare("DELETE FROM staff WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function countAll() {
        $res = $this->conn->query("SELECT COUNT(*) AS total FROM staff");
        return $res->fetch_assoc()['total'];
    }
}
?>
