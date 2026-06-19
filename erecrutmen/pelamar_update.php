<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $status = mysqli_real_escape_string($conn, $_POST['status_seleksi']);
    $nilai = intval($_POST['nilai_tes']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    $ttd = $_POST['ttd_image']; // Mengambil string base64

    // Susun Query Update dasar
    $query = "UPDATE pelamar SET status_seleksi = '$status', nilai_tes = $nilai, catatan_wawancara = '$catatan'";

    // Jika pewawancara menorehkan tanda tangan baru, ikut update kolom ttd
    if(!empty($ttd)) {
        $query .= ", ttd_interview = '$ttd'";
    }

    $query .= " WHERE id = $id";
    mysqli_query($conn, $query);
    
    header("Location: dashboard.php");
}
?>