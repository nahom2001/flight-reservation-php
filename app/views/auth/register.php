<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register page</title>
</head>
<body>
   <form action="index.php?page=auth&action=register" method="post">
        <label for="fullname">Fullname</label>
        <input type="text" name="fullname"><br><br>
        <label for="email">Email</label>
        <input type="email" name="email"><br><br>
        <label for="password">Password</label>
        <input type="password" name="password"><br><br>
        <input type="submit" name="login" value="Register">
   </form> 

   <?php if (!empty($error)): ?>
        <p style="color:lightcoral"><?= htmlspecialchars($error)?></p>
    <?php endif ?>

    <a href="index.php?page=auth&action=login">Already have account? -> Login</a>
</body>
</html>