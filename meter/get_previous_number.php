<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user'])){
    exit;
}

if(isset($_GET['customer_id'])){
    $customer_id = intval($_GET['customer_id']);
    
    $sql = "SELECT new_number FROM water_meter WHERE customer_id = $customer_id ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($conn, $sql);
    
    if($result && mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        echo $row['new_number'];
    } else {
        echo "0";
    }
}
?>
