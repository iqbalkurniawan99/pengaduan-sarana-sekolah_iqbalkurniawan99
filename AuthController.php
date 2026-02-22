<?php
class AuthController {
    private $db;
    public function __construct($db) { $this->db = $db; }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verifikasi
            if ($user && $password == $user['password']) {
                $_SESSION['login']    = true;
                $_SESSION['id_user']  = $user['id_user'];
                $_SESSION['role']     = $user['role'];
                $_SESSION['nama']     = $user['nama_lengkap'];

                $redirect = ($user['role'] == 'admin') ? 'dashboard_admin' : 'dashboard_user';
                header("Location: index.php?action=" . $redirect);
                exit();
            } else {
                header("Location: index.php?pesan=gagal");
                exit();
            }
        }
    }
}