<?php
require_once 'config/database.php';
if (!isset($_SESSION['login'])) { header("Location: index.php"); exit; }

// Ambil data untuk filter dropdown
$posisi_q = mysqli_query($conn, "SELECT DISTINCT posisi_dilamar FROM pelamar");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard E-Recruitment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <style>
        /* Animasi Transisi Status */
        .status-badge { transition: all 0.5s ease-in-out; }
        .bg-diterima { background-color: #198754 !important; transform: scale(1.05); }
        .bg-ditolak { background-color: #dc3545 !important; }
        .bg-wawancara { background-color: #ffc107 !important; color: #000; }
        .bg-review { background-color: #0dcaf0 !important; }
        #signature-pad { border: 1px solid #ccc; background-color: #f8f9fa; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand">E-Recruitment - Hello, <?= $_SESSION['user']; ?></span>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </nav>

    <div class="container mt-4">
        <div class="row mb-3">
            <div class="col-md-4">
                <select id="filterPosisi" class="form-select">
                    <option value="">-- Semua Posisi --</option>
                    <?php if($posisi_q): ?>
                        <?php while($p = mysqli_fetch_assoc($posisi_q)): ?>
                            <option value="<?= $p['posisi_dilamar']; ?>"><?= $p['posisi_dilamar']; ?></option>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-md-8 text-end">
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Pelamar</button>
            </div>
        </div>

        <div class="card shadow p-3">
            <table id="tabelPelamar" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Posisi</th>
                        <th>Nilai Tes</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM pelamar ORDER BY nilai_tes DESC");
                    if($query):
                        while($row = mysqli_fetch_assoc($query)):
                            $badge_class = 'bg-review';
                            if($row['status_seleksi'] == 'Wawancara') $badge_class = 'bg-wawancara';
                            if($row['status_seleksi'] == 'Diterima') $badge_class = 'bg-diterima';
                            if($row['status_seleksi'] == 'Ditolak') $badge_class = 'bg-ditolak';
                    ?>
                    <tr>
                        <td><?= $row['nama']; ?></td>
                        <td><?= $row['posisi_dilamar']; ?></td>
                        <td><strong><?= $row['nilai_tes']; ?></strong></td>
                        <td><span class="badge status-badge <?= $badge_class; ?>"><?= $row['status_seleksi']; ?></span></td>
                        <td>
                            <button class="btn btn-primary btn-sm btn-detail" data-id="<?= $row['id']; ?>">Detail / Review</button>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    endif;
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="pelamar_add.php" method="POST" enctype="multipart/form-data" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Input Data Pelamar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2"><label>Nama Pelamar</label><input type="text" name="nama" class="form-control" required></div>
                    <div class="mb-2"><label>Posisi Dilamar</label><input type="text" name="posisi" class="form-control" required placeholder="Contoh: Web Developer"></div>
                    <div class="mb-2"><label>Nilai Tes Awal</label><input type="number" name="nilai_tes" class="form-control" value="0"></div>
                    <div class="mb-2"><label>Upload Dokumen (CV, Portofolio, Sertifikat sekaligus)</label><input type="file" name="dokumen[]" class="form-control" multiple required></div>
                    <div class="mb-2"><label>Upload Video Resume (MP4)</label><input type="file" name="video" class="form-control" accept="video/mp4"></div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div id="contentDetail" class="modal-content">
                </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

    <script>
        $(document).ready(function() {
            // Inisialisasi DataTable
            var table = $('#tabelPelamar').DataTable({
                dom: 'Bfrtip',
                buttons: ['excel', 'copy'],
                order: [[2, 'desc']]
            });

            // Filter Berdasarkan Posisi
            $('#filterPosisi').on('change', function() {
                table.column(1).search(this.value).draw();
            });

            // Trigger Modal Detail via AJAX
            $(document).on('click', '.btn-detail', function() {
                var id = $(this).data('id');
                $.ajax({
                    url: 'pelamar_detail.php',
                    type: 'GET',
                    data: { id: id },
                    success: function(response) {
                        $('#contentDetail').html(response);
                        $('#modalDetail').modal('show');
                        initSignature();
                    }
                });
            });
        });

        function initSignature() {
            var canvas = document.getElementById('signature-pad');
            if (canvas) {
                var signaturePad = new SignaturePad(canvas);
                
                $('#clear-signature').on('click', function() {
                    signaturePad.clear();
                });

                $('#formUpdatePelamar').on('submit', function() {
                    if (!signaturePad.isEmpty()) {
                        var dataURL = signaturePad.toDataURL();
                        $('#ttd_input').val(dataURL);
                    }
                });
            }
        }
    </script>
</body>
</html>