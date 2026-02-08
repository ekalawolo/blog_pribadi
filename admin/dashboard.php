<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}
include "../config/koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM artikel ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <?php include "sidebar.php"; ?>

  <div class="content">
    <div class="container mt-4">

      <div class="d-flex justify-content-between mb-3">
        <h4 class="fw-bold">📄 Data Artikel</h4>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Artikel</a>
      </div>

      <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">

          <table class="table table-bordered align-middle">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Tanggal</th>
                <th>File</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>

              <?php $no = 1;
              while ($row = mysqli_fetch_assoc($data)) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= htmlspecialchars($row['judul']) ?></td>
                  <td><?= $row['tanggal'] ?></td>

                  <td>
                    <?php if ($row['gambar']) :
                      $ext = strtolower(pathinfo($row['gambar'], PATHINFO_EXTENSION));

                      if (in_array($ext, ['jpg', 'jpeg', 'png'])) : ?>
                        <img src="../uploads/<?= $row['gambar'] ?>" width="60" class="rounded">
                      <?php elseif ($ext == 'pdf') : ?>
                        <a href="../uploads/<?= $row['gambar'] ?>" target="_blank" class="btn btn-sm btn-danger">📄 PDF</a>
                      <?php else : ?>
                        <a href="../uploads/<?= $row['gambar'] ?>" class="btn btn-sm btn-primary">📝 Word</a>
                      <?php endif; ?>

                    <?php else : ?>
                      <small class="text-muted">-</small>
                    <?php endif; ?>
                  </td>

                  <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                      onclick="return confirm('Yakin hapus?')">Hapus</a>
                  </td>
                </tr>
              <?php endwhile; ?>

            </tbody>
          </table>

        </div>
      </div>

    </div>
  </div>

</body>

</html>