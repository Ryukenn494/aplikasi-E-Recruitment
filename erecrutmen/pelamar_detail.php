<?php
require_once 'config/database.php';
$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM pelamar WHERE id = $id");
$data = mysqli_fetch_assoc($query);

// Ambil dokumen terikat
$dokumen_q = mysqli_query($conn, "SELECT * FROM dokumen_pelamar WHERE pelamar_id = $id");
?>

<form id="formUpdatePelamar" action="pelamar_update.php" method="POST">
    <input type="hidden" name="id" value="<?= $data['id']; ?>">
    <div class="modal-header">
        <h5 class="modal-title">Review Berkas: <?= $data['nama']; ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body">
        <div class="row">
            <div class="col-md-6">
                <h6>Video Perkenalan (Resume):</h6>
                <?php if($data['video_resume']): ?>
                    <video width="100%" controls class="rounded shadow-sm">
                        <source src="uploads/<?= $data['video_resume']; ?>" type="video/mp4">
                        Browser Anda tidak mendukung pemutaran video.
                    </video>
                <?php else: ?>
                    <p class="text-muted">Tidak mengunggah video.</p>
                <?php endif; ?>

                <h6 class="mt-3">Dokumen Terunggah:</h6>
                <ul>
                    <?php while($dok = mysqli_fetch_assoc($dokumen_q)): ?>
                        <li><a href="uploads/<?= $dok['nama_file']; ?>" target="_blank"><?= $dok['tipe_file']; ?> (Buka File)</a></li>
                    <?php endwhile; ?>
                </ul>
            </div>
            
            <div class="col-md-6">
                <div class="mb-2">
                    <label class="form-label">Status Seleksi</label>
                    <select name="status_seleksi" class="form-select bg-warning-subtle">
                        <option value="Review" <?= $data['status_seleksi']=='Review'?'selected':''; ?>>Review</option>
                        <option value="Wawancara" <?= $data['status_seleksi']=='Wawancara'?'selected':''; ?>>Wawancara</option>
                        <option value="Diterima" <?= $data['status_seleksi']=='Diterima'?'selected':''; ?>>Diterima</option>
                        <option value="Ditolak" <?= $data['status_seleksi']=='Ditolak'?'selected':''; ?>>Ditolak</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Nilai Interview / Tambahan</label>
                    <input type="number" name="nilai_tes" class="form-control" value="<?= $data['nilai_tes']; ?>">
                </div>
                <div class="mb-2">
                    <label class="form-label">Catatan Interviewer</label>
                    <textarea name="catatan" class="form-control" rows="3"><?= $data['catatan_wawancara']; ?></textarea>
                </div>
                
                <div class="mb-2">
                    <label class="form-label d-block">Tanda Tangan Pewawancara (Canvas)</label>
                    <?php if($data['ttd_interview']): ?>
                        <img src="<?= $data['ttd_interview']; ?>" width="200" class="border d-block mb-1">
                    <?php endif; ?>
                    <canvas id="signature-pad" width="350" height="120" class="rounded"></canvas>
                    <input type="hidden" name="ttd_image" id="ttd_input">
                    <button type="button" id="clear-signature" class="btn btn-sm btn-secondary mt-1">Hapus TTD</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Simpan Hasil Keputusan</button>
    </div>
</form>