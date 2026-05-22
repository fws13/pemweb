<?php
session_start();
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Personal Home Page</title>
  <link href="css/bootstrap.min.css" rel="stylesheet" />
  <link href="css/app.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body>
  <?php
        include_once 'koneksi.php';
        include_once 'models/Jenis.php';
        include_once 'models/Produk.php';
        include_once 'models/Member.php';
        include_once 'models/Level.php';
        include_once 'models/Studies.php';
  ?>
  <div class="container-fluid">

    <div class="row g-0">
      <div class="col-12 p-0">
        <?php include_once 'header.php'; ?>
      </div>
    </div>

    <div class="row">
      <div class="col-12">
        <?php include_once 'menu.php'; ?>
      </div>
    </div>

    <div class="row">
      <div class="col-md-3 my-3">
        <?php include_once 'sidebar.php'; ?>
      </div>

      <div class="col-md-9 my-3">
        <?php include_once 'main.php'; ?>
      </div>
    </div>

    <div class="row">
      <div class="col-12">
        <?php include_once 'footer.php'; ?>
      </div>
    </div>

  </div>

  <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>
