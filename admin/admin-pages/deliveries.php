


      <!-- ===== CONTENT AREA ===== -->
      <!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administration</title>
  <link rel="stylesheet" href="/SFIMS/admin/admin-css/admin-sidebar.css">
  <link rel="stylesheet" href="/SFIMS/admin/admin-css/admin-nav.css">
  <link rel="stylesheet" href="/SFIMS/admin/admin-css/deliveries.css">
</head>

<body>


<?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/admin/header-admin.php"); ?>
<div class="layout">


<?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/admin/admin-sidebar.php"); ?>
<div class="content">
<div class="main-layout">

<!-- Delivery Summary Cards -->
<div class="delivery-cards">
  <div class="d-card">
    <h5>Total Deliveries</h5>
    <h2>128</h2>
  </div>
  <div class="d-card pending">
    <h5>Pending</h5>
    <h2>34</h2>
  </div>
  <div class="d-card transit">
    <h5>On the Way</h5>
    <h2>56</h2>
  </div>
  <div class="d-card delivered">
    <h5>Delivered</h5>
    <h2>38</h2>
  </div>
</div>

<!-- Delivery Table -->
<div class="delivery-table-card">
  <h4>Delivery Status</h4>

  <table class="delivery-table">
    <thead>
      <tr>
        <th>Order ID</th>
        <th>Item</th>
        <th>Type</th>
        <th>Category</th>
        <th>Department</th>
        <th>Qty</th>
        <th>Status</th>
        <th>Expected Date</th>
      </tr>
    </thead>

    <tbody>
      <tr>
        <td>#ORD-1031</td>
        <td>Lecture Chairs</td>
        <td><span class="type facility">Facility</span></td>
        <td><span class="category faculty">Faculty</span></td>
        <td>Faculty Office</td>
        <td>30</td>
        <td><span class="status pending">Pending</span></td>
        <td>Feb 05, 2026</td>
      </tr>

      <tr>
        <td>#ORD-1032</td>
        <td>Ethernet Cables</td>
        <td><span class="type supply">Supply</span></td>
        <td><span class="category it">IT Supply</span></td>
        <td>CITCS</td>
        <td>50</td>
        <td><span class="status transit">On the Way</span></td>
        <td>Feb 03, 2026</td>
      </tr>

      <tr>
        <td>#ORD-1033</td>
        <td>Cleaning Chemicals</td>
        <td><span class="type supply">Supply</span></td>
        <td><span class="category cleaning">Cleaning Materials</span></td>
        <td>Maintenance</td>
        <td>20</td>
        <td><span class="status delivered">Delivered</span></td>
        <td>Jan 30, 2026</td>
      </tr>
    </tbody>
  </table>

</div>
</div>

  <script src="/SFIMS/supplies/supply-js/supply.js"></script>

</div>

    <script src="/SFIMS/admin/admin-js/admin.js"></script>
    <script src="/SFIMS/admin/admin-js/admin-nav.js"></script>

</body>

</html>

