<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}
include "../config/koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM artikel WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
  $judul = $_POST['judul'];
  $isi   = $_POST['isi'];

  if ($_FILES['file']['name']) {
    unlink("../uploads/" . $row['gambar']);

    $fileName = $_FILES['file']['name'];
    $fileTmp  = $_FILES['file']['tmp_name'];
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $newName = time() . '_' . $fileName;

    move_uploaded_file($fileTmp, "../uploads/" . $newName);

    mysqli_query(
      $conn,
      "UPDATE artikel SET judul='$judul', isi='$isi', gambar='$newName' WHERE id='$id'"
    );
  } else {
    mysqli_query(
      $conn,
      "UPDATE artikel SET judul='$judul', isi='$isi' WHERE id='$id'"
    );
  }

  header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Edit Artikel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <?php include "sidebar.php"; ?>

  <div class="content">
    <div class="container mt-4" style="max-width:800px;">

      <h4 class="fw-bold mb-3">✏ Edit Artikel</h4>

      <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">

          <form method="post" enctype="multipart/form-data">

            <div class="mb-3">
              <label class="form-label">Judul</label>
              <input type="text" name="judul" class="form-control"
                value="<?= htmlspecialchars($row['judul']) ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Isi</label>
              <textarea name="isi" rows="6" class="form-control" required><?= htmlspecialchars($row['isi']) ?></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label">File Saat Ini</label><br>
              <a href="../uploads/<?= $row['gambar'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                📎 Lihat File
              </a>
            </div>

            <div class="mb-4">
              <label class="form-label">Ganti File (Opsional)</label>
              <input type="file" name="file" class="form-control"
                accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
            </div>

            <div class="d-flex justify-content-between">
              <a href="dashboard.php" class="btn btn-secondary">← Kembali</a>
              <button name="update" class="btn btn-primary">💾 Update</button>
            </div>

          </form>

        </div>
      </div>

    </div>
  </div>

</body>

</html>