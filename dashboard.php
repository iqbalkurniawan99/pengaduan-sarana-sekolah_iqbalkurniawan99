<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengaduan Sarana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { height: 100vh; background: #343a40; color: white; padding-top: 20px; }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 10px 20px; }
        .sidebar a:hover { background: #495057; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block sidebar">
            <h4 class="text-center">E-Pengaduan</h4>
            <hr>
            <a href="#">Dashboard</a>
            <a href="#">Data Aspirasi</a>
            <a href="#">Laporan</a>
            <a href="#">Keluar</a>
        </nav>

        <main class="col-md-10 ms-sm-auto px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard Utama</h1>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Total Aspirasi</h5>
                            <p class="card-text fs-2">12</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Pending</h5>
                            <p class="card-text fs-2">5</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Selesai</h5>
                            <p class="card-text fs-2">7</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <h4>Aspirasi Terbaru</h4>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Udin Sedunia</td>
                            <td>Fasilitas Umum</td>
                            <td><span class="badge bg-warning">Proses</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<tbody>
    <?php 
    $no = 1;
    // Kita looping data dari variabel $aspirasiData yang dibuat di Controller
    while ($row = $aspirasiData->fetch(PDO::FETCH_ASSOC)) : 
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($row['judul_laporan']); ?></td>
        <td><?= htmlspecialchars($row['feedback']); ?></td>
        <td>
            <span class="badge <?= $row['status'] == 'Menunggu' ? 'bg-warning' : 'bg-success'; ?>">
                <?= $row['status']; ?>
            </span>
        </td>
    </tr>
    <?php endwhile; ?>
</tbody>