<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}
include "../config/koneksi.php";

if (isset($_POST['simpan'])) {
  $judul = $_POST['judul'];
  $isi   = $_POST['isi'];

  $fileName = $_FILES['file']['name'];
  $fileTmp  = $_FILES['file']['tmp_name'];
  $fileSize = $_FILES['file']['size'];

  $allowedExt = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];
  $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
  $maxSize = 4 * 1024 * 1024;

  if (!in_array($ext, $allowedExt)) {
    die("Format file tidak diizinkan!");
  }

  if ($fileSize > $maxSize) {
    die("Ukuran file terlalu besar!");
  }

  $newName = time() . '_' . $fileName;
  move_uploaded_file($fileTmp, "../uploads/" . $newName);

  mysqli_query(
    $conn,
    "INSERT INTO artikel (judul, isi, tanggal, gambar)
     VALUES ('$judul','$isi',CURDATE(),'$newName')"
  );

  header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Tambah Artikel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <?php include "sidebar.php"; ?>

  <div class="content">
    <div class="container mt-4" style="max-width:800px;">

      <h4 class="fw-bold mb-3 text-center">📝 Tambah Artikel</h4>

      <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">

          <form method="post" enctype="multipart/form-data">

            <div class="mb-3">
              <label class="form-label">Judul</label>
              <input type="text" name="judul" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Isi</label>
              <textarea name="isi" rows="6" class="form-control" required></textarea>
            </div>

            <div class="mb-4">
              <label class="form-label">Upload File</label>
              <input type="file" name="file" class="form-control"
                accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" required>
              <small class="text-muted">JPG, PNG, PDF, DOC, DOCX (max 4MB)</small>
            </div>

            <div class="d-flex justify-content-between">
              <a href="dashboard.php" class="btn btn-secondary">← Kembali</a>
              <button name="simpan" class="btn btn-primary">💾 Simpan</button>
            </div>

          </form>

        </div>
      </div>

    </div>
  </div>

</body>

</html>