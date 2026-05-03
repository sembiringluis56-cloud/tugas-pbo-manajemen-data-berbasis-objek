<?php
class Rotasi {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    /** Active + upcoming rotations with staff info */
    public function getAll() {
        return $this->conn->query(
            "SELECT r.*, s.nama, s.posisi AS posisi_asal, s.departemen AS dept_asal
             FROM rotasi r
             JOIN staff s ON r.staff_id = s.id
             ORDER BY r.tanggal_mulai DESC"
        );
    }

    /** Single rotation by id */
    public function getById($id) {
        $id   = (int) $id;
        $stmt = $this->conn->prepare(
            "SELECT r.*, s.nama, s.posisi AS posisi_asal, s.departemen AS dept_asal
             FROM rotasi r
             JOIN staff s ON r.staff_id = s.id
             WHERE r.id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    /** All rotations for one staff member (history) */
    public function getByStaff($staff_id) {
        $staff_id = (int) $staff_id;
        $stmt     = $this->conn->prepare(
            "SELECT * FROM rotasi WHERE staff_id = ? ORDER BY tanggal_mulai DESC"
        );
        $stmt->bind_param("i", $staff_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    /** Full history with staff names */
    public function getHistory() {
        return $this->conn->query(
            "SELECT r.*, s.nama, s.departemen AS dept_asal, s.posisi AS posisi_asal
             FROM rotasi r
             JOIN staff s ON r.staff_id = s.id
             WHERE r.status = 'selesai'
             ORDER BY r.tanggal_selesai DESC"
        );
    }

    public function create($staff_id, $departemen_tujuan, $posisi_tujuan, $tanggal_mulai, $tanggal_selesai, $keterangan) {
        $staff_id = (int) $staff_id;
        $stmt     = $this->conn->prepare(
            "INSERT INTO rotasi (staff_id, departemen_tujuan, posisi_tujuan, tanggal_mulai, tanggal_selesai, keterangan, status)
             VALUES (?, ?, ?, ?, ?, ?, 'aktif')"
        );
        $stmt->bind_param("isssss", $staff_id, $departemen_tujuan, $posisi_tujuan, $tanggal_mulai, $tanggal_selesai, $keterangan);
        return $stmt->execute();
    }

    public function update($id, $staff_id, $departemen_tujuan, $posisi_tujuan, $tanggal_mulai, $tanggal_selesai, $keterangan, $status) {
        $id       = (int) $id;
        $staff_id = (int) $staff_id;
        $stmt     = $this->conn->prepare(
            "UPDATE rotasi SET staff_id=?, departemen_tujuan=?, posisi_tujuan=?,
             tanggal_mulai=?, tanggal_selesai=?, keterangan=?, status=? WHERE id=?"
        );
        $stmt->bind_param("issssssi", $staff_id, $departemen_tujuan, $posisi_tujuan, $tanggal_mulai, $tanggal_selesai, $keterangan, $status, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $id   = (int) $id;
        $stmt = $this->conn->prepare("DELETE FROM rotasi WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function countActive() {
        $res = $this->conn->query("SELECT COUNT(*) AS total FROM rotasi WHERE status = 'aktif'");
        return $res->fetch_assoc()['total'];
    }

    public function countCompleted() {
        $res = $this->conn->query("SELECT COUNT(*) AS total FROM rotasi WHERE status = 'selesai'");
        return $res->fetch_assoc()['total'];
    }
}
?>
