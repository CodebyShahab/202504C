<?php
session_start();

// Check if the user is logged in, otherwise redirect to login page
// if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
//     header("location: login.php");
//     exit;
// }

include 'db_connect.php';

$feedback = '';

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $package_name = mysqli_real_escape_string($conn, $_POST['package_name']);
    $package_type = mysqli_real_escape_string($conn, $_POST['package_type']);
    $duration_days = (int)$_POST['duration_days'];
    $base_cost = (float)$_POST['base_cost'];
    $selling_price = (float)$_POST['selling_price'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    // Prepare an insert statement
    $sql = "INSERT INTO packages (package_name, package_type, duration_days, base_cost, selling_price, status) VALUES (?, ?, ?, ?, ?, ?)";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        // Bind variables to the prepared statement as parameters
        mysqli_stmt_bind_param($stmt, "ssidds", $package_name, $package_type, $duration_days, $base_cost, $selling_price, $status);

        // Attempt to execute the prepared statement
        if (mysqli_stmt_execute($stmt)) {
            // Redirect to packages list page with a success message
            header("location: packages.php?status=success_add");
            exit();
        } else {
            $feedback = '<div class="alert alert-danger">Oops! Something went wrong. Please try again later.</div>';
        }

        // Close statement
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Package</title>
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
                    <h1 class="h2">Add New Package</h1>
                </div>

                <?php echo $feedback; ?>

                <div class="card">
                    <div class="card-body">
                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                            <div class="mb-3">
                                <label for="package_name" class="form-label">Package Name</label>
                                <input type="text" class="form-control" id="package_name" name="package_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="package_type" class="form-label">Package Type</label>
                                <select class="form-select" id="package_type" name="package_type" required>
                                    <option value="Hajj">Hajj</option>
                                    <option value="Umrah">Umrah</option>
                                    <option value="Tour">Tour</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="duration_days" class="form-label">Duration (Days)</label>
                                <input type="number" class="form-control" id="duration_days" name="duration_days" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="base_cost" class="form-label">Internal Cost</label>
                                    <input type="number" step="0.01" class="form-control" id="base_cost" name="base_cost" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="selling_price" class="form-label">Selling Price</label>
                                    <input type="number" step="0.01" class="form-control" id="selling_price" name="selling_price" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="Draft">Draft</option>
                                    <option value="Active">Active</option>
                                    <option value="Expired">Expired</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Add Package</button>
                            <a href="packages.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>