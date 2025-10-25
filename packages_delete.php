<?php
session_start();

// Check if the user is logged in, otherwise redirect to login page
// if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
//     header("location: login.php");
//     exit;
// }

include 'db_connect.php';

// Check if ID is provided in the URL
if (isset($_GET['id']) && !empty(trim($_GET['id']))) {
    $package_id = (int)$_GET['id'];

    // Prepare a delete statement
    $sql = "DELETE FROM packages WHERE package_id = ?";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        // Bind variables to the prepared statement as parameters
        mysqli_stmt_bind_param($stmt, "i", $package_id);

        // Attempt to execute the prepared statement
        if (mysqli_stmt_execute($stmt)) {
            // Redirect to packages list page with a success message
            header("location: packages.php?status=success_delete");
            exit();
        } else {
            // If something goes wrong, redirect with an error message (optional)
            header("location: packages.php?status=error_delete");
            exit();
        }

        // Close statement
        mysqli_stmt_close($stmt);
    }
} else {
    // If no ID is provided, redirect to the packages list
    header("location: packages.php");
    exit();
}

// Close connection
mysqli_close($conn);
?>