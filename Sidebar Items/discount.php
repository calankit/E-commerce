<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Discounts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../../Assets/Css/discount.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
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

        <main class="main-content p-4 w-100 mt-4">
            <div class="d-flex justify-content-between mb-3">
                <h3>Discounts</h3>
                <button class="btn btn thm text-light" data-bs-toggle="modal" data-bs-target="#addDiscountModal">
                    <i class="bi bi-plus-circle me-1"></i> Add Discount
                </button>
            </div>

            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Code</th>
                        <th>Percentage</th>
                        <th>Expiry</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="discountTable">
                    <!-- Dynamic rows -->
                </tbody>
            </table>
        </main>
    </div>

    <div class="modal fade" id="addDiscountModal" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content" id="discountForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="discountModalTitle">Add Discount</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="editIndex" />
                    <div class="mb-3">
                        <label class="form-label">Discount Code</label>
                        <select class="form-select" id="discountCode" required>
                            <option value="" disabled selected>Choose a code</option>
                            <option value="FREESHIP">FREESHIP - Free Shipping</option>
                            <option value="NEWUSER10">NEWUSER10 - Off for New Users</option>
                            <option value="FESTIVE20">FESTIVE20 - Festive Discount</option>
                            <option value="BIGSALE25">BIGSALE25 - on Big Sale</option>
                            <option value="WELCOME50">WELCOME50 - Welcome Discount</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Percentage</label>
                        <input type="number" class="form-control" id="discountPercent" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Expiry Date</label>
                        <input type="date" class="form-control" id="discountExpiry" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn thm text-light w-100">Save</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Delete Confirm Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">Are you sure you want to delete this discount?</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn thm text-white" id="confirmDeleteBtn">Delete</button>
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
    <script>
        let discounts = JSON.parse(localStorage.getItem('discounts') || '[]');
        let deleteIndex = null;

        function renderDiscounts() {
            const tbody = document.getElementById('discountTable');
            tbody.innerHTML = '';
            discounts.forEach((d, i) => {
                tbody.innerHTML += `
          <tr>
            <td>${i + 1}</td>
            <td>${d.code}</td>
            <td>${d.percent}%</td>
            <td>${d.expiry}</td>
            <td>
            <button class="btn btn-sm thm text-light mt-2" onclick="editDiscount(${i})">
                                     <i class="bi bi-pencil-square mt-1"></i> 
                                 </button>
                                  <button class="btn btn-sm thm text-light mt-2" onclick="confirmDelete(${i})">
                           <i class="bi bi-trash me-1"></i> 
                            </button>

            </td>
          </tr>
        `;
            });
        }

        function editDiscount(index) {
            const d = discounts[index];
            document.getElementById('editIndex').value = index;
            document.getElementById('discountCode').value = d.code;
            document.getElementById('discountPercent').value = d.percent;
            document.getElementById('discountExpiry').value = d.expiry;
            document.getElementById('discountModalTitle').textContent = "Edit Discount";
            new bootstrap.Modal(document.getElementById('addDiscountModal')).show();
        }

        function confirmDelete(index) {
            deleteIndex = index;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            discounts.splice(deleteIndex, 1);
            localStorage.setItem('discounts', JSON.stringify(discounts));
            renderDiscounts();
            bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
        });

        document.getElementById('discountForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const code = document.getElementById('discountCode').value;
            const percent = document.getElementById('discountPercent').value;
            const expiry = document.getElementById('discountExpiry').value;
            const index = document.getElementById('editIndex').value;

            if (index) {
                discounts[index] = {
                    code,
                    percent,
                    expiry
                };
            } else {
                discounts.push({
                    code,
                    percent,
                    expiry
                });
            }

            localStorage.setItem('discounts', JSON.stringify(discounts));
            renderDiscounts();

            // Hide modal
            const modalElement = document.getElementById('addDiscountModal');
            const modalInstance = bootstrap.Modal.getInstance(modalElement);
            modalInstance.hide();

            // ✅ Remove leftover backdrop if any
            document.querySelectorAll('.modal-backdrop').forEach(backdrop => backdrop.remove());
            document.body.classList.remove('modal-open');
            document.body.style.overflow = 'auto';
            document.body.style.paddingRight = '0';

            // Reset form
            this.reset();
            document.getElementById('discountModalTitle').textContent = "Add Discount";
        });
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
          
            sessionStorage.clear();
            window.location.href = "../Sidebar Items/Admin-Login/login.php";
        }
    </script>
</body>

</html>