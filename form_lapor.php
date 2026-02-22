<?php include 'layouts/header.php'; ?>
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">Form Pengaduan Sarana</div>
        <div class="card-body">
            <form action="index.php?page=simpan" method="POST">
                <input type="text" name="judul" class="form-control mb-3" placeholder="Masukan Judul Laporan" required>
                <textarea name="feedback" class="form-control mb-3" rows="5" placeholder="Masukan Deskripsi Laporan"></textarea>
                <input type="file" class="form-control mb-3">
                <button type="submit" class="btn btn-outline-dark border-2 fw-bold">Kirim Laporan</button>
            </form>
        </div>
    </div>
</div>
</body></html>