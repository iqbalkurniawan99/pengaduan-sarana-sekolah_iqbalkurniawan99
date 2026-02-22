<?php
include_once __DIR__ . "/../models/AspirasiModel.php";

class AspirasiController {
    private $db;
    public function __construct($db) { $this->db = $db; }

    public function adminIndex() {
        $aspirasiData = (new AspirasiModel($this->db))->getAllLaporan();
        include __DIR__ . "/../views/dashboard_admin.php";
    }

    public function userIndex($id_user) {
        $aspirasiData = (new AspirasiModel($this->db))->getByUserId($id_user);
        include __DIR__ . "/../views/dashboard_user.php";
    }

    // INI FUNGSI YANG HILANG TADI:
    public function simpan() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id_user = $_SESSION['id_user'];
            $judul = $_POST['judul'];
            $feedback = $_POST['feedback'];

            $model = new AspirasiModel($this->db);
            // Panggil fungsi simpan di model
            if ($model->simpan($id_user, $judul, $feedback)) {
                header("Location: index.php?action=dashboard_user&pesan=sukses");
            } else {
                header("Location: index.php?action=dashboard_user&pesan=gagal");
            }
            exit();
        }
    }

    public function updateStatus() {
        $stmt = $this->db->prepare("UPDATE aspirasi SET status = ? WHERE id_aspirasi = ?");
        $stmt->execute([$_POST['status'], $_POST['id_aspirasi']]);
        header("Location: index.php?action=dashboard_admin");
        exit();
    }
}