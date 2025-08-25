<!-- File: order-detail.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order Detail</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">

    <!-- Custom Styles (optional) -->
    <link rel="stylesheet" href="../Assets/Css/order-detail.css">
</head>

<body>
    <!-- Mobile Sidebar Toggle -->
    <nav class="navbar navbar-light bg-light d-md-none px-3">
        <button class="btn thm" id="toggleSidebar">
            <i class="bi bi-list"></i> Menu
        </button>
    </nav>

    <!-- Layout -->
    <div class="d-flex flex-nowrap">
        <?php include("../Common/sidebar.php"); ?>

        <!-- Main Content -->
        <div class="main-content container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="thms">Order Details</h2>
                <button id="downloadInvoice" class="btn thm">
                    <i class="bi bi-printer"></i> Invoice
                </button>
            </div>

            <div id="orderDetails" class="card shadow-sm p-4 bg-white">
                <!-- JS will inject tables here -->
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

    <script>
        const orderId = new URLSearchParams(window.location.search).get("orderId");
        const orders = JSON.parse(localStorage.getItem("orders") || "[]");
        const order = orders.find(o => o.orderId === orderId);
        const container = document.getElementById("orderDetails");

        if (!order) {
            container.innerHTML = `<div class='alert alert-danger'>Order not found.</div>`;
        } else {
            const items = Array.isArray(order.items) ? order.items : [];
            let total = 0;
            const formattedDate = new Date(order.orderDate).toLocaleString('en-IN');

            // Summary table
            const summaryTable = `
                <div class="table-responsive mb-4">
                    <table id="summaryTable" class="table table-bordered text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer Name</th>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Total Items</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>${order.orderId}</td>
                                <td>${order.customerName || "N/A"}</td>
                                <td>${order.customerId || "N/A"}</td>
                                <td>${formattedDate}</td>
                                <td><span class="badge bg-warning text-dark">${order.status || "Pending"}</span></td>
                                <td>${items.length}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            `;

            // Items table
            const itemRows = items.map((item, index) => {
                const price = parseFloat(item.itemPrice || 0);
                total += price;
                return `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${item.itemName || "N/A"}</td>
                        <td>₹${price.toFixed(2)}</td>
                    </tr>`;
            }).join("");

            const itemsTable = `
                <h5 class="mb-3">Ordered Items</h5>
                <div class="table-responsive">
                    <table id="itemsTable" class="table table-bordered table-hover text-center w-100">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Item</th>
                                <th>Price (₹)</th>
                            </tr>
                        </thead>
                        <tbody>${itemRows}</tbody>
                    </table>
                </div>
                <h5 class="text-end mt-3">Total Amount: ₹${total.toFixed(2)}</h5>
            `;

            container.innerHTML = summaryTable + itemsTable;

            // DataTable config
            $(document).ready(function() {
                $('#summaryTable').DataTable({
                    paging: false,
                    searching: false,
                    info: false,
                    lengthChange: false,
                    ordering: false, // Optional: disable sorting on summary
                    responsive: true
                });

                $('#itemsTable').DataTable({
                    paging: false,
                    searching: false,
                    info: false,
                    lengthChange: false,
                    responsive: true
                });
            });

            // Invoice download (opens printable view)
            document.getElementById("downloadInvoice").addEventListener("click", () => {
                const printWindow = window.open("", "_blank");
                printWindow.document.write(`
                    <html>
                    <head>
                        <title>Invoice - ${order.orderId}</title>
                        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                    </head>
                    <body class="p-4">
                        <h2 class="text-center mb-4">Invoice</h2>
                        ${container.innerHTML}
                    </body>
                    </html>
                `);
                printWindow.document.close();
                printWindow.focus();
                setTimeout(() => {
                    printWindow.print();
                }, 500);
            });
        }

        // Sidebar toggle (optional)
        document.getElementById("toggleSidebar").addEventListener("click", () => {
            document.getElementById("sidebar")?.classList.toggle("d-none");
        });
    </script>
    <script>
        document.getElementById("toggleSidebar").addEventListener("click", () => {
            document.getElementById("sidebar")?.classList.toggle("d-none");
        });
    </script>
</body>

</html>