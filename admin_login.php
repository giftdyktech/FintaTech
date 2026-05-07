<!-- Simple login with hardcoded username/password -->
<form method="POST">
  <input name="username" placeholder="Username" required>
  <input name="password" type="password" placeholder="Password" required>
  <button name="login">Login</button>
</form>

<?php
session_start();
if (isset($_POST["login"])) {
    if ($_POST["username"] === "admin" && $_POST["password"] === "yourpassword") {
        $_SESSION["admin"] = true;
        header("Location: admin_dashboard.php");
    } else {
        echo "❌ Invalid login";
    }
}
?>
