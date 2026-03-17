<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administration</title>
  <link rel="stylesheet" href="/SFIMS/admin/admin-css/admin-sidebar.css">
  <link rel="stylesheet" href="/SFIMS/admin/admin-css/admin-nav.css">
  <link rel="stylesheet" href="/SFIMS/stock-stats/ss-css/ss-admin.css">
</head>
<body>

<?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/admin/header-admin.php"); ?>

<div class="layout">
  <?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/admin/admin-sidebar.php"); ?>
  <?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/stock-stats/ss-admin.php"); ?>


 </div>


<script src="/SFIMS/supplies/supply-js/supply.js"></script>
<script src="/SFIMS/admin/admin-js/admin.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="/SFIMS/admin/admin-js/admin-nav.js"></script>

</body>
</html>