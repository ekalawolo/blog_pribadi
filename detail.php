<?php
include "config/koneksi.php";

/* ======================
   VALIDASI ID
====================== */
if (!isset($_GET['id'])) {
  header("Location: index.php");
  exit;
}

$id = (int) $_GET['id'];

/* ======================
   SIMPAN KOMENTAR
====================== */
if (isset($_POST['kirim'])) {
  $nama     = htmlspecialchars($_POST['nama']);
  $komentar = htmlspecialchars($_POST['komentar']);

  $stmt = $conn->prepare(
    "INSERT INTO komentar (artikel_id, nama, komentar, tanggal)
         VALUES (?, ?, ?, CURDATE())"
  );
  $stmt->bind_param("iss", $id, $nama, $komentar);
  $stmt->execute();

  header("Location: detail.php?id=$id");
  exit;
}

/* ======================
   AMBIL ARTIKEL
====================== */
$stmt = $conn->prepare("SELECT * FROM artikel WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result();
$row = $data->fetch_assoc();

if (!$row) {
  echo "<h3 class='text-center mt-5'>Artikel tidak ditemukan</h3>";
  exit;
}

$ext = $row['gambar']
  ? strtolower(pathinfo($row['gambar'], PATHINFO_EXTENSION))
  : '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($row['judul']); ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <nav class="navbar navbar-dark bg-dark shadow-sm">
    <div class="container">
      <a href="index.php" class="navbar-brand fw-semibold">← Kembali</a>
    </div>
  </nav>

  <div class="container my-4" style="max-width: 900px;">
    <div class="card shadow border-0 rounded-4">
      <div class="card-body p-4 p-md-5">

        <!-- JUDUL -->
        <h2 class="fw-bold mb-1">
          <?= htmlspecialchars($row['judul']); ?>
        </h2>
        <small class="text-muted">📅 <?= $row['tanggal']; ?></small>

        <hr class="my-4">

        <!-- FILE PREVIEW -->
        <?php if ($row['gambar']) : ?>

          <!-- GAMBAR -->
          <?php if (in_array($ext, ['jpg', 'jpeg', 'png'])) : ?>
            <div class="text-center mb-4">
              <img src="uploads/<?= $row['gambar']; ?>"
                class="img-fluid rounded-4 shadow-sm"
                style="max-height:420px;">
            </div>

            <!-- PDF -->
          <?php elseif ($ext === 'pdf') : ?>
            <div class="ratio ratio-16x9 mb-3">
              <iframe src="uploads/<?= $row['gambar']; ?>"
                class="rounded-3 border"></iframe>
            </div>

            <div class="text-center mb-4">
              <a href="uploads/<?= $row['gambar']; ?>"
                target="_blank"
                class="btn btn-danger btn-sm">
                Buka PDF di Tab Baru
              </a>
            </div>

            <!-- WORD / LAINNYA -->
          <?php else : ?>
            <div class="alert alert-primary d-flex justify-content-between align-items-center">
              <div>
                📝 Dokumen
                <small class="d-block text-muted">Klik untuk download</small>
              </div>
              <a href="uploads/<?= $row['gambar']; ?>"
                download
                class="btn btn-primary btn-sm">
                ⬇ Download
              </a>
            </div>
          <?php endif; ?>

        <?php endif; ?>

        <!-- ISI -->
        <div class="fs-6 lh-lg">
          <?= nl2br(htmlspecialchars($row['isi'])); ?>
        </div>

        <hr class="my-5">

        <!-- FORM KOMENTAR -->
        <h5 class="fw-bold mb-3">💬 Tulis Komentar</h5>

        <form method="post" class="mb-4">
          <div class="mb-3">
            <input type="text"
              name="nama"
              class="form-control rounded-3"
              placeholder="Nama"
              required>
          </div>

          <div class="mb-3">
            <textarea name="komentar"
              rows="4"
              class="form-control rounded-3"
              placeholder="Komentar"
              required></textarea>
          </div>

          <button name="kirim" class="btn btn-primary px-4">
            Kirim
          </button>
        </form>

        <hr>

        <!-- LIST KOMENTAR -->
        <h5 class="fw-bold mb-3">📌 Komentar</h5>

        <?php
        $stmt = $conn->prepare(
          "SELECT * FROM komentar
     WHERE artikel_id=?
     ORDER BY id DESC"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $komentar = $stmt->get_result();

        if ($komentar->num_rows == 0) :
        ?>
          <small class="text-muted">Belum ada komentar</small>
        <?php endif; ?>

        <?php while ($k = $komentar->fetch_assoc()) : ?>
          <div class="card border-0 shadow-sm rounded-3 mb-3">
            <div class="card-body">
              <strong><?= htmlspecialchars($k['nama']); ?></strong>
              <small class="text-muted d-block mb-1">
                <?= $k['tanggal']; ?>
              </small>
              <p class="mb-0">
                <?= nl2br(htmlspecialchars($k['komentar'])); ?>
              </p>
            </div>
          </div>
        <?php endwhile; ?>

      </div>
    </div>
  </div>

</body>

</html>