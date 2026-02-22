<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | E-LAPOR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8fafc; color: #334155; font-family: 'Inter', sans-serif; height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; }
        .login-card { background: #ffffff; padding: 2.5rem; border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.08); width: 100%; max-width: 400px; }
        .login-header i { font-size: 3.5rem; color: #2563eb; margin-bottom: 1rem; }
        .form-control { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px; transition: 0.3s; }
        .form-control:focus { box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); border-color: #2563eb; }
        .btn-login { background: #2563eb; border: none; border-radius: 10px; padding: 12px; font-weight: 700; color: white; transition: 0.3s; }
        .btn-login:hover { background: #1d4ed8; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3); }
        .btn-register { background: #f1f5f9; color: #475569; border: none; border-radius: 10px; padding: 12px; font-weight: 600; width: 100%; transition: 0.3s; text-decoration: none; display: inline-block; }
        .btn-register:hover { background: #e2e8f0; color: #1e293b; }
        .hr-text { display: flex; align-items: center; margin: 25px 0; color: #94a3b8; font-size: 0.85rem; }
        .hr-text::before, .hr-text::after { content: ""; flex: 1; border-bottom: 1px solid #e2e8f0; }
        .hr-text:not(:empty)::before { margin-right: .5em; }
        .hr-text:not(:empty)::after { margin-left: .5em; }
    </style>
</head>
<body>

<div class="login-card text-center">
    <div class="login-header">
        <i class="fa-solid fa-circle-user"></i>
        <h2 class="fw-bold text-dark">E-LAPOR</h2>
        <p class="text-muted small">Silahkan masuk untuk melapor</p>
    </div>

    <?php if (isset($_GET['pesan'])): ?>
        <?php if ($_GET['pesan'] == 'gagal'): ?>
            <div class="alert alert-danger py-2 small border-0 mb-3" style="border-radius:10px;">
                <i class="fa-solid fa-circle-xmark me-2"></i> Username atau Password Salah!
            </div>
        <?php elseif ($_GET['pesan'] == 'registrasi_berhasil'): ?>
            <div class="alert alert-success py-2 small border-0 mb-3" style="border-radius:10px;">
                <i class="fa-solid fa-circle-check me-2"></i> Registrasi Berhasil! Silahkan Login.
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <form action="index.php?action=proses_login" method="POST" class="mb-2">
        <div class="mb-3 text-start">
            <label class="small fw-bold text-secondary mb-1">USERNAME</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
        </div>
        <div class="mb-4 text-start">
            <label class="small fw-bold text-secondary mb-1">PASSWORD</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>
        <button type="submit" class="btn btn-login w-100 mb-3">MASUK SEKARANG</button>
    </form>
    
    <div class="hr-text">Atau belum punya akun?</div>
    <button class="btn btn-register" data-bs-toggle="modal" data-bs-target="#registerModal">DAFTAR AKUN SISWA</button>
</div>

<div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
      <div class="modal-header border-0 pt-4 px-4">
        <h5 class="fw-bold text-dark m-0"><i class="fa-solid fa-user-plus me-2 text-primary"></i>Registrasi Siswa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="index.php?action=proses_registrasi" method="POST">
        <div class="modal-body px-4">
            <input type="hidden" name="role" value="siswa">
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-1">NAMA LENGKAP</label>
                <input type="text" name="nama" class="form-control" required placeholder="Budi Santoso">
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-1">USERNAME</label>
                <input type="text" name="username" class="form-control" required placeholder="budi123">
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-1">PASSWORD</label>
                <input type="password" name="password" class="form-control" required placeholder="********">
            </div>
        </div>
        <div class="modal-footer border-0 p-4 pt-0">
            <button type="submit" class="btn btn-login w-100">DAFTAR SEKARANG</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>