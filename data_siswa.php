<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengguna | E-ADMIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f1f5f9; color: #334155; font-family: 'Inter', sans-serif; overflow-x: hidden; }
        
        /* --- ANIMASI --- */
        @keyframes zoomIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        .page-header { animation: zoomIn 0.4s ease-out; }
        .table-container { animation: zoomIn 0.5s ease-out; animation-delay: 0.2s; opacity: 0; animation-fill-mode: forwards; }
        /* --------------- */

        /* CSS SIDEBAR TOGGLE */
        .sidebar { width: 260px; height: 100vh; position: fixed; background: #ffffff; border-right: 1px solid #e2e8f0; z-index: 1000; transition: all 0.3s ease; }
        .sidebar.collapsed { margin-left: -260px; }
        
        .main-content { margin-left: 260px; padding: 40px; transition: all 0.3s ease; }
        .main-content.expanded { margin-left: 0; }
        
        .nav-link { color: #64748b; padding: 12px 25px; border-radius: 10px; margin: 5px 15px; transition: 0.3s; }
        .nav-link:hover { background: #f8fafc; color: #2563eb; }
        .nav-link.active { background: #2563eb; color: white; }
        
        .card-table { background: white; border: none; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.03); }
        .role-badge { font-size: 0.7rem; font-weight: 800; padding: 5px 12px; border-radius: 6px; text-transform: uppercase; }
        .role-admin { background: #fee2e2; color: #dc2626; }
        .role-user { background: #e0f2fe; color: #0369a1; }
        .btn-add { background: #22c55e; color: white; border: none; padding: 10px 20px; border-radius: 10px; font-weight: 600; box-shadow: 0 4px 10px rgba(34,197,94,0.2); transition: 0.3s; }
        .btn-add:hover { background: #16a34a; transform: scale(1.05); }
        .btn-delete { background: #fee2e2; color: #ef4444; border: none; padding: 8px 12px; border-radius: 8px; transition: 0.3s; }
        .btn-delete:hover { background: #ef4444; color: white; }
        .btn-toggle { background: none; border: none; font-size: 1.5rem; color: #334155; margin-right: 15px; cursor: pointer; }
    </style>
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="p-4 fw-bold text-primary text-center border-bottom mb-3"><i class="fa-solid fa-users-gear me-2"></i> E-ADMIN</div>
    <nav class="nav flex-column">
        <a class="nav-link" href="index.php?action=dashboard_admin"><i class="fa-solid fa-list-ul me-2"></i> Dashboard</a>
        <a class="nav-link active" href="index.php?action=data_siswa"><i class="fa-solid fa-users me-2"></i> User List</a>
        <a class="nav-link text-danger mt-5" href="index.php?action=logout"><i class="fa-solid fa-power-off me-2"></i> Logout</a>
    </nav>
</div>

<div class="main-content" id="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 page-header">
        <div class="d-flex align-items-center">
            <button class="btn-toggle" id="toggleBtn"><i class="fa-solid fa-bars"></i></button>
            <div>
                <h3 class="fw-bold text-dark mb-1">Daftar Pengguna</h3>
                <p class="text-muted small mb-0">Kelola akun administrator dan siswa.</p>
            </div>
        </div>
        <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#tambahUserModal"><i class="fa-solid fa-plus me-2"></i> TAMBAH USER</button>
    </div>

    <div class="card card-table overflow-hidden table-container">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr style="font-size: 0.85rem; color: #64748b;">
                        <th class="ps-4">NO</th>
                        <th>NAMA PENGGUNA</th>
                        <th>USERNAME</th>
                        <th>HAK AKSES</th>
                        <th class="text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($usersData)): $no = 1; foreach($usersData as $row): ?>
                    <tr>
                        <td class="ps-4 text-muted small">#<?= $no++; ?></td>
                        <td><div class="fw-bold text-dark"><?= $row['nama']; ?></div></td>
                        <td class="text-muted"><?= $row['username']; ?></td>
                        <td><span class="role-badge role-<?= strtolower($row['role']); ?>"><?= $row['role']; ?></span></td>
                        <td class="text-center">
                            <a href="index.php?action=hapus_user&id=<?= $row['id_user']; ?>" class="btn btn-delete" onclick="return confirm('Hapus user ini?')">
                                <i class="fa-solid fa-trash-can"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="tambahUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
      <div class="modal-header border-0 pt-4 px-4">
        <h5 class="fw-bold m-0 text-dark">Tambah Pengguna Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="index.php?action=tambah_user_admin" method="POST">
        <div class="modal-body px-4">
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-1">NAMA LENGKAP</label>
                <input type="text" name="nama" class="form-control" required style="border-radius:10px;">
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-1">USERNAME</label>
                <input type="text" name="username" class="form-control" required style="border-radius:10px;">
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-1">PASSWORD</label>
                <input type="password" name="password" class="form-control" required style="border-radius:10px;">
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-1">ROLE</label>
                <select name="role" class="form-select" style="border-radius:10px;">
                    <option value="user">User / Siswa</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>
        </div>
        <div class="modal-footer border-0 p-4 pt-0">
            <button type="submit" class="btn btn-primary w-100" style="border-radius:10px; padding:12px;">SIMPAN USER</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('toggleBtn').addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('collapsed');
        document.getElementById('main-content').classList.toggle('expanded');
    });
</script>
</body>
</html>