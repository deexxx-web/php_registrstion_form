<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <form action="../controller/createuser.php" method="$_POST">
        <label for="username">User Name</label><br>
    <input type="text" name="username" required> <br>
    <label for="password">Password</label><br>
    <input type="password" name="password" required><br><br>
    <input type="submit" value="submit" name="submit">    
    </form>
</body>
</html>