<?php
class AspirasiModel {
    private $db;
    public function __construct($db) { $this->db = $db; }

    public function getAllLaporan() {
        return $this->db->query("SELECT * FROM aspirasi ORDER BY id_aspirasi DESC");
    }

    public function getByUserId($id_user) {
        $stmt = $this->db->prepare("SELECT * FROM aspirasi WHERE id_user = ? ORDER BY id_aspirasi DESC");
        $stmt->execute([$id_user]);
        return $stmt;
    }

    // TAMBAHKAN INI JUGA DI MODEL:
    public function simpan($id_user, $judul, $feedback) {
        $query = "INSERT INTO aspirasi (id_user, id_kategori, judul_laporan, feedback, status) 
                  VALUES (?, 1, ?, ?, 'Menunggu')";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id_user, $judul, $feedback]);
    }
}