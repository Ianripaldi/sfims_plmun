<div class="content">
    <div class="main-layout">

      <div class="stock-container">

        <h2 class="page-title">Stock Dashboard</h2>

        <!-- Summary Cards -->
        <div class="stock-cards">
          <div class="s-card">
            <h5>Total Items</h5>
            <h2 id="totalItems">0</h2>
          </div>

          <div class="s-card warning">
            <h5>Low Stock Items</h5>
            <h2 id="lowStockCount">0</h2>
          </div>

          <div class="s-card info">
            <h5>Facilities Stock</h5>
            <h2 id="facilityStock">0</h2>
          </div>

          <div class="s-card success">
            <h5>Supplies Stock</h5>
            <h2 id="supplyStock">0</h2>
          </div>
        </div>

        <!-- Charts -->
        <div class="stock-charts">
          <div class="stock-chart-card">
            <canvas id="categoryStockChart"></canvas>
          </div>

          <div class="stock-chart-card">
            <canvas id="deptStockChart"></canvas>
          </div>
        </div>

        <!-- Low Stock Table -->
        <div class="stock-table-card">
          <h4>Low Stock Details</h4>

          <table class="stock-table">
            <thead>
              <tr>
                <th>Item</th>
                <th>Category</th>
                <th>Qty</th>
                <th>Min</th>
              </tr>
            </thead>
            <tbody id="lowStockTable"></tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>