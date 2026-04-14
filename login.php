<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>LOGIN</h2>

    <form action="checklogin.php" method="POST">
        
        <label>Username</label>
        <input type="text" name="username" placeholder="username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="password" required>

        <button type="submit">LOGIN</button>

    </form>
</div>

</body>
</html>