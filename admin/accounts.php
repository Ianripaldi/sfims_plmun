
<?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
  <div class="alert success">
    ✅ Item successfully added!
  </div>
<?php endif; ?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administration/Accounts</title>
  <link rel="stylesheet" href="/SFIMS/admin/admin-css/admin-sidebar.css">
  <link rel="stylesheet" href="/SFIMS/admin/admin-css/admin-nav.css">
  <link rel="stylesheet" href="/SFIMS/accounts/accounts-css/accounts.css">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css" rel="stylesheet"/>
</head>
<body>

<?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/admin/header-admin.php"); ?>

<div class="layout">
  <?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/admin/admin-sidebar.php"); ?>
  <?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/accounts/accounts.main.php"); ?>
  </div>

  <script src="/SFIMS/admin/admin-js/admin-nav.js"></script>
  <script src="/SFIMS/reports/report-js/report.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="/SFIMS/employee/employee-js/employee.js"></script>
<script src="/SFIMS/accounts/js/accounts.js"></script>

</body>

</html>





