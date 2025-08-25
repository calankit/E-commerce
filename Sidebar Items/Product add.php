<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Add New Product</title>

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- custom css -->
    <link rel="stylesheet" href="../Assets/Css/productadd.css">
</head>

<body>
    <!-- Toggle button for mobile -->
    <nav class="navbar navbar-light d-md-none px-3">
        <button class="btn thm" id="toggleSidebar">
            <i class="bi bi-list"></i> Menu
        </button>
    </nav>

    <div class="d-flex">
        <!-- Sidebar Include -->
        <?php include("../Common/sidebar.php"); ?>

        <!-- Main Content -->
        <main class="main-content p-4 w-100">
            <div class="container">
                <div class="card shadow-sm">
                    <h2 class="mb-0 fw-bold m-4">Add New Product</h2>
                    <div class="card-body mt-3">
                        <form id="productForm">
                            <div class="mb-3">
                                <label for="productName" class="form-label">Product Name</label>
                                <input type="text" id="productName" class="form-control" placeholder="Enter product name" required />
                            </div>

                            <div class="mb-3">
                                <label for="productPrice" class="form-label">Price (₹)</label>
                                <input type="number" id="productPrice" class="form-control" placeholder="Enter product price" required min="0" step="0.01" />
                            </div>

                            <div class="mb-3 category">
                                <label for="productCategory" class="form-label">Category</label>
                                <select id="productCategory" class="form-select" required>
                                    <option value="">Select Category</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="productDesc" class="form-label">Description</label>
                                <textarea id="productDesc" class="form-control" rows="3" placeholder="Enter product description"></textarea>
                            </div>

                            <button type="submit" class="btn thm text-light fw-bold w-100">Add Product</button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="productSuccessModal" tabindex="-1" aria-labelledby="productSuccessModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-3">
                <div class="modal-header">
                    <h5 class="modal-title" id="productSuccessModalLabel">Success</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body fs-5">
                    Product added successfully!
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn thm text-light" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content rounded-3">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body fw-semibold">
                    Are you sure you want to logout?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn thm text-light" onclick="logout()">Logout</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        // Load categories from localStorage and initialize Select2
        function loadCategories() {
            const categorySelect = $('#productCategory');
            const categories = JSON.parse(localStorage.getItem('categories')) || [];

            categorySelect.empty();
            categorySelect.append('<option value="">Select Category</option>');

            categories.forEach(cat => {
                categorySelect.append(`<option value="${cat.name}">${cat.name}</option>`);
            });

            categorySelect.select2({
                placeholder: "Select Category",
                allowClear: true,
                width: '100%',
                theme: "default"
            });
        }

        $(document).ready(function() {
            loadCategories();

            // Handle form submit
            $('#productForm').on('submit', function(e) {
                e.preventDefault();

                const name = $('#productName').val().trim();
                const price = $('#productPrice').val();
                const category = $('#productCategory').val();
                const desc = $('#productDesc').val().trim();

                if (!name || !price || !category) {
                    alert("Please fill in all required fields.");
                    return;
                }

                const product = {
                    id: Date.now(),
                    name,
                    price,
                    category,
                    desc
                };

                let products = JSON.parse(localStorage.getItem('products')) || [];
                products.push(product);
                localStorage.setItem('products', JSON.stringify(products));

                // Show success modal
                const successModal = new bootstrap.Modal(document.getElementById('productSuccessModal'));
                successModal.show();

                // Reset form & reset Select2 dropdown
                this.reset();
                $('#productCategory').val(null).trigger('change');
            });

            // Sidebar toggle (if your sidebar exists)
            $('#toggleSidebar').on('click', function() {
                $('#sidebar').toggleClass('d-none');
            });
        });

        // Logout function
        function logout() {
            localStorage.clear();
            sessionStorage.clear();
            window.location.href = "./Admin-Login/login.html";
        }
    </script>
</body>

</html>