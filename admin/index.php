<?php include('inc/header.php'); ?>

        <!-- Stats Cards -->
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-card-content">
                    <div class="stat-icon primary">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-value">$12,345</div>
                    <div class="stat-label">Total Revenue</div>
                    <span class="stat-change positive"><i class="fas fa-arrow-up"></i> 12.5%</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-card-content">
                    <div class="stat-icon success">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-value">1,234</div>
                    <div class="stat-label">Total Orders</div>
                    <span class="stat-change positive"><i class="fas fa-arrow-up"></i> 8.3%</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-card-content">
                    <div class="stat-icon info">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-value">856</div>
                    <div class="stat-label">Total Customers</div>
                    <span class="stat-change positive"><i class="fas fa-arrow-up"></i> 15.2%</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-card-content">
                    <div class="stat-icon danger">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-value">42</div>
                    <div class="stat-label">Today's Bookings</div>
                    <span class="stat-change negative"><i class="fas fa-arrow-down"></i> 3.1%</span>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="chart-container">
            <div class="content-card">
                <div class="card-header-custom">
                    <h5>Revenue Overview</h5>
                    <select class="btn-primary-custom" style="padding: 8px 15px;">
                        <option>Last 7 Days</option>
                        <option>Last 30 Days</option>
                        <option>Last 3 Months</option>
                    </select>
                </div>
                <div class="chart-placeholder">
                    <i class="fas fa-chart-line" style="font-size: 48px; opacity: 0.3;"></i>
                </div>
            </div>

            <div class="content-card">
                <div class="card-header-custom">
                    <h5>Popular Items</h5>
                </div>
                <div class="chart-placeholder" style="height: 300px;">
                    <i class="fas fa-chart-pie" style="font-size: 48px; opacity: 0.3;"></i>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="content-card">
            <div class="card-header-custom">
                <h5>Recent Orders</h5>
                <button class="btn-primary-custom">View All</button>
            </div>
            <div style="overflow-x: auto;">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#ORD-1234</td>
                            <td>John Doe</td>
                            <td>2x Burger, 1x Pizza</td>
                            <td>$42.00</td>
                            <td><span class="badge-custom badge-success">Delivered</span></td>
                            <td>2026-01-22</td>
                            <td>
                                <button class="action-btn"><i class="fas fa-eye"></i></button>
                                <button class="action-btn"><i class="fas fa-edit"></i></button>
                                <button class="action-btn"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#ORD-1235</td>
                            <td>Jane Smith</td>
                            <td>1x Pasta, 2x Fries</td>
                            <td>$28.00</td>
                            <td><span class="badge-custom badge-warning">Processing</span></td>
                            <td>2026-01-22</td>
                            <td>
                                <button class="action-btn"><i class="fas fa-eye"></i></button>
                                <button class="action-btn"><i class="fas fa-edit"></i></button>
                                <button class="action-btn"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#ORD-1236</td>
                            <td>Mike Johnson</td>
                            <td>3x Pizza, 1x Burger</td>
                            <td>$56.00</td>
                            <td><span class="badge-custom badge-info">Preparing</span></td>
                            <td>2026-01-22</td>
                            <td>
                                <button class="action-btn"><i class="fas fa-eye"></i></button>
                                <button class="action-btn"><i class="fas fa-edit"></i></button>
                                <button class="action-btn"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#ORD-1237</td>
                            <td>Sarah Wilson</td>
                            <td>1x Burger, 1x Pasta</td>
                            <td>$33.00</td>
                            <td><span class="badge-custom badge-danger">Cancelled</span></td>
                            <td>2026-01-22</td>
                            <td>
                                <button class="action-btn"><i class="fas fa-eye"></i></button>
                                <button class="action-btn"><i class="fas fa-edit"></i></button>
                                <button class="action-btn"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#ORD-1238</td>
                            <td>David Brown</td>
                            <td>2x Pizza, 3x Fries</td>
                            <td>$64.00</td>
                            <td><span class="badge-custom badge-success">Delivered</span></td>
                            <td>2026-01-21</td>
                            <td>
                                <button class="action-btn"><i class="fas fa-eye"></i></button>
                                <button class="action-btn"><i class="fas fa-edit"></i></button>
                                <button class="action-btn"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Today's Bookings -->
        <div class="content-card">
            <div class="card-header-custom">
                <h5>Today's Table Bookings</h5>
                <button class="btn-primary-custom">Add Booking</button>
            </div>
            <div style="overflow-x: auto;">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Customer Name</th>
                            <th>Phone</th>
                            <th>Persons</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#BK-101</td>
                            <td>Emma Watson</td>
                            <td>+1 234 567 8900</td>
                            <td>4</td>
                            <td>07:00 PM</td>
                            <td><span class="badge-custom badge-success">Confirmed</span></td>
                            <td>
                                <button class="action-btn"><i class="fas fa-check"></i></button>
                                <button class="action-btn"><i class="fas fa-times"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#BK-102</td>
                            <td>Robert Lee</td>
                            <td>+1 234 567 8901</td>
                            <td>2</td>
                            <td>08:00 PM</td>
                            <td><span class="badge-custom badge-warning">Pending</span></td>
                            <td>
                                <button class="action-btn"><i class="fas fa-check"></i></button>
                                <button class="action-btn"><i class="fas fa-times"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#BK-103</td>
                            <td>Lisa Anderson</td>
                            <td>+1 234 567 8902</td>
                            <td>5</td>
                            <td>08:30 PM</td>
                            <td><span class="badge-custom badge-success">Confirmed</span></td>
                            <td>
                                <button class="action-btn"><i class="fas fa-check"></i></button>
                                <button class="action-btn"><i class="fas fa-times"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>