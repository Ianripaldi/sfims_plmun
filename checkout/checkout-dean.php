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
  <title>Supply</title>
  <link rel="stylesheet" href="/SFIMS/dean/dean-css/dean-side.css">
  <link rel="stylesheet" href="/SFIMS/dean/dean-css/dean-nav.css">
  <link rel="stylesheet" href="/SFIMS/checkout/checkout-css/checkout-d.css">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css" rel="stylesheet"/>
</head>
<body>

<?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/dean/dean-nav.php"); ?>
<div class="layout">


<?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/dean/dean-side.php"); ?>
  <?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/checkout/checkout-d.php"); ?>

  </div>

  <script src="/SFIMS/supplies/supply-js/emp-supp.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="/SFIMS/supplies/supply.js"></script>
  <script src="/SFIMS/checkout/checkout-js/checkout.js"></script>

</body>

</html>
