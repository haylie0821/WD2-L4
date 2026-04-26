<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Welcome, <?php echo $_SESSION["name"]; ?></h2>

<p>Logged in as: <?php echo $_SESSION["user"]; ?></p>

<a href="logout.php">Logout</a>

</body>
</html>