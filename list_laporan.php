<?php include 'layouts/header.php'; ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Pengaduan Sarana</h3>
        <a href="index.php?page=buat" class="btn btn-buat">+ Buat Laporan</a>
    </div>
    <div class="table-responsive bg-white p-3 rounded shadow-sm">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Tgl Lapor</th>
                    <th>Judul Laporan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $data->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?= $row['tanggal_input'] ?></td>
                    <td><?= $row['judul_laporan'] ?></td>
                    <td><span class="badge bg-<?= ($row['status'] == 'Selesai') ? 'success' : 'warning' ?>"><?= $row['status'] ?></span></td>
                    <td><a href="#" class="btn btn-primary btn-sm">Detail</a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body></html>