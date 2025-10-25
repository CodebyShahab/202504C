<?php
session_start();

// Check if the user is logged in, otherwise redirect to login page
// if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
//     header("location: login.php");
//     exit;
// }

include 'db_connect.php';

// Fetch all packages from the database
$sql = "SELECT * FROM packages ORDER BY package_id DESC";
$result = mysqli_query($conn, $sql);
$packages = mysqli_fetch_all($result, MYSQLI_ASSOC);

$alert_message = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success_add') {
        $alert_message = '<div class="alert alert-success">Package added successfully.</div>';
    } elseif ($_GET['status'] == 'success_update') {
        $alert_message = '<div class="alert alert-success">Package updated successfully.</div>';
    } elseif ($_GET['status'] == 'success_delete') {
        $alert_message = '<div class="alert alert-success">Package deleted successfully.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Packages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>

<div class="d-flex">
    <?php include 'sidebar.php'; ?>
    <div class="container-fluid">
        <div class="row">
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Manage Packages</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="packages_add.php" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-plus"></i>
                            Add New Package
                        </a>
                    </div>
                </div>

                <?php echo $alert_message; ?>

                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Package Name</th>
                                <th>Type</th>
                                <th>Duration</th>
                                <th>Selling Price</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($packages)): ?>
                                <?php foreach ($packages as $package): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($package['package_id']); ?></td>
                                        <td><?php echo htmlspecialchars($package['package_name']); ?></td>
                                        <td><?php echo htmlspecialchars($package['package_type']); ?></td>
                                        <td><?php echo htmlspecialchars($package['duration_days']); ?> days</td>
                                        <td><?php echo htmlspecialchars($package['selling_price']); ?></td>
                                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($package['status']); ?></span></td>
                                        <td>
                                            <a href="packages_edit.php?id=<?php echo $package['package_id']; ?>" class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="packages_delete.php?id=<?php echo $package['package_id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this package?');">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">No packages found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>