<div class="content">
<div class="main-layout">


<!-- ===== MAIN CONTENT ===== -->
<main class="dashboard">
  
  <!-- Welcome Header -->
  <div class="welcome-section">
    <div class="welcome-text">
      <h1>Welcome back, <?= htmlspecialchars($_SESSION['fname']); ?>! 👋</h1>
      <p>Here's what's happening with your supplies and facilities today</p>
    </div>
    <div class="welcome-date">
      <i class="ri-calendar-line"></i>
      <span><?= date('l, F j, Y'); ?></span>
    </div>
  </div>

  <!-- Statistics Cards -->
  <div class="stats-grid">
    <div class="stat-card blue">
      <div class="stat-icon">
        <i class="ri-inbox-line"></i>
      </div>
      <div class="stat-details">
        <h3>245</h3>
        <p>Total Supplies</p>
        <span class="stat-change positive">+12% this month</span>
      </div>
    </div>

    <div class="stat-card orange">
      <div class="stat-icon">
        <i class="ri-file-text-line"></i>
      </div>
      <div class="stat-details">
        <h3>12</h3>
        <p>Pending Reports</p>
        <span class="stat-change negative">3 urgent</span>
      </div>
    </div>

    <div class="stat-card purple">
      <div class="stat-icon">
        <i class="ri-shopping-cart-line"></i>
      </div>
      <div class="stat-details">
        <h3>8</h3>
        <p>Active Requests</p>
        <span class="stat-change neutral">2 approved</span>
      </div>
    </div>
  </div>

  <!-- Quick Actions & Recent Activity -->
  <div class="content-grid">
    
    <!-- Quick Actions -->
    <div class="card quick-actions">
      <div class="card-header">
        <h2>⚡ Quick Actions</h2>
      </div>
      <div class="action-buttons">
        <a href="/SFIMS/supplies/emp-sup.php" class="action-btn">
          <i class="ri-add-circle-line"></i>
          <span>Request Supply</span>
        </a>
        <a href="/SFIMS/reports/reports-emp.php" class="action-btn">
          <i class="ri-file-add-line"></i>
          <span>Submit Report</span>
        </a>
        <a href="/SFIMS/employee/employee-pages/em-facility.php" class="action-btn">
          <i class="ri-calendar-check-line"></i>
          <span>Book Facility</span>
        </a>
        <a href="#" class="action-btn">
          <i class="ri-history-line"></i>
          <span>View History</span>
        </a>
      </div>
    </div>

    <!-- Recent Activity -->
    <div class="card recent-activity">
      <div class="card-header">
        <h2>📋 Recent Activity</h2>
        <a href="#" class="view-all">View All</a>
      </div>
      <div class="activity-list">
        <div class="activity-item">
          <div class="activity-icon approved">
            <i class="ri-check-line"></i>
          </div>
          <div class="activity-details">
            <p class="activity-title">Supply Request Approved</p>
            <p class="activity-desc">50 units of paper - CITCS Department</p>
            <span class="activity-time">2 hours ago</span>
          </div>
        </div>

        <div class="activity-item">
          <div class="activity-icon pending">
            <i class="ri-time-line"></i>
          </div>
          <div class="activity-details">
            <p class="activity-title">Facility Booking Pending</p>
            <p class="activity-desc">Conference Room A - Tomorrow 2PM</p>
            <span class="activity-time">5 hours ago</span>
          </div>
        </div>

        <div class="activity-item">
          <div class="activity-icon report">
            <i class="ri-file-text-line"></i>
          </div>
          <div class="activity-details">
            <p class="activity-title">Damage Report Submitted</p>
            <p class="activity-desc">Broken chair - Room 301</p>
            <span class="activity-time">1 day ago</span>
          </div>
        </div>

        <div class="activity-item">
          <div class="activity-icon delivered">
            <i class="ri-truck-line"></i>
          </div>
          <div class="activity-details">
            <p class="activity-title">Supply Delivered</p>
            <p class="activity-desc">30 markers received</p>
            <span class="activity-time">2 days ago</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Pending Requests & Low Stock Alerts -->
  <div class="content-grid-2">
    
    <!-- Pending Requests -->
    <div class="card pending-requests">
      <div class="card-header">
        <h2>⏳ Pending Requests</h2>
        <span class="badge">8</span>
      </div>
      <div class="request-list">
        <div class="request-item">
          <div class="request-info">
            <h4>Office Supplies</h4>
            <p>Pens, Paper, Folders</p>
          </div>
          <div class="request-meta">
            <span class="request-qty">Qty: 120</span>
            <span class="request-status pending">Pending</span>
          </div>
        </div>

        <div class="request-item">
          <div class="request-info">
            <h4>IT Equipment</h4>
            <p>HDMI Cables, Adapters</p>
          </div>
          <div class="request-meta">
            <span class="request-qty">Qty: 15</span>
            <span class="request-status approved">Approved</span>
          </div>
        </div>

        <div class="request-item">
          <div class="request-info">
            <h4>Cleaning Supplies</h4>
            <p>Disinfectant, Mops</p>
          </div>
          <div class="request-meta">
            <span class="request-qty">Qty: 40</span>
            <span class="request-status pending">Pending</span>
          </div>
        </div>
      </div>
      <a href="#" class="card-footer-link">View All Requests →</a>
    </div>

    <!-- Low Stock Alerts -->
    <div class="card low-stock">
      <div class="card-header">
        <h2>⚠️ Low Stock Alerts</h2>
        <span class="badge alert">5</span>
      </div>
      <div class="stock-list">
        <div class="stock-item urgent">
          <div class="stock-info">
            <h4>Whiteboard Markers</h4>
            <p>Only 5 units left</p>
          </div>
          <div class="stock-level">
            <div class="progress-bar">
              <div class="progress" style="width: 10%;"></div>
            </div>
            <span class="stock-percentage">10%</span>
          </div>
        </div>

        <div class="stock-item warning">
          <div class="stock-info">
            <h4>A4 Bond Paper</h4>
            <p>15 reams remaining</p>
          </div>
          <div class="stock-level">
            <div class="progress-bar">
              <div class="progress" style="width: 25%;"></div>
            </div>
            <span class="stock-percentage">25%</span>
          </div>
        </div>

        <div class="stock-item warning">
          <div class="stock-info">
            <h4>Stapler</h4>
            <p>8 pieces left</p>
          </div>
          <div class="stock-level">
            <div class="progress-bar">
              <div class="progress" style="width: 20%;"></div>
            </div>
            <span class="stock-percentage">20%</span>
          </div>
        </div>
      </div>
      <a href="#" class="card-footer-link">View All Stock →</a>
    </div>
  </div>



</main>
</div>
</div>


  </div>
  </div>

</body>
</html>