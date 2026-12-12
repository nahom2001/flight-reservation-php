<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login page</title>
</head>
<body>
   <form action="index.php?page=auth&action=login" method="post">
        <label for="email">Email</label>
        <input type="email" name="email" required><br><br>
        <label for="password">Password</label>
        <input type="password" name="password" required><br><br>
        <input type="submit" name="register" value="Login">
   </form> 

   <?php if (!empty($error)): ?>
        <p style="color:lightcoral"><?= htmlspecialchars($error)?></p>
    <?php endif ?>

    <a href="index.php?page=auth&action=register">SignUp</a>
</body>
</html>