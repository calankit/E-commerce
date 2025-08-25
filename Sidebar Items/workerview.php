<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>View Workers</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../Assets/Css/sidebar.css" />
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
        <main class="main-content p-4 w-100 mt-5">
            <div class="card p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3>Worker List</h3>
                    <a href="../../E-Commerce-Admin-Panel/Sidebar Items/workeradd.php" class="btn thm text-light">
                        <i class="bi bi-plus-circle me-1"></i> Add Worker
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Phone</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="workerTableBody"></tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Edit Worker Modal -->
    <div class="modal fade" id="editWorkerModal" tabindex="-1" aria-labelledby="editWorkerModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editWorkerForm" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Worker</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="editIndex">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" id="editName" class="form-control" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <input type="text" id="editRole" class="form-control" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" id="editPhone" class="form-control" required />
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn thm">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Logout</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body fw-semibold">
                    Are you sure you want to logout?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn thm" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn thm" onclick="logout()">Logout</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../Js/worker.js"></script>

    <script>
        // Sidebar toggle script for mobile
        document.getElementById("toggleSidebar").addEventListener("click", function() {
            document.getElementById("sidebar").classList.toggle("d-none");
        });

        // Worker Management
        function renderWorkers() {
            const workers = JSON.parse(localStorage.getItem("workers") || "[]");
            const tbody = document.getElementById("workerTableBody");
            tbody.innerHTML = workers.length ?
                "" :
                '<tr><td colspan="5" class="text-center">No workers found</td></tr>';

            workers.forEach((w, i) => {
                tbody.innerHTML += `
                    <tr>
                        <td>${i + 1}</td>
                        <td>${w.name}</td>
                        <td>${w.role}</td>
                        <td>${w.phone}</td>
                        <td>
                            <button class="btn btn-sm thm text-light my-2 me-1" onclick="editWorker(${i})">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-sm thm text-light" onclick="deleteWorker(${i})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>`;
            });
        }

        function deleteWorker(index) {
            const workers = JSON.parse(localStorage.getItem("workers") || "[]");
            if (confirm("Delete this worker?")) {
                workers.splice(index, 1);
                localStorage.setItem("workers", JSON.stringify(workers));
                renderWorkers();
            }
        }

        function editWorker(index) {
            const workers = JSON.parse(localStorage.getItem("workers") || "[]");
            const w = workers[index];
            document.getElementById("editIndex").value = index;
            document.getElementById("editName").value = w.name;
            document.getElementById("editRole").value = w.role;
            document.getElementById("editPhone").value = w.phone;
            new bootstrap.Modal(document.getElementById("editWorkerModal")).show();
        }

        document.getElementById("editWorkerForm").addEventListener("submit", function(e) {
            e.preventDefault();
            const index = document.getElementById("editIndex").value;
            const name = document.getElementById("editName").value;
            const role = document.getElementById("editRole").value;
            const phone = document.getElementById("editPhone").value;

            const workers = JSON.parse(localStorage.getItem("workers") || "[]");
            workers[index] = {
                name,
                role,
                phone
            };
            localStorage.setItem("workers", JSON.stringify(workers));
            bootstrap.Modal.getInstance(document.getElementById("editWorkerModal")).hide();
            renderWorkers();
        });

        function logout() {
            localStorage.clear();
            sessionStorage.clear();
            window.location.href = "../Admin-Login/login.html";
        }

        window.onload = renderWorkers;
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