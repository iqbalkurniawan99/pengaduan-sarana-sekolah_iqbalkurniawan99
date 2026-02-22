<?php
session_start();
ob_start(); 

// 1. ERROR REPORTING (Mencegah Black Screen, Menampilkan Pesan Error)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. KONEKSI DATABASE
try {
    $db = new PDO("mysql:host=localhost;dbname=db_elapor", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi Database Gagal: " . $e->getMessage());
}

// 3. ROUTING LOGIC
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

switch ($action) {
    
    // --- AUTHENTICATION ---
    case 'login':
        if (isset($_SESSION['role'])) {
            header("Location: index.php?action=dashboard_" . $_SESSION['role']);
            exit();
        }
        include "views/login.php";
        break;

    case 'proses_login':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && $user['password'] == $password) {
                // Standarisasi Role agar tidak ada konflik 'siswa'/'user'
                $role = strtolower(trim($user['role']));
                if ($role === 'siswa') $role = 'user'; 

                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['nama']    = $user['nama'];
                $_SESSION['role']    = $role; 
                
                header("Location: index.php?action=dashboard_" . $role);
                exit();
            } else {
                header("Location: index.php?action=login&pesan=gagal");
                exit();
            }
        }
        break;

    case 'proses_registrasi':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $stmt = $db->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'user')");
            $stmt->execute([$_POST['nama'], $_POST['username'], $_POST['password']]);
            header("Location: index.php?action=login&pesan=registrasi_berhasil");
            exit();
        }
        break;

    // --- ADMIN DASHBOARD (LAPORAN MASUK) ---
    case 'dashboard_admin':
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?action=login");
            exit();
        }
        $sql = "SELECT a.*, u.nama FROM aspirasi a 
                JOIN users u ON a.id_user = u.id_user 
                ORDER BY a.id_aspirasi DESC";
        $aspirasiData = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        include "views/dashboard_admin.php";
        break;

    case 'update_status':
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_SESSION['role'] == 'admin') {
            $stmt = $db->prepare("UPDATE aspirasi SET status = ? WHERE id_aspirasi = ?");
            $stmt->execute([$_POST['status'], $_POST['id_aspirasi']]);
            header("Location: index.php?action=dashboard_admin&pesan=terupdate");
            exit();
        }
        break;

    case 'hapus_aspirasi':
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
            $id_aspirasi = $_POST['id_aspirasi'];
            $stmt = $db->prepare("DELETE FROM aspirasi WHERE id_aspirasi = ?");
            $stmt->execute([$id_aspirasi]);
            header("Location: index.php?action=dashboard_admin&pesan=hapus_berhasil");
            exit();
        }
        break;

    // --- MANAJEMEN USER (ADMIN ONLY) ---
    case 'data_siswa':
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?action=login");
            exit();
        }
        $usersData = $db->query("SELECT * FROM users ORDER BY role ASC")->fetchAll(PDO::FETCH_ASSOC);
        include "views/data_siswa.php";
        break;

    case 'tambah_user_admin':
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_SESSION['role'] == 'admin') {
            $roleFix = ($_POST['role'] == 'admin') ? 'admin' : 'user';
            $stmt = $db->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_POST['nama'], $_POST['username'], $_POST['password'], $roleFix]);
            header("Location: index.php?action=data_siswa&pesan=tersimpan");
            exit();
        }
        break;

    case 'hapus_user':
        if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
            $id_target = $_GET['id'];
            // Cegah hapus diri sendiri
            if ($id_target == $_SESSION['id_user']) {
                header("Location: index.php?action=data_siswa&pesan=gagal_hapus_diri");
                exit();
            }
            $stmt = $db->prepare("DELETE FROM users WHERE id_user = ?");
            $stmt->execute([$id_target]);
            header("Location: index.php?action=data_siswa&pesan=hapus_berhasil");
            exit();
        }
        break;

    // --- USER DASHBOARD ---
    case 'dashboard_user':
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
            header("Location: index.php?action=login");
            exit();
        }
        $stmt = $db->prepare("SELECT * FROM aspirasi WHERE id_user = ? ORDER BY id_aspirasi DESC");
        $stmt->execute([$_SESSION['id_user']]);
        $aspirasiData = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include "views/dashboard_user.php";
        break;

    case 'simpan_aspirasi':
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['role']) && $_SESSION['role'] == 'user') {
            $stmt = $db->prepare("INSERT INTO aspirasi (id_user, judul_laporan, kelas, feedback, tanggal_lapor, status) VALUES (?, ?, ?, ?, NOW(), 'Menunggu')");
            $stmt->execute([$_SESSION['id_user'], $_POST['judul'], $_POST['kelas'], $_POST['feedback']]);
            header("Location: index.php?action=dashboard_user&pesan=laporan_terkirim");
            exit();
        }
        break;

    // --- FITUR EDIT ASPIRASI (UNTUK USER) ---
    case 'edit_aspirasi':
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['role']) && $_SESSION['role'] == 'user') {
            $id_aspirasi = $_POST['id_aspirasi'];
            $id_user = $_SESSION['id_user'];
            $judul = $_POST['judul'];
            $kelas = $_POST['kelas'];
            $feedback = $_POST['feedback'];

            // Laporan hanya boleh diedit jika milik user tersebut dan statusnya masih 'Menunggu'
            $stmt = $db->prepare("UPDATE aspirasi SET judul_laporan = ?, kelas = ?, feedback = ? 
                                 WHERE id_aspirasi = ? AND id_user = ? AND status = 'Menunggu'");
            $stmt->execute([$judul, $kelas, $feedback, $id_aspirasi, $id_user]);
            
            header("Location: index.php?action=dashboard_user&pesan=edit_berhasil");
            exit();
        }
        break;

    // --- LOGOUT ---
    case 'logout':
        session_unset();
        session_destroy();
        header("Location: index.php?action=login");
        exit();

    default:
        header("Location: index.php?action=login");
        exit();
}
ob_end_flush();
?>