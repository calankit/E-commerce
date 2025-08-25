<!-- File: order-view.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Order Management - Purple Theme</title>

    <!-- Bootstrap & DataTables CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="stylesheet" href="../Assets/Css/orderview.css">


</head>

<body>
    <!-- Mobile toggle for sidebar -->
    <nav class="navbar navbar-light bg-light d-md-none px-3">
        <button class="btn thm" id="toggleSidebar">
            <i class="bi bi-list"></i> Menu
        </button>
    </nav>

    <div class="d-flex flex-nowrap">
        <!-- Sidebar include -->
        <?php include("../Common/sidebar.php"); ?>

        <!-- Main Content Area -->
        <div class="main-content container-fluid">
            <div class="d-flex justify-content-between flex-wrap align-items-center mb-3">
                <h3 class="text-purple">Orders</h3>
                <button class="btn thm" data-bs-toggle="modal" data-bs-target="#addOrderModal">
                    <i class="bi bi-plus-circle"></i> Add Order
                </button>
            </div>

            <div class="table-responsive">
                <table id="ordersTable" class="table table-bordered table-hover w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Customer ID</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody id="orderTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal: Add Order -->
    <div class="modal fade" id="addOrderModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="addOrderForm">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Order</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="customerName" class="form-label">Customer Name</label>
                            <input type="text" class="form-control" id="customerName" required>
                        </div>
                        <div class="mb-3">
                            <label for="OrderId" class="form-label">Order ID</label>
                            <input type="text" class="form-control" id="OrderId" required>
                        </div>
                        <div class="mb-3">
                            <label for="orderDate" class="form-label">Order Date & Time</label>
                            <input type="datetime-local" class="form-control" id="orderDate" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Select Items</label>
                            <div id="itemCheckboxList" class="row row-cols-1 row-cols-md-2 g-2"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn thm">Save Order</button>
                    </div>
                </form>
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
        // ---------------------------------------
        // Available Items (Static)
        // ---------------------------------------
        const availableItems = [{
                itemName: "Item A",
                price: 100
            },
            {
                itemName: "Item B",
                price: 150
            },
            {
                itemName: "Item C",
                price: 200
            },
            {
                itemName: "Item D",
                price: 250
            }
        ];

        // ---------------------------------------
        // Load Orders from LocalStorage
        // ---------------------------------------
        let orders = JSON.parse(localStorage.getItem("orders") || "[]");

        // ---------------------------------------
        // Render Items as Checkboxes
        // ---------------------------------------
        function renderItemCheckboxes() {
            const container = document.getElementById("itemCheckboxList");
            container.innerHTML = "";

            availableItems.forEach((item, index) => {
                container.innerHTML += `
                <div class="form-check col">
                    <input class="form-check-input" type="checkbox" value="${item.itemName}|${item.price}" id="item${index}">
                    <label class="form-check-label" for="item${index}">${item.itemName} - ₹${item.price}</label>
                </div>`;
            });
        }

        // ---------------------------------------
        // DataTable Instance
        // ---------------------------------------
        let dataTableInstance = null;

        // ---------------------------------------
        // Render Orders in Table
        // ---------------------------------------
        function renderOrders() {
            const tbody = document.getElementById("orderTableBody");
            tbody.innerHTML = "";

            orders.forEach(order => {
                const orderLink = `<a href="order-detail.php?orderId=${order.orderId}" class="text-decoration-none thms">${order.orderId}</a>`;
                tbody.innerHTML += `
                <tr>
                    <td>${orderLink}</td>
                    <td>${order.OrderId}</td>
                    <td>${new Date(order.orderDate).toLocaleString()}</td>
                </tr>`;
            });

            // First-time initialization of DataTable
            if (!dataTableInstance) {
                dataTableInstance = $("#ordersTable").DataTable({
                    responsive: true,
                    paging: false,
                    searching: false,
                    info: false,
                    lengthChange: false
                });
            } else {
                // Update existing table
                dataTableInstance.clear();

                $("#orderTableBody tr").each(function() {
                    const row = [];
                    $(this).find("td").each(function() {
                        row.push($(this).html());
                    });
                    dataTableInstance.row.add(row);
                });

                dataTableInstance.draw();
            }
        }

        // ---------------------------------------
        // Handle Form Submission
        // ---------------------------------------
        function handleFormSubmit(e) {
            e.preventDefault();

            const customerName = document.getElementById("customerName").value.trim();
            const OrderId = document.getElementById("OrderId").value.trim();
            const orderDate = document.getElementById("orderDate").value;

            const selectedItems = Array.from(
                document.querySelectorAll("#itemCheckboxList input:checked")
            ).map(input => {
                const [itemName, itemPrice] = input.value.split("|");
                return {
                    itemName,
                    itemPrice: parseFloat(itemPrice)
                };
            });

            // Validation
            if (!customerName || !OrderId || !orderDate || selectedItems.length === 0) {
                alert("Please fill all fields and select at least one item.");
                return;
            }

            // Create new order object
            const newOrder = {
                orderId: "ORD" + Math.floor(Math.random() * 1000000),
                customerName,
                OrderId,
                orderDate,
                status: "Pending",
                items: selectedItems
            };

            // Add to orders array & localStorage
            orders.push(newOrder);
            localStorage.setItem("orders", JSON.stringify(orders));

            // Reset form
            e.target.reset();

            // Close modal
            const modalEl = document.getElementById("addOrderModal");
            const modalInstance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            modalInstance.hide();

            // Remove modal backdrop manually
            document.body.classList.remove("modal-open");
            document.querySelectorAll(".modal-backdrop").forEach(el => el.remove());

            // Re-render updated orders
            renderOrders();
        }

        // ---------------------------------------
        // Toggle Sidebar (Mobile)
        // ---------------------------------------
        function handleSidebarToggle() {
            const sidebar = document.getElementById("sidebar");
            if (sidebar) sidebar.classList.toggle("d-none");
        }

        // ---------------------------------------
        // DOM Ready
        // ---------------------------------------
        document.addEventListener("DOMContentLoaded", () => {
            renderItemCheckboxes();
            renderOrders();

            // Form submit handler
            document.getElementById("addOrderForm").addEventListener("submit", handleFormSubmit);

            // Sidebar toggle handler
            document.getElementById("toggleSidebar").addEventListener("click", handleSidebarToggle);
        });
    </script>
    <script>
        document.getElementById("toggleSidebar").addEventListener("click", () => {
            document.getElementById("sidebar")?.classList.toggle("d-none");
        });
    </script>



</body>

</html>