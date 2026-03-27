<?php

session_start();
include "../db.php";

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
}

$customer_id = $_POST['customer_id'];
$customer_name = $_POST['customer_name'];
$previous = (int)$_POST['previous'];
$new = (int)$_POST['new'];

$amount = $new - $previous;

$l1 = min($amount, 30);
$l2 = min(max($amount - 30, 0), 5);
$l3 = min(max($amount - 35, 0), 5);
$l4 = max($amount - 40, 0);

$total =
    ($l1 * 1000) +
    ($l2 * 1200) +
    ($l3 * 1500) +
    ($l4 * 2000);

// Store in session array instead of inserting to DB
if (!isset($_SESSION['pending_bills'])) {
    $_SESSION['pending_bills'] = [];
}

$_SESSION['pending_bills'][] = [
    'customer_id'   => $customer_id,
    'customer_name' => $customer_name,
    'previous'      => $previous,
    'new'           => $new,
    'amount'        => $amount,
    'l1'            => $l1,
    'l2'            => $l2,
    'l3'            => $l3,
    'l4'            => $l4,
    'total'         => $total,
];

header("Location: meter_input.php");
exit;