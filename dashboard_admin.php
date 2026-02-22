<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | E-ADMIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; color: #334155; font-family: 'Inter', sans-serif; overflow-x: hidden; }
        
        /* --- ANIMASI --- */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-main { animation: fadeInUp 0.6s ease-out forwards; }
        .stagger-1 { animation-delay: 0.1s; opacity: 0; animation-fill-mode: forwards; }
        .stagger-2 { animation-delay: 0.2s; opacity: 0; animation-fill-mode: forwards; }

        /* SIDEBAR */
        .sidebar { width: 260px; height: 100vh; position: fixed; background: #ffffff; border-right: 1px solid #e2e8f0; z-index: 1000; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .sidebar.collapsed { margin-left: -260px; }
        .sidebar .brand { color: #2563eb; font-size: 1.4rem; border-bottom: 1px solid #f1f5f9; letter-spacing: -0.5px; }
        
        .main-content { margin-left: 260px; padding: 40px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .main-content.expanded { margin-left: 0; }
        
        .nav-link { color: #64748b; padding: 12px 25px; border-radius: 12px; margin: 5px 15px; transition: 0.3s; font-weight: 500; display: flex; align-items: center; }
        .nav-link i { width: 20px; margin-right: 10px; }
        .nav-link:hover { background: #f1f5f9; color: #2563eb; }
        .nav-link.active { background: #2563eb; color: white; box-shadow: 0 4px 12px rgba(37,99,235,0.25); }

        /* STAT CARDS */
        .stat-card { border: none; border-radius: 20px; background: #fff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02), 0 2px 4px -1px rgba(0,0,0,0.01); padding: 24px; transition: 0.3s; position: relative; overflow: hidden; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05); }
        
        .icon-box { width: 56px; height: 56px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; transition: 0.3s; }
        
        /* TABLE STYLE */
        .card-table { border: none; border-radius: 20px; background: #fff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); }
        .status-badge { font-size: 0.75rem; font-weight: 700; padding: 6px 14px; border-radius: 10px; text-transform: uppercase; display: inline-block; }
        .status-menunggu { background: #fff7ed; color: #c2410c; }
        .status-proses { background: #eff6ff; color: #1d4ed8; }
        .status-selesai { background: #f0fdf4; color: #15803d; }
        
        .table thead th { background: #f8fafc; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; color: #64748b; border-top: none; padding: 15px; }
        .table tbody td { padding: 18px 15px; border-bottom: 1px solid #f1f5f9; }

        .btn-print { border-radius: 12px; padding: 12px 24px; font-weight: 600; transition: 0.3s; }
        .btn-toggle { background: #fff; border: 1px solid #e2e8f0; width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #334155; margin-right: 20px; transition: 0.3s; }
        .btn-toggle:hover { background: #f1f5f9; border-color: #cbd5e1; }

        @media print { .sidebar, .btn-toggle, .btn-print, .aksi-column, .select-status, .btn-save { display: none !important; } .main-content { margin-left: 0 !important; padding: 0 !important; } }
    </style>
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="brand p-4 fw-bold text-center"><i class="fa-solid fa-paper-plane me-2"></i> E-ADMIN</div>
    <nav class="nav flex-column mt-3">
        <a class="nav-link active" href="index.php?action=dashboard_admin"><i class="fa-solid fa-house me-2"></i> Dashboard</a>
        <a class="nav-link" href="index.php?action=data_siswa"><i class="fa-solid fa-user-group me-2"></i> User List</a>
        <a class="nav-link text-danger mt-5" href="index.php?action=logout"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Logout</a>
    </nav>
</div>

<div class="main-content" id="main-content">
    <div class="d-flex justify-content-between align-items-center mb-5 animate-main">
        <div class="d-flex align-items-center">
            <button class="btn-toggle shadow-sm" id="toggleBtn"><i class="fa-solid fa-bars"></i></button>
            <div>
                <h3 class="fw-800 m-0 text-dark" style="letter-spacing: -1px;">Dashboard Utama</h3>
                <p class="text-muted m-0">Halo, <span class="text-primary fw-600">Admin</span>. Pantau aspirasi hari ini.</p>
            </div>
        </div>
        <button class="btn btn-primary btn-print shadow-sm" onclick="window.print()">
            <i class="fa-solid fa-file-export me-2"></i> Cetak Laporan
        </button>
    </div>

    <?php
    $total = count($aspirasiData);
    $menunggu = 0; $proses = 0; $selesai = 0;
    foreach($aspirasiData as $row) {
        $st = strtolower($row['status']);
        if($st == 'menunggu') $menunggu++;
        elseif($st == 'proses') $proses++;
        elseif($st == 'selesai') $selesai++;
    }
    ?>

    <div class="row g-4 mb-5 animate-main stagger-1">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small fw-bold mb-1">TOTAL LAPORAN</p>
                        <h2 class="fw-800 m-0" id="count-total">0</h2>
                    </div>
                    <div class="icon-box bg-primary text-white shadow-primary"><i class="fa-solid fa-file-lines"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small fw-bold mb-1">MENUNGGU</p>
                        <h2 class="fw-800 m-0 text-warning" id="count-menunggu">0</h2>
                    </div>
                    <div class="icon-box" style="background: #fff7ed; color: #f97316;"><i class="fa-solid fa-clock"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small fw-bold mb-1">PROSES</p>
                        <h2 class="fw-800 m-0 text-primary" id="count-proses">0</h2>
                    </div>
                    <div class="icon-box" style="background: #eff6ff; color: #3b82f6;"><i class="fa-solid fa-spinner fa-spin-hover"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small fw-bold mb-1">SELESAI</p>
                        <h2 class="fw-800 m-0 text-success" id="count-selesai">0</h2>
                    </div>
                    <div class="icon-box" style="background: #f0fdf4; color: #22c55e;"><i class="fa-solid fa-check-double"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-table overflow-hidden animate-main stagger-2">
        <div class="card-header bg-white border-0 py-4 px-4">
            <h5 class="fw-bold m-0"><i class="fa-solid fa-list-check me-2 text-primary"></i> Laporan Aspirasi Masuk</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Pelapor</th>
                        <th>Laporan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-center aksi-column">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($aspirasiData)): foreach ($aspirasiData as $row): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama']); ?></div>
                            <div class="text-muted small"><?= htmlspecialchars($row['kelas'] ?? '-'); ?></div>
                        </td>
                        <td>
                            <div class="small fw-bold text-primary mb-1"><?= htmlspecialchars($row['judul_laporan']); ?></div>
                            <div class="text-muted small text-truncate" style="max-width: 300px;"><?= htmlspecialchars($row['feedback']); ?></div>
                        </td>
                        <td class="small text-muted fw-500"><?= date('d M Y', strtotime($row['tanggal_lapor'])); ?></td>
                        <td>
                            <span class="status-badge status-<?= strtolower($row['status']); ?>">
                                <?= $row['status']; ?>
                            </span>
                        </td>
                        <td class="aksi-column">
                            <div class="d-flex gap-2 justify-content-center">
                                <form action="index.php?action=update_status" method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="id_aspirasi" value="<?= $row['id_aspirasi']; ?>">
                                    <select name="status" class="form-select form-select-sm select-status" style="width: 120px; border-radius: 10px; border-color: #e2e8f0;">
                                        <option value="Menunggu" <?= $row['status'] == 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                                        <option value="Proses" <?= $row['status'] == 'Proses' ? 'selected' : ''; ?>>Proses</option>
                                        <option value="Selesai" <?= $row['status'] == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-dark btn-save" style="border-radius: 8px;" title="Simpan Perubahan"><i class="fa-solid fa-check"></i></button>
                                </form>

                                <form action="index.php?action=hapus_aspirasi" method="POST" onsubmit="return confirm('Hapus laporan ini secara permanen?')">
                                    <input type="hidden" name="id_aspirasi" value="<?= $row['id_aspirasi']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 8px;" title="Hapus Laporan">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada data aspirasi masuk.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.0.7/countUp.umd.js"></script>

<script>
    // Sidebar Toggle Logic
    document.getElementById('toggleBtn').addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('collapsed');
        document.getElementById('main-content').classList.toggle('expanded');
    });

    // Animasi Angka Statistik
    window.onload = function() {
        const options = { duration: 2, useEasing: true, useGrouping: true };
        
        new countUp.CountUp('count-total', <?= $total ?>, options).start();
        new countUp.CountUp('count-menunggu', <?= $menunggu ?>, options).start();
        new countUp.CountUp('count-proses', <?= $proses ?>, options).start();
        new countUp.CountUp('count-selesai', <?= $selesai ?>, options).start();
    };
</script>
</body>
</html>