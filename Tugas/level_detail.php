<?php
include_once 'koneksi.php';
include_once 'models/Level.php';

$id = $_GET['id'] ?? null;
if (empty($id)) {
    header('Location: index.php?hal=level_list');
    exit;
}

$model = new Level();
$rs = $model->getLevel($id);
?>

<div class="card mb-3">
    <div class="card-body">
        <h5 class="card-title">Detail Level</h5>
        <p class="card-text">
            <strong>ID:</strong> <?= htmlspecialchars($rs['id'] ?? '') ?><br />
            <strong>Nama:</strong> <?= htmlspecialchars($rs['nama'] ?? '') ?>
        </p>
        <a href="index.php?hal=level_list" class="btn btn-primary">Kembali</a>
    </div>
</div>
