<!-- index.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="./Assets/Css/sidebar.css">
    <link rel="stylesheet" href="./Assets/Css/style.css">


</head>

<body>

    <!-- Toggle Button for mobile -->
    <nav class="navbar navbar-light bg-light d-md-none px-3">
        <button class="btn thm" id="toggleSidebar">
            <i class="bi bi-list"></i> Menu
        </button>
    </nav>

    <!-- Sidebar -->
    <?php include("Common/sidebar.php"); ?>

    <!-- Main Content -->
    <div class="main-content mt-4" id="mainContent">
        <div class="container-fluid">
            <h1 class="dashboard-title mb-4">Welcome to Admin Dashboard</h1>

            <!-- Cards Row -->
            <div class="row mb-4">
                <!-- Orders Card -->
                <div class="col-md-4 mb-3">
                    <a href="../E-Commerce-Admin-Panel/Sidebar Items/orderview.php" class="text-decoration-none">
                        <div class="card shadow-sm card-purple h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-uppercase mb-2">Total Orders</h6>
                                    <h3 class="card-value mb-0 thms" id="totalOrders">0</h3>
                                </div>
                                <i class="bi bi-cart-check-fill fs-2 thms"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Products Card -->
                <div class="col-md-4 mb-3">
                    <a href="../E-Commerce-Admin-Panel/Sidebar Items/Product view.php" class="text-decoration-none">
                        <div class="card shadow-sm card-purple h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-uppercase mb-2">Total Products</h6>
                                    <h3 class="card-value mb-0 thms" id="totalProducts">0</h3>
                                </div>
                                <i class="bi bi-box-seam-fill fs-2 thms"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Workers Card -->
                <div class="col-md-4 mb-3">
                    <a href="../E-Commerce-Admin-Panel/Sidebar Items/workerview.php" class="text-decoration-none">
                        <div class="card shadow-sm card-purple h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-uppercase mb-2">Total Workers</h6>
                                    <h3 class="card-value mb-0 thms" id="totalWorkers">0</h3>
                                </div>
                                <i class="bi bi-people-fill fs-2 thms"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row mt-5">
                <div class="col-md-6 mt-5">
                    <div class="card card-lightpurple">
                        <div class="card-body">
                            <h5 class="card-title">Sales Chart</h5>
                            <canvas id="salesChart" class="chart-placeholder"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mt-5">
                    <div class="card card-lightpurple">
                        <div class="card-body">
                            <h5 class="card-title">Users Chart</h5>
                            <canvas id="usersChart" class="chart-placeholder"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body fw-semibold">
                    Are you sure you want to logout?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn thm text-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn thm text-light" onclick="logout()">Logout</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap + Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Sidebar Toggle -->
    <script>
        document.getElementById("toggleSidebar").addEventListener("click", function() {
            document.getElementById("sidebar").classList.toggle("d-none");
        });
    </script>

    <!-- Dynamic Card Counts Script -->
    <script>
        function updateDashboardCounts() {
            const orders = JSON.parse(localStorage.getItem("orders") || "[]");
            const products = JSON.parse(localStorage.getItem("products") || "[]");
            const workers = JSON.parse(localStorage.getItem("workers") || "[]");

            document.getElementById("totalOrders").textContent = orders.length;
            document.getElementById("totalProducts").textContent = products.length;
            document.getElementById("totalWorkers").textContent = workers.length;
        }

        // Update when page loads
        window.onload = function() {
            updateDashboardCounts();

            // Init charts
            const salesCtx = document.getElementById('salesChart').getContext('2d');
            new Chart(salesCtx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
                    datasets: [{
                        label: 'Sales',
                        data: [120, 190, 300, 250, 420],
                        backgroundColor: '#6a0dad'
                    }]
                }
            });

            const usersCtx = document.getElementById('usersChart').getContext('2d');
            new Chart(usersCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
                    datasets: [{
                        label: 'Users',
                        data: [30, 45, 60, 50, 70],
                        borderColor: '#611af0',
                        fill: false,
                        tension: 0.4
                    }]
                }
            });
        };
    </script>
    <script>
        document.getElementById("toggleSidebar").addEventListener("click", function() {
            document.getElementById("sidebar").classList.toggle("d-none");
        });

        function logout() {
            localStorage.clear();
            sessionStorage.clear();
            window.location.href = "./Sidebar Items/Admin-Login/login.php";
        }
    </script>
</body>

</html>