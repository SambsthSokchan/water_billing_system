<?php
session_start();
unset($_SESSION['pending_bills']);
header("Location: meter_input.php");
exit;
