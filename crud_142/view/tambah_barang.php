<?php include_once("../conn/konfigurasi.php"); ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Barang</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
    }

    .navbar {
      background-color: #0d6efd;
    }

    .navbar-brand {
      color: #fff !important;
      font-weight: 600;
    }

    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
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

  <nav class="navbar shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="../index.php">📦 Tambah Barang</a>
    </div>
  </nav>

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card p-4">
          <h4 class="fw-semibold mb-3">Form Tambah Barang</h4>
          <form action="../proses/proses_add.php" method="POST" enctype="multipart/form-data">

            <div class="mb-3">
              <label for="nama" class="form-label">Nama Barang</label>
              <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama barang" required>
            </div>

            <div class="mb-3">
              <label for="harga" class="form-label">Harga Barang</label>
              <input type="number" class="form-control" id="harga" name="harga" placeholder="Masukkan harga" required>
            </div>

            <div class="mb-3">
              <label for="jumlah" class="form-label">Jumlah Barang</label>
              <input type="number" class="form-control" id="jumlah" name="jumlah" placeholder="Masukkan jumlah" required>
            </div>

            <div class="mb-3">
              <label for="gambar" class="form-label">Upload Gambar</label>
              <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
            </div>

            <div class="d-flex justify-content-between">
              <a href="../index.php" class="btn btn-secondary">Kembali</a>
              <button type="submit" name="submit" class="btn btn-primary">Simpan Barang</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <footer>
    © <?= date('Y') ?> CRUD Barang Modern — Rizal
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
