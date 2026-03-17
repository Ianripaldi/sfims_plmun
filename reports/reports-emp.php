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
  <title>Reports</title>
  <link rel="stylesheet" href="/SFIMS/emp.cssfile/emp-nav.css">
  <link rel="stylesheet" href="/SFIMS/emp.cssfile/emp-side.css">
  <link rel="stylesheet" href="/SFIMS/reports/report-css/report-emp.css">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css" rel="stylesheet"/>
</head>
<body>

<?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/employee/emp-nav.php"); ?>

<div class="layout">
  <?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/employee/emp-side.php"); ?>
  <?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/reports/emp-rep.php"); ?>
  </div>

  <script src="/SFIMS/supplies/supply-js/emp-supp.js"></script>
  <script src="/SFIMS/reports/report-js/report.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="/SFIMS/employee/employee-js/employee.js"></script>



</body>

</html>





