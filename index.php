<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="body-dashboard">

<div class="dashboard">
    <h2>Selamat datang, <?php echo $_SESSION['admin']; ?></h2>

    <form method="POST">
        <button class="logout-btn" name="logout">Logout</button>
    </form>
</div>

<?php
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
}
?>

</body>
</html>