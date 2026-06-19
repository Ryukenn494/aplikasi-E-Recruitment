<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $posisi = mysqli_real_escape_string($conn, $_POST['posisi']);
    $nilai_tes = intval($_POST['nilai_tes']);
    
    // Handle Video Resume
    $video_name = null;
    if(isset($_FILES['video']) && $_FILES['video']['error'] == 0){
        $video_name = time() . '_' . $_FILES['video']['name'];
        move_uploaded_file($_FILES['video']['tmp_name'], 'uploads/' . $video_name);
    }

    // Insert ke tabel pelamar
    $sql = "INSERT INTO pelamar (nama, posisi_dilamar, nilai_tes, video_resume) VALUES ('$nama', '$posisi', $nilai_tes, '$video_name')";
    if(mysqli_query($conn, $sql)) {
        $pelamar_id = mysqli_insert_id($conn);

        // Handle Multiple Files Upload (CV, Portofolio, Sertifikat)
        if(isset($_FILES['dokumen'])) {
            $files = $_FILES['dokumen'];
            for($i = 0; $i < count($files['name']); $i++) {
                if($files['error'][$i] == 0) {
                    $file_name = time() . '_' . $files['name'][$i];
                    move_uploaded_file($files['tmp_name'][$i], 'uploads/' . $file_name);
                    
                    // Tentukan tipe secara dinamis berdasarkan urutan/nama file
                    $tipe = 'Portofolio';
                    if($i == 0) $tipe = 'CV';
                    if($i == 2) $tipe = 'Sertifikat';

                    mysqli_query($conn, "INSERT INTO dokumen_pelamar (pelamar_id, nama_file, tipe_file) VALUES ($pelamar_id, '$file_name', '$tipe')");
                }
            }
        }
    }
    header("Location: dashboard.php");
}
?>