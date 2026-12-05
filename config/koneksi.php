<?php
mysqli_report(MYSQLI_REPORT_OFF);

$connection = mysqli_connect("127.0.0.1", "root", "", "db_apotek");
if (!$connection) {
    die("Koneksi database gagal: " . mysqli_connect_error() . ". Pastikan MySQL berjalan dan database 'db_apotek' sudah dibuat.");
}
