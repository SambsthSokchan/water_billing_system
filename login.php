<!DOCTYPE html>
<html>
<head>

<title>Login</title>
<link rel="stylesheet" href="css/style.css">

</head>

<body class="login-body">

<div class="login-box">

<h2>Water Billing System</h2>

<?php
if (isset($_GET['error']) && $_GET['error'] == 'invalid') {
    echo "<div class='alert alert-danger' style='margin-bottom: 1.5rem;text-align:center;'><b>Login Failed:</b> Invalid username or password.</div>";
}
?>

<form action="check_login.php" method="POST">

<label>Username</label>
<input type="text" name="username" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit">Login</button>

</form>

</div>

</body>
</html>