<?php
include_once 'koneksi.php';
include_once 'models/Studies.php';

$id = $_GET['id'] ?? null;
if (empty($id)) {
    header('Location: index.php?hal=studies_list');
    exit;
}

$model = new Studies();
$rs = $model->getStudies($id);
$foto = !empty($rs['foto_sekolah']) ? $rs['foto_sekolah'] : 'noimage.png';
?>

<div class="card mb-3">
    <div class="row g-0">
        <div class="col-md-4">
            <img src="img/<?= htmlspecialchars($foto) ?>" class="img-fluid rounded-start studies-photo-detail" alt="Foto Sekolah" />
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($rs['nama'] ?? '') ?></h5>
                <p class="card-text">
                    <strong>Level:</strong> <?= htmlspecialchars($rs['level_nama'] ?? '') ?><br />
                    <strong>Tahun Lulus:</strong> <?= htmlspecialchars($rs['tahun_lulus'] ?? '') ?><br />
                    <strong>Keterangan:</strong><br />
                    <?= nl2br(htmlspecialchars($rs['keterangan'] ?? '')) ?>
                </p>
                <a href="index.php?hal=studies_list" class="btn btn-primary">Kembali</a>
            </div>
        </div>
    </div>
</div>
