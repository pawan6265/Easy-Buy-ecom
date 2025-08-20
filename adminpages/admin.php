<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Admin Dashboard</title>
      <link rel="stylesheet" href="../styling/style.css">
    <link rel="stylesheet" href="../styling/footerstyle.css">
    <link rel="stylesheet" href="../styling/headerstyle.css">
    <link rel="stylesheet" href="../styling/adminstyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
</head>
<style>

    
 :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --warning: #f72585;
            --dark: #212529;
            --light: #f8f9fa;
            --gray: #6c757d;
            --border: #dee2e6;
            --sidebar-width: 260px;
            --header-height: 70px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f0f2f5;
            color: var(--dark);
            overflow-x: hidden;
        }

        /* Layout */
        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary), var(--secondary));
            color: white;
            height: 100vh;
            position: fixed;
            transition: all 0.3s;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            z-index: 100;
        }

        .logo {
            padding: 20px 15px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo img {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            margin-right: 10px;
        }

        .logo h2 {
            font-size: 1.3rem;
            font-weight: 600;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-item {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .menu-item:hover, .menu-item.active {
            background: rgba(255, 255, 255, 0.1);
            border-left: 3px solid white;
        }

        .menu-item i {
            margin-right: 12px;
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 20px;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .search-bar {
            position: relative;
            width: 40%;
        }

        .search-bar input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            border-radius: 30px;
            border: 1px solid var(--border);
            background: #f8f9fa;
            transition: all 0.3s;
        }

        .search-bar input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .search-bar i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification {
            position: relative;
            cursor: pointer;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--warning);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .user-profile span {
            font-weight: 500;
        }

        /* Dashboard Widgets */
        .dashboard-widgets {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .widget {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .widget:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .widget-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .widget-title {
            font-size: 1rem;
            color: var(--gray);
            font-weight: 500;
        }

        .widget-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .icon-sales {
            background: rgba(76, 201, 240, 0.2);
            color: var(--success);
        }

        .icon-orders {
            background: rgba(247, 37, 133, 0.2);
            color: var(--warning);
        }

        .icon-users {
            background: rgba(67, 97, 238, 0.2);
            color: var(--primary);
        }

        .icon-revenue {
            background: rgba(63, 55, 201, 0.2);
            color: var(--secondary);
        }

        .widget-value {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .widget-change {
            font-size: 0.9rem;
            display: flex;
            align-items: center;
        }

        .change-positive {
            color: #28a745;
        }

        .change-negative {
            color: #dc3545;
        }

        /* Charts and Tables */
        .charts-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-card, .recent-orders {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .card-actions {
            display: flex;
            gap: 10px;
        }

        .card-actions button {
            background: #f8f9fa;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .card-actions button:hover {
            background: #e9ecef;
        }

        .chart-container {
            height: 300px;
            position: relative;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 12px 15px;
            color: var(--gray);
            font-weight: 500;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--border);
        }

        tr:last-child td {
            border-bottom: none;
        }

        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .status-completed {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }

        .status-processing {
            background: rgba(0, 123, 255, 0.1);
            color: #007bff;
        }

        .status-cancelled {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .charts-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            
            .sidebar .logo h2, .menu-item span {
                display: none;
            }
            
            .main-content {
                margin-left: 70px;
            }
            
            .logo {
                justify-content: center;
                padding: 20px 0;
            }
            
            .logo img {
                margin-right: 0;
            }
            
            .menu-item {
                justify-content: center;
                padding: 15px 0;
            }
            
            .menu-item i {
                margin-right: 0;
                font-size: 1.3rem;
            }
            
            .search-bar {
                width: 60%;
            }
        }

        @media (max-width: 576px) {
            .header {
                flex-direction: column;
                gap: 15px;
                padding: 15px;
            }
            
            .search-bar {
                width: 100%;
            }
            
            .dashboard-widgets {
                grid-template-columns: 1fr;
            }
            
            .user-profile span {
                display: none;
            }
        }
</style>
<body>

   <?php
include '../common/connection.php';
?>

    <div class="app-container">
        <!-- Sidebar -->
       <div class="sidebar">
    <div class="logo">
        <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MCIgaGVpZ2h0PSI0MCIgdmlld0JveD0iMCAwIDI0IDI0IiBmaWxsPSJub25lIiBzdHJva2U9IndoaXRlIiBzdHJva2Utd2lkdGg9IjIiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCI+CiAgPHBhdGggZD0iTTMgM2g3djdoLTV6Ii8+CiAgPHBhdGggZD0iTTE0IDNoN3Y3aC01eiIvPgogIDxwYXRoIGQ9Ik0zIDE0aDd2N2gtNXoiLz4KICA8cGF0aCBkPSJNMTQgMTRoN3Y3aC01eiIvPgo8L3N2Zz4=" alt="Logo">
        <h2>EasyBUY Admin</h2>
    </div>
    <div class="sidebar-menu">
        <a href="admin.php" class="menu-item active" style="text-decoration:none; color:inherit;">
        <i class="fas fa-home"></i>
        <span>Dashboard</span>
    </a>
    <a href="view_product.php" class="menu-item" style="text-decoration:none; color:inherit;">
        <i class="fas fa-shopping-bag"></i>
        <span>Products</span>
    </a>
    <a href="orders.php" class="menu-item" style="text-decoration:none; color:inherit;">
        <i class="fas fa-shopping-cart"></i>
        <span>Orders</span>
    </a>
    <a href="customers.php" class="menu-item" style="text-decoration:none; color:inherit;">
        <i class="fas fa-users"></i>
        <span>Customers</span>
    </a>
    <a href="contact_details.php" class="menu-item" style="text-decoration:none; color:inherit;">
        <i class="fas fa-chart-line"></i>
        <span>Contact Details</span>
    </a>
    <a href="add_product.php" class="menu-item" style="text-decoration:none; color:inherit;">
        <i class="fas fa-tags"></i>
        <span>Add Products</span>
    </a>
    </div>
</div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search...">
                </div>
                <div class="header-actions">
                    <div class="notification">
                        <i class="far fa-bell"></i>
                        <div class="notification-badge">3</div>
                    </div>
                    <div class="notification">
                        <i class="far fa-envelope"></i>
                        <div class="notification-badge">7</div>
                    </div>
                    <div class="user-profile">
                        <img src="https://randomuser.me/api/portraits/men/41.jpg" alt="Admin">
                        <span>John Doe</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>

            <!-- Dashboard Widgets -->
            <div class="dashboard-widgets">
                <div class="widget">
                    <div class="widget-header">
                        <div class="widget-title">Total Sales</div>
                        <div class="widget-icon icon-sales">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                    </div>
                    <div class="widget-value">$24,580</div>
                    <div class="widget-change change-positive">
                        <i class="fas fa-arrow-up"></i> 12.5% from last month
                    </div>
                </div>
                <div class="widget">
                    <div class="widget-header">
                        <div class="widget-title">Orders</div>
                        <div class="widget-icon icon-orders">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                    <div class="widget-value">1,246</div>
                    <div class="widget-change change-positive">
                        <i class="fas fa-arrow-up"></i> 8.3% from last month
                    </div>
                </div>
                <div class="widget">
                    <div class="widget-header">
                        <div class="widget-title">Customers</div>
                        <div class="widget-icon icon-users">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div class="widget-value">8,520</div>
                    <div class="widget-change change-positive">
                        <i class="fas fa-arrow-up"></i> 5.2% from last month
                    </div>
                </div>
                <div class="widget">
                    <div class="widget-header">
                        <div class="widget-title">Revenue</div>
                        <div class="widget-icon icon-revenue">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                    </div>
                    <div class="widget-value">$56,320</div>
                    <div class="widget-change change-positive">
                        <i class="fas fa-arrow-up"></i> 15.8% from last month
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <!-- <div class="charts-container">
                <div class="chart-card">
                    <div class="card-header">
                        <div class="card-title">Sales Overview</div>
                        <div class="card-actions">
                            <button>Month</button>
                            <button>Quarter</button>
                            <button>Year</button>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
                <div class="chart-card">
                    <div class="card-header">
                        <div class="card-title">Traffic Sources</div>
                    </div>
                    <div class="chart-container">
                        <canvas id="trafficChart"></canvas>
                    </div>
                </div>
            </div> -->

            <!-- Recent Orders -->
            <!-- <div class="recent-orders">
                <div class="card-header">
                    <div class="card-title">Recent Orders</div>
                    <div class="card-actions">
                        <button>View All</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#ORD-001</td>
                                <td>Sarah Johnson</td>
                                <td>Jun 15, 2023</td>
                                <td>$128.50</td>
                                <td><span class="status status-completed">Completed</span></td>
                                <td><button class="view-btn">View</button></td>
                            </tr>
                            <tr>
                                <td>#ORD-002</td>
                                <td>Michael Smith</td>
                                <td>Jun 14, 2023</td>
                                <td>$245.99</td>
                                <td><span class="status status-pending">Pending</span></td>
                                <td><button class="view-btn">View</button></td>
                            </tr>
                            <tr>
                                <td>#ORD-003</td>
                                <td>Emma Davis</td>
                                <td>Jun 14, 2023</td>
                                <td>$89.75</td>
                                <td><span class="status status-processing">Processing</span></td>
                                <td><button class="view-btn">View</button></td>
                            </tr>
                            <tr>
                                <td>#ORD-004</td>
                                <td>David Wilson</td>
                                <td>Jun 13, 2023</td>
                                <td>$320.00</td>
                                <td><span class="status status-completed">Completed</span></td>
                                <td><button class="view-btn">View</button></td>
                            </tr>
                            <tr>
                                <td>#ORD-005</td>
                                <td>Jennifer Brown</td>
                                <td>Jun 12, 2023</td>
                                <td>$152.30</td>
                                <td><span class="status status-cancelled">Cancelled</span></td>
                                <td><button class="view-btn">View</button></td>
                            </tr>
                        </tbody>
                    </table> -->
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize charts
        document.addEventListener('DOMContentLoaded', function() {
            // Sales Chart
            const salesCtx = document.getElementById('salesChart').getContext('2d');
            const salesChart = new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Sales',
                        data: [12000, 19000, 15000, 18000, 22000, 24580],
                        borderColor: '#4361ee',
                        backgroundColor: 'rgba(67, 97, 238, 0.1)',
                        borderWidth: 3,
                        tension: 0.3,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                drawBorder: false
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // Traffic Chart
            const trafficCtx = document.getElementById('trafficChart').getContext('2d');
            const trafficChart = new Chart(trafficCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Direct', 'Social Media', 'Email', 'Referral', 'Organic'],
                    datasets: [{
                        data: [35, 25, 20, 12, 8],
                        backgroundColor: [
                            '#4361ee',
                            '#f72585',
                            '#4cc9f0',
                            '#3f37c9',
                            '#7209b7'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right'
                        }
                    },
                    cutout: '70%'
                }
            });

            // Menu item click functionality
            const menuItems = document.querySelectorAll('.menu-item');
            menuItems.forEach(item => {
                item.addEventListener('click', function() {
                    menuItems.forEach(i => i.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        });
    </script>
</body>
</html>