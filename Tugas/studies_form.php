<?php
include_once 'auth.php';

$id = $_GET['id'] ?? null;

$obj_level = new Level();
$rs_level = $obj_level->index();

$obj = new Studies();
$row = !empty($id) ? $obj->getStudies($id) : [];

function valStudies($row, $key)
{
    return isset($row[$key]) ? $row[$key] : '';
}
?>

<div class="container px-5 my-5">
    <h3>Form Studies</h3>
    <form method="POST" action="controller/studiesController.php" enctype="multipart/form-data">
        <div class="form-floating mb-3">
            <input class="form-control" name="nama" value="<?= valStudies($row, 'nama') ?>" type="text" placeholder="Nama" required>
            <label>Nama</label>
        </div>

        <div class="form-floating mb-3">
            <select class="form-select" name="idlevel" required>
                <option value="">-- Pilih Level --</option>
                <?php foreach ($rs_level as $lv) {
                    $sel = (valStudies($row, 'idlevel') == $lv['id']) ? 'selected' : '';
                ?>
                    <option value="<?= $lv['id'] ?>" <?= $sel ?>><?= htmlspecialchars($lv['nama']) ?></option>
                <?php } ?>
            </select>
            <label>Level</label>
        </div>

        <div class="form-floating mb-3">
            <textarea class="form-control" name="keterangan" placeholder="Keterangan" style="height: 120px"><?= htmlspecialchars(valStudies($row, 'keterangan')) ?></textarea>
            <label>Keterangan</label>
        </div>

        <div class="form-floating mb-3">
            <input class="form-control" name="tahun_lulus" value="<?= valStudies($row, 'tahun_lulus') ?>" type="number" placeholder="Tahun Lulus" min="1900" max="2100">
            <label>Tahun Lulus</label>
        </div>

        <?php
        $foto_lama = valStudies($row, 'foto_sekolah');
        $foto_preview = !empty($foto_lama) ? $foto_lama : 'noimage.png';
        ?>

        <?php if (!empty($id)) { ?>
            <div class="mb-2">
                <div class="small text-body-secondary">Foto saat ini:</div>
                <img src="img/<?= htmlspecialchars($foto_preview) ?>" class="img-thumbnail studies-photo-preview" alt="Foto Sekolah">
            </div>
        <?php } ?>

        <div class="mb-3">
            <label class="form-label">Foto Sekolah</label>
            <input class="form-control" name="foto_sekolah" type="file" accept="image/png,image/jpeg,image/webp">
            <div class="form-text">Format: JPG/PNG/WEBP. Jika tidak diisi saat edit, foto lama tetap.</div>
            <input type="hidden" name="foto_sekolah_lama" value="<?= htmlspecialchars($foto_lama) ?>">
        </div>

        <div class="text-center">
            <?php if (empty($id)) { ?>
                <button class="btn btn-primary" name="proses" value="simpan">Simpan</button>
            <?php } else { ?>
                <button class="btn btn-success" name="proses" value="ubah">Ubah</button>
                <input type="hidden" name="idx" value="<?= $id ?>">
            <?php } ?>

            <a href="index.php?hal=studies_list" class="btn btn-info">Kembali</a>
        </div>
    </form>
</div>
