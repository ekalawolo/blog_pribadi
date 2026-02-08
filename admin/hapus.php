<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
}

include "../config/koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM artikel WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

// hapus file gambar
if ($row['gambar'] != "") {
    unlink("../uploads/" . $row['gambar']);
}

// hapus data
mysqli_query($conn, "DELETE FROM artikel WHERE id='$id'");

header("Location: dashboard.php");
