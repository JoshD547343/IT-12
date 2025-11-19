<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

include '../database/db_connect.php';

function manageClients($conn) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_client'])) {
        $name = $conn->real_escape_string($_POST['name']);
        $email = $conn->real_escape_string($_POST['email']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $conn->query("INSERT INTO clients (name, email, phone, created_at) VALUES ('$name', '$email', '$phone', NOW())");
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_client'])) {
        $id = (int)$_POST['id'];
        $name = $conn->real_escape_string($_POST['name']);
        $email = $conn->real_escape_string($_POST['email']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $conn->query("UPDATE clients SET name='$name', email='$email', phone='$phone' WHERE id=$id");
    }
    if (isset($_GET['delete'])) {
        $id = (int)$_GET['delete'];
        $conn->query("DELETE FROM clients WHERE id=$id");
    }
    return $conn->query("SELECT * FROM clients ORDER BY created_at DESC");
}

$clients = manageClients($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Clients Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body { background: #f4f6f9; }
        .card { border-radius: 10px; }
        .nav-link:hover { background-color: #ffc10733; border-radius: 5px; color: #000 !important; }
        .card-body { display: flex; flex-direction: column; justify-content: center; }
        .main-content { padding: 1.5rem; }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar Navbar -->
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="flex-grow-1 w-100 main-content">
        <h3 class="mb-4 text-primary">Clients Management</h3>

        <!-- Add Client Form -->
       <div class="card mb-4 shadow-sm w-100">
    <div class="card-header">Add New Client</div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <input type="hidden" name="add_client" value="1" />
            <div class="col-md-4">
                <input type="text" name="name" class="form-control form-control-lg" placeholder="Client Name" required />
            </div>
            <div class="col-md-4">
                <input type="email" name="email" class="form-control form-control-lg" placeholder="Email Address" required />
            </div>
            <div class="col-md-4">
                <input type="text" name="phone" class="form-control form-control-lg" placeholder="Phone Number" required />
            </div>
            <div class="col-12 text-end">
                <button type="submit" class="btn btn-primary btn-lg px-4">Add Client</button>
            </div>
        </form>
    </div>
</div>


        <!-- Clients List Table -->
        <div class="card shadow-sm">
            <div class="card-header">Client List</div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-striped mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($client = $clients->fetch_assoc()): ?>
                        <tr>
                            <td><?= $client['id'] ?></td>
                            <td><?= htmlspecialchars($client['name']) ?></td>
                            <td><?= htmlspecialchars($client['email']) ?></td>
                            <td><?= htmlspecialchars($client['phone']) ?></td>
                            <td><?= date('M d, Y', strtotime($client['created_at'])) ?></td>
                            <td>
                                <a href="clients_edit.php?id=<?= $client['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="?delete=<?= $client['id'] ?>" onclick="return confirm('Delete this client?');" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if ($clients->num_rows === 0): ?>
                        <tr><td colspan="6" class="text-center py-3 text-muted">No clients found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
