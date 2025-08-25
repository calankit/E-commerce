<!DOCTYPE html>
<html lang="en">

<head>
    <title>Category Master</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../Assets/Css/catogry.css">
</head>

<body>

    <!-- Mobile Navbar -->
    <nav class="navbar navbar-light bg-light d-md-none px-3">
        <button class="btn thm text-white" id="toggleSidebar">
            <i class="bi bi-list"></i> Menu
        </button>
    </nav>

    <div class="d-flex">
        <!-- Sidebar Include -->
        <?php include("../Common/sidebar.php"); ?>

        <div class="container-fluid">
            <div class="main-content shadow-sm p-3">
                <h3 class="fw-bold mb-4">Category Master</h3>

                <!-- Category Form -->
                <form id="categoryForm" class="mb-4">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-8 col-sm-12">
                            <label for="categoryName" class="form-label">New Category</label>
                            <input type="text" class="form-control" id="categoryName" placeholder="Enter new category" required>
                        </div>
                        <div class="col-md-4 col-sm-12 d-grid">
                            <button type="submit" class="btn thm text-white fw-bold mt-3 mt-md-0">
                                <i class="bi bi-plus-circle me-1"></i> Add Category
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Search Bar -->
                <div class="row align-items-center mb-3">
                    <div class="col-md-6 ms-auto">
                        <input type="text" id="searchInput" class="form-control" placeholder="Search category...">
                    </div>
                </div>

                <!-- Categories Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col" style="width: 10%;">#</th>
                                <th scope="col">Category Name</th>
                                <th scope="col" style="width: 20%;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="categoryTableBody">
                            <!-- Dynamically filled by JS -->
                        </tbody>
                    </table>
                </div>

                <!-- Delete Confirmation Modal -->
                <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Are you sure you want to delete this category?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn thm" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn thm" id="confirmDeleteBtn">Delete</button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Category Management Script -->
    <script>
        // === Element References ===
        const categoryForm = document.getElementById('categoryForm');
        const categoryTableBody = document.getElementById('categoryTableBody');
        const searchInput = document.getElementById('searchInput');
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
        const sidebarToggle = document.getElementById('toggleSidebar');

        // === Data ===
        let categories;
        try {
            categories = JSON.parse(localStorage.getItem('categories')) || [];
        } catch (e) {
            categories = [];
            localStorage.removeItem('categories');
        }
        let deleteIndex = null;

        // === Render Categories ===
        function renderCategories(filteredCategories = categories) {
            categoryTableBody.innerHTML = '';

            if (filteredCategories.length === 0) {
                categoryTableBody.innerHTML = `<tr><td colspan="3">No categories found.</td></tr>`;
                return;
            }

            filteredCategories.forEach((cat, index) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${cat.name}</td>
                    <td>
                        <button class="btn btn-sm thm text-white delete-btn">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </td>
                `;
                tr.querySelector('.delete-btn').addEventListener('click', () => confirmDelete(index));
                categoryTableBody.appendChild(tr);
            });
        }

        // === Show Delete Modal ===
        function confirmDelete(index) {
            deleteIndex = index;
            const deleteModalEl = document.getElementById('deleteModal');
            const deleteModal = new bootstrap.Modal(deleteModalEl);
            deleteModal.show();
        }

        // === Confirm Deletion ===
        confirmDeleteBtn.addEventListener('click', () => {
            if (deleteIndex !== null) {
                categories.splice(deleteIndex, 1);
                localStorage.setItem('categories', JSON.stringify(categories));
                renderCategories();
                deleteIndex = null;

                const modalEl = document.getElementById('deleteModal');
                const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                modal.hide();
            }
        });

        // === Handle Form Submission ===
        categoryForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const nameInput = document.getElementById('categoryName');
            const name = nameInput.value.trim();

            if (name) {
                categories.push({
                    id: Date.now(),
                    name
                });
                localStorage.setItem('categories', JSON.stringify(categories));
                renderCategories();
                categoryForm.reset();
            }
        });

        // === Search Category ===
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            const filtered = categories.filter(cat => cat.name.toLowerCase().includes(query));
            renderCategories(filtered);
        });

        // === Sidebar Toggle for Mobile ===
        if (sidebarToggle) {
            sidebarToggle.addEventListener("click", () => {
                const sidebar = document.getElementById("sidebar");
                if (sidebar) sidebar.classList.toggle("d-none");
            });
        }

        // === Initial Render ===
        renderCategories();
    </script>
    <script>
        document.getElementById("toggleSidebar").addEventListener("click", () => {
            document.getElementById("sidebar")?.classList.toggle("d-none");
        });
    </script>

</body>

</html>