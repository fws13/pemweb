<?php
include_once 'auth.php';

$id = $_GET['id'] ?? null;
$obj = new Level();
$row = !empty($id) ? $obj->getLevel($id) : [];

function valLevel($row, $key)
{
    return isset($row[$key]) ? $row[$key] : '';
}
?>

<div class="container px-5 my-5">
    <h3>Form Level</h3>
    <form method="POST" action="controller/levelController.php">
        <div class="form-floating mb-3">
            <input class="form-control" name="nama" value="<?= valLevel($row, 'nama') ?>" type="text" placeholder="Nama Level" required>
            <label>Nama Level</label>
        </div>

        <div class="text-center">
            <?php if (empty($id)) { ?>
                <button class="btn btn-primary" name="proses" value="simpan">Simpan</button>
            <?php } else { ?>
                <button class="btn btn-success" name="proses" value="ubah">Ubah</button>
                <input type="hidden" name="idx" value="<?= $id ?>">
            <?php } ?>

            <a href="index.php?hal=level_list" class="btn btn-info">Kembali</a>
        </div>
    </form>
</div>
