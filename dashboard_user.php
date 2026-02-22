<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Siswa Dashboard | E-LAPOR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8fafc; color: #334155; font-family: 'Inter', sans-serif; overflow-x: hidden; }
        
        /* --- ANIMASI --- */
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .animate-fade { animation: fadeIn 0.8s ease-in-out; }
        .animate-slide { animation: slideInRight 0.6s ease-out forwards; }
        /* --------------- */

        .sidebar { width: 260px; height: 100vh; position: fixed; background: #ffffff; border-right: 1px solid #e2e8f0; }
        .main-content { margin-left: 260px; padding: 40px; }
        .nav-link { color: #64748b; padding: 15px 25px; border-radius: 10px; margin: 5px 15px; }
        .nav-link.active { background: #2563eb; color: white; font-weight: 600; }
        .card-custom { background: white; border: none; border-radius: 16px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: 0.3s; }
        .card-custom:hover { box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .form-control { border-radius: 10px; background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px; transition: 0.3s; }
        .form-control:focus { background: #fff; box-shadow: 0 0 0 4px rgba(37,99,235,0.1); border-color: #2563eb; }
        .status-badge { font-size: 0.7rem; font-weight: 800; padding: 5px 12px; border-radius: 20px; text-transform: uppercase; }
        .status-menunggu { background: #fff7ed; color: #c2410c; }
        .status-proses { background: #eff6ff; color: #1d4ed8; }
        .status-selesai { background: #f0fdf4; color: #15803d; }
        .btn-edit { background: #f1f5f9; color: #64748b; border: none; padding: 5px 10px; border-radius: 8px; transition: 0.3s; }
        .btn-edit:hover { background: #e2e8f0; color: #2563eb; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="p-4 fw-bold text-center fs-5 text-primary"><i class="fa-solid fa-paper-plane me-2"></i> E-LAPOR</div>
    <nav class="nav flex-column mt-3">
        <a class="nav-link active" href="index.php?action=dashboard_user"><i class="fa-solid fa-house me-2"></i> Dashboard</a>
        <a class="nav-link text-danger mt-5" href="index.php?action=logout"><i class="fa-solid fa-right-from-bracket me-2"></i> Keluar</a>
    </nav>
</div>

<div class="main-content">
    <div class="card-custom mb-4 animate-fade">
        <h2 class="fw-bold text-dark">Halo, <?= htmlspecialchars($_SESSION['nama']); ?>!</h2>
        <p class="text-muted m-0">Suaramu membantu memperbaiki sekolah kita.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card-custom animate-slide" style="animation-delay: 0.2s;">
                <h5 class="fw-bold mb-4"><i class="fa-solid fa-pen-nib me-2 text-primary"></i>Buat Laporan Baru</h5>
                <form action="index.php?action=simpan_aspirasi" method="POST">
                    <div class="mb-3">
                        <label class="small fw-bold text-secondary mb-1">APA YANG RUSAK?</label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: AC Kelas Mati" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-secondary mb-1">LOKASI (KELAS/LAB)</label>
                        <input type="text" name="kelas" class="form-control" placeholder="Contoh: Lab Komputer 1" required>
                    </div>
                    <div class="mb-4">
                        <label class="small fw-bold text-secondary mb-1">DETAIL KERUSAKAN</label>
                        <textarea name="feedback" class="form-control" rows="4" placeholder="Jelaskan secara singkat..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm" style="border-radius:12px;">KIRIM LAPORAN SEKARANG</button>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card-custom p-0 overflow-hidden animate-slide" style="animation-delay: 0.4s;">
                <div class="p-3 bg-light border-bottom">
                    <h6 class="fw-bold m-0 text-dark">RIWAYAT LAPORAN SAYA</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="small text-secondary">
                                <th class="ps-4">TANGGAL</th>
                                <th>HAL YANG DILAPORKAN</th>
                                <th class="text-center">STATUS</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($aspirasiData)): foreach ($aspirasiData as $row): ?>
                            <tr>
                                <td class="ps-4 small text-muted"><?= date('d/m/Y', strtotime($row['tanggal_lapor'])); ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($row['judul_laporan']); ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($row['kelas']); ?></small>
                                </td>
                                <td class="text-center">
                                    <span class="status-badge status-<?= strtolower($row['status']); ?>">
                                        <?= $row['status']; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if ($row['status'] == 'Menunggu'): ?>
                                    <button class="btn-edit" 
                                            onclick="openEditModal('<?= $row['id_aspirasi'] ?>', '<?= htmlspecialchars($row['judul_laporan']) ?>', '<?= htmlspecialchars($row['kelas']) ?>', '<?= htmlspecialchars($row['feedback']) ?>')"
                                            title="Edit Laporan">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <?php else: ?>
                                    <i class="fa-solid fa-lock text-muted" title="Laporan sedang diproses"></i>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr><td colspan="4" class="text-center py-5 text-muted">Belum ada laporan yang Anda buat.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
      <div class="modal-header border-0 pt-4 px-4">
        <h5 class="fw-bold m-0 text-dark">Edit Laporan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="index.php?action=edit_aspirasi" method="POST">
        <div class="modal-body px-4">
            <input type="hidden" name="id_aspirasi" id="edit_id">
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-1">APA YANG RUSAK?</label>
                <input type="text" name="judul" id="edit_judul" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-1">LOKASI (KELAS/LAB)</label>
                <input type="text" name="kelas" id="edit_kelas" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-1">DETAIL KERUSAKAN</label>
                <textarea name="feedback" id="edit_feedback" class="form-control" rows="4" required></textarea>
            </div>
        </div>
        <div class="modal-footer border-0 p-4 pt-0">
            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold" style="border-radius:12px;">SIMPAN PERUBAHAN</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function openEditModal(id, judul, kelas, feedback) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_judul').value = judul;
        document.getElementById('edit_kelas').value = kelas;
        document.getElementById('edit_feedback').value = feedback;
        
        var myModal = new bootstrap.Modal(document.getElementById('editModal'));
        myModal.show();
    }
</script>
</body>
</html>