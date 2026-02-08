<?php
$conn = mysqli_connect(
  "localhost",
  "id21039487_bloguser",
  "PASSWORD_DATABASE_ASLI",
  "id21039487_blogdb"
);


if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}

