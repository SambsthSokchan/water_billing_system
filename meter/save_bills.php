<?php
session_start();
include "../db.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

if (!empty($_SESSION['pending_bills'])) {
    $stmt = mysqli_prepare($conn, "INSERT INTO water_meter (customer_id, previous_number, new_number, date) VALUES (?, ?, ?, NOW())");

    foreach ($_SESSION['pending_bills'] as $bill) {
        mysqli_stmt_bind_param($stmt, "iii", $bill['customer_id'], $bill['previous'], $bill['new']);
        mysqli_stmt_execute($stmt);
    }

    mysqli_stmt_close($stmt);

    // Clear the pending array after saving
    unset($_SESSION['pending_bills']);
}

header("Location: meter_input.php?saved=1");
exit;
