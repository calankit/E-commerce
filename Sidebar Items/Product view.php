<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>View Products</title>

    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <!-- External CSS -->
    <link rel="stylesheet" href="../../Assets/Css/Product view.css" />
</head>

<body>
    <!-- Toggle button for mobile -->
    <nav class="navbar navbar-light bg-light d-md-none px-3">
        <button class="btn thm" id="toggleSidebar">
            <i class="bi bi-list"></i> Menu
        </button>
    </nav>

    <div class="d-flex">
        <!-- Sidebar Include -->
        <?php include("../Common/sidebar.php"); ?>

        <!-- Main Content -->
        <div class="main-content p-4 w-100 mt-3">
            <h2 class="fw-bold">Product List</h2>
            <div class="d-flex justify-content-end mb-3">
                <a href="../Sidebar Items/Product add.php" class="btn fw-bold thm text-light">Add New Product</a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Price (₹)</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Actions</th> <!-- You forgot this column header -->
                        </tr>
                    </thead>
                    <tbody id="productTableBody">
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Edit Product Modal (MISSING IN YOUR CODE) -->
    <div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editProductForm" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProductModalLabel">Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="editIndex" />

                    <div class="mb-3">
                        <label for="editName" class="form-label">Product Name</label>
                        <input type="text" id="editName" class="form-control" required />
                    </div>

                    <div class="mb-3">
                        <label for="editPrice" class="form-label">Price (₹)</label>
                        <input type="number" id="editPrice" class="form-control" required />
                    </div>

                    <div class="mb-3">
                        <label for="editCategory" class="form-label">Category</label>
                        <select id="editCategory" class="form-select" required>
                            <option value="">Select Category</option>
                            <option>Electronics</option>
                            <option>Clothing</option>
                            <option>Home & Garden</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="editDesc" class="form-label">Description</label>
                        <textarea id="editDesc" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn thm">Save Changes</button>
                    <button type="button" class="btn thm" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body fw-semibold">Are you sure you want to logout?</div>
                <div class="modal-footer">
                    <button type="button" class="btn thm text-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn thm text-light" onclick="logout()">Logout</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JS for handling localStorage -->
    <script>
        function renderProducts() {
            const products = JSON.parse(localStorage.getItem("products")) || [];
            const tbody = document.getElementById("productTableBody");
            tbody.innerHTML = "";

            if (products.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center text-danger">No products available</td></tr>';
                return;
            }

            products.forEach((product, index) => {
                const row = `<tr>
          <td>${index + 1}</td>
          <td>${product.name}</td>
          <td>${product.price}</td>
          <td>${product.category}</td>
          <td>${product.desc}</td>
          <td>
           
          <button class="btn btn-sm me-2 mt-2 text-light thm" onclick="openEditModal(${index})" title="Edit">
  <i class="bi bi-pencil-square"></i>
</button>
<button class="btn btn-sm text-light thm mt-2" onclick="deleteProduct(${index})" title="Delete">
  <i class="bi bi-trash"></i>
</button>

          </td>
        </tr>`;
                tbody.insertAdjacentHTML("beforeend", row);
            });
        }

        function deleteProduct(index) {
            if (confirm("Are you sure you want to delete this product?")) {
                const products = JSON.parse(localStorage.getItem("products")) || [];
                products.splice(index, 1);
                localStorage.setItem("products", JSON.stringify(products));
                renderProducts();
            }
        }

        function openEditModal(index) {
            const products = JSON.parse(localStorage.getItem("products")) || [];
            const product = products[index];

            document.getElementById("editIndex").value = index;
            document.getElementById("editName").value = product.name;
            document.getElementById("editPrice").value = product.price;
            document.getElementById("editCategory").value = product.category;
            document.getElementById("editDesc").value = product.desc;

            const editModal = new bootstrap.Modal(document.getElementById("editProductModal"));
            editModal.show();
        }

        document.getElementById("editProductForm").addEventListener("submit", function(e) {
            e.preventDefault();
            const index = document.getElementById("editIndex").value;
            const name = document.getElementById("editName").value;
            const price = document.getElementById("editPrice").value;
            const category = document.getElementById("editCategory").value;
            const desc = document.getElementById("editDesc").value;

            const products = JSON.parse(localStorage.getItem("products")) || [];
            products[index] = {
                name,
                price,
                category,
                desc
            };
            localStorage.setItem("products", JSON.stringify(products));

            bootstrap.Modal.getInstance(document.getElementById("editProductModal")).hide();
            renderProducts();
        });

        function logout() {
            localStorage.clear();
            sessionStorage.clear();
            window.location.href = "./Admin-Login/login.html";
        }

        window.onload = renderProducts;
    </script>
    <script>
        document.getElementById("toggleSidebar").addEventListener("click", function() {
            document.getElementById("sidebar").classList.toggle("d-none");
        });
    </script>
    <script>
        document.getElementById("toggleSidebar").addEventListener("click", function() {
            document.getElementById("sidebar").classList.toggle("d-none");
        });

        function logout() {
            localStorage.clear();
            sessionStorage.clear();
            window.location.href = "../Sidebar Items/Admin-Login/login.php";
        }
    </script>
</body>

</html>