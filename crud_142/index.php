<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Barang</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
      color: #333;
    }

    .navbar {
      background-color: #0d6efd;
    }

    .navbar-brand {
      color: #fff !important;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .container {
      margin-top: 50px;
    }

    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }

    th {
      background-color: #f1f3f6;
    }

    td img {
      border-radius: 8px;
      max-height: 60px;
    }

    .btn {
      border-radius: 10px;
      font-weight: 500;
    }

    .btn-primary {
      background-color: #0d6efd;
      border: none;
    }

    .btn-primary:hover {
      background-color: #0b5ed7;
    }

    .btn-warning {
      color: #fff;
      border: none;
      background-color: #f39c12;
    }

    .btn-warning:hover {
      background-color: #e69500;
    }

    .btn-danger {
      border: none;
      background-color: #e74c3c;
    }

    .btn-danger:hover {
      background-color: #c0392b;
    }

    footer {
      margin-top: 60px;
      padding: 20px 0;
      text-align: center;
      color: #777;
      font-size: 0.9rem;
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="index.php">📦 Manajemen Barang</a>
    </div>
  </nav>

  <div class="container">
    <div class="card p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-semibold mb-0">Daftar Barang</h4>
        <a href="view/tambah_barang.php" class="btn btn-primary">+ Tambah Barang</a>
      </div>

      <div class="table-responsive">
        <table class="table align-middle table-hover">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Barang</th>
              <th>Harga</th>
              <th>Jumlah</th>
              <th>Gambar</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
              include_once("conn/konfigurasi.php");
              $result = mysqli_query($mysqli, "SELECT * FROM barang ORDER BY id DESC");
              $no = 1;
              while($barang = mysqli_fetch_array($result)) {
            ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($barang['nama']) ?></td>
              <td>Rp <?= number_format($barang['harga'], 0, ',', '.') ?></td>
              <td><?= $barang['jumlah'] ?></td>
              <td>
                <?php if ($barang['gambar'] != ''): ?>
                  <img src="uploads/<?= $barang['gambar'] ?>" alt="<?= $barang['nama'] ?>" width="70">
                <?php else: ?>
                  <span class="text-muted">Tidak ada</span>
                <?php endif; ?>
              </td>
              <td>
                <a href="view/edit_barang.php?id=<?= $barang['id'] ?>" class="btn btn-warning btn-sm me-1">Edit</a>
                <a href="proses/proses_hapus.php?id=<?= $barang['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus barang ini?')">Hapus</a>
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <footer>
    © <?= date('Y') ?> Rizal — CRUD Barang Modern
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
