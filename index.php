<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>

<div class="container">
<div class="login-card">

<h2>Welcome Back</h2>
<p class="subtitle">Login to your account</p>

<!-- ERROR MESSAGE -->
<?php
if(isset($_SESSION['error'])){
    echo "<p class='error'>".$_SESSION['error']."</p>";
    unset($_SESSION['error']);
}
?>

<form action="login.php" method="POST">

<div class="input-group">
<input type="text" name="userId" required>
<label>User ID</label>
</div>

<div class="input-group">
<input type="password" name="password" id="password" required>
<label>Password</label>
<span class="toggle" onclick="togglePassword()">👁</span>
</div>

<button type="submit">Login</button>

</form>

<p class="footer-text">© 2026 Login System</p>

</div>
</div>

<script>
function togglePassword() {
    var x = document.getElementById("password");
    x.type = (x.type === "password") ? "text" : "password";
}
</script>

</body>
</html>