<?php
include "config/koneksi.php";

// =========================
// SEARCH
// =========================
$keyword = "";
if (isset($_GET['search'])) {
  $keyword = trim($_GET['search']);
}

if ($keyword != "") {
  $stmt = $conn->prepare(
    "SELECT * FROM artikel 
         WHERE judul LIKE ? OR isi LIKE ?
         ORDER BY id DESC"
  );
  $like = "%$keyword%";
  $stmt->bind_param("ss", $like, $like);
} else {
  $stmt = $conn->prepare(
    "SELECT * FROM artikel ORDER BY id DESC"
  );
}

$stmt->execute();
$data = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Blog Pribadi</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <div class="container mt-4">

    <h3 class="fw-bold mb-3 text-center">
      📚 Blog Pribadi Eka Lawolo
    </h3>

    <!-- SEARCH -->
    <form method="get" class="mb-4">
      <div class="input-group">
        <input type="text"
          name="search"
          class="form-control"
          placeholder="Cari artikel..."
          value="<?= htmlspecialchars($keyword); ?>">
        <button class="btn btn-primary">
          🔍 Cari
        </button>
      </div>
    </form>

    <div class="row g-4">

      <?php if ($data->num_rows > 0) : ?>
        <?php while ($row = $data->fetch_assoc()) : ?>

          <?php
          $ext = strtolower(pathinfo($row['gambar'], PATHINFO_EXTENSION));
          ?>

          <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 h-100">
              <div class="card-body">

                <!-- FILE PREVIEW -->
                <?php if ($row['gambar']) : ?>

                  <?php if (in_array($ext, ['jpg', 'jpeg', 'png'])) : ?>
                    <img src="uploads/<?= $row['gambar'] ?>"
                      class="img-fluid rounded mb-3">

                  <?php elseif ($ext == 'pdf') : ?>
                    <div class="alert alert-danger text-center">
                      📄 File PDF
                      <br>
                      <a href="uploads/<?= $row['gambar'] ?>"
                        target="_blank"
                        class="btn btn-sm btn-danger mt-2">
                        Buka PDF
                      </a>
                    </div>

                  <?php else : ?>
                    <div class="alert alert-primary text-center">
                      📝 Dokumen Word
                      <br>
                      <a href="uploads/<?= $row['gambar'] ?>"
                        class="btn btn-sm btn-primary mt-2">
                        Download File
                      </a>
                    </div>
                  <?php endif; ?>

                <?php endif; ?>

                <!-- JUDUL -->
                <h5 class="fw-bold">
                  <?= htmlspecialchars($row['judul']); ?>
                </h5>

                <!-- TANGGAL -->
                <small class="text-muted">
                  <?= $row['tanggal']; ?>
                </small>

                <!-- ISI -->
                <p class="mt-2">
                  <?= substr(strip_tags($row['isi']), 0, 120); ?>...
                </p>

                <a href="detail.php?id=<?= $row['id']; ?>"
                  class="btn btn-outline-primary btn-sm">
                  Baca Selengkapnya →
                </a>

              </div>
            </div>
          </div>

        <?php endwhile; ?>
      <?php else : ?>

        <div class="col-12">
          <div class="alert alert-warning text-center">
            ❌ Artikel tidak ditemukan
          </div>
        </div>

      <?php endif; ?>

    </div>
  </div>

</body>

</html>