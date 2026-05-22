<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$canManage = isset($_SESSION['MEMBER']);

include_once 'koneksi.php';
include_once 'models/Level.php';

$obj = new Level();
$rs = $obj->index();
?>

<div class="container mt-4">
    <div class="row align-items-center mb-3">
        <div class="col">
            <h3 class="mb-0">Data Level</h3>
        </div>
        <?php if ($canManage) { ?>
            <div class="col-auto">
                <a href="index.php?hal=level_form" class="btn btn-primary">Tambah</a>
            </div>
        <?php } ?>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama</th>
                <th width="25%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($rs)) {
                $no = 1;
                foreach ($rs as $row) { ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td>
                            <a href="index.php?hal=level_detail&id=<?= $row['id'] ?>" class="btn btn-info btn-sm" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if ($canManage) { ?>
                                <a href="index.php?hal=level_form&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="controller/levelController.php" style="display:inline;">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <button type="submit" name="proses" value="hapus" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus data ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            <?php } ?>
                        </td>
                    </tr>
                <?php }
            } else { ?>
                <tr>
                    <td colspan="3" class="text-center">Data belum tersedia</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
