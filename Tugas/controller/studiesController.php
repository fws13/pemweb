<?php
$redirect = '../index.php?hal=login';
include_once '../auth.php';
include_once '../koneksi.php';
include_once '../models/Studies.php';

$obj = new Studies();
$proses = $_POST['proses'] ?? '';

$nama = $_POST['nama'] ?? '';
$idlevel = $_POST['idlevel'] ?? '';
$keterangan = $_POST['keterangan'] ?? '';
$tahun_lulus = $_POST['tahun_lulus'] ?? '';
$foto_sekolah_lama = $_POST['foto_sekolah_lama'] ?? '';

function saveUploadedImage($fileFieldName, $targetDir)
{
    if (!isset($_FILES[$fileFieldName]) || empty($_FILES[$fileFieldName]['name'])) {
        return '';
    }

    $file = $_FILES[$fileFieldName];
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return '';
    }

    $maxBytes = 2 * 1024 * 1024; // 2MB
    if (!empty($file['size']) && $file['size'] > $maxBytes) {
        return '';
    }

    $originalName = $file['name'];
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowedExt, true)) {
        return '';
    }

    $base = pathinfo($originalName, PATHINFO_FILENAME);
    $base = preg_replace('/[^a-zA-Z0-9_-]/', '_', $base);
    if ($base === '' || $base === null) {
        $base = 'foto';
    }

    $newName = $base . '_' . date('Ymd_His') . '_' . random_int(1000, 9999) . '.' . $ext;
    $targetPath = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $newName;

    if (!is_dir($targetDir)) {
        @mkdir($targetDir, 0777, true);
    }

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        return '';
    }

    return $newName;
}

$uploadDir = __DIR__ . '/../img';
$foto_baru = saveUploadedImage('foto_sekolah', $uploadDir);
$foto_sekolah = !empty($foto_baru) ? $foto_baru : $foto_sekolah_lama;

switch ($proses) {
    case 'simpan':
        $obj->simpan([$nama, $idlevel, $keterangan, $tahun_lulus, $foto_sekolah]);
        break;
    case 'ubah':
        $id = $_POST['idx'] ?? '';
        if (!empty($id)) {
            $obj->ubah([$nama, $idlevel, $keterangan, $tahun_lulus, $foto_sekolah, $id]);
        }
        break;
    case 'hapus':
        $id = $_POST['id'] ?? '';
        if (!empty($id)) {
            $obj->hapus($id);
        }
        break;
}

header('Location: ../index.php?hal=studies_list');
exit;
