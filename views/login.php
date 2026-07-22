<?php

require_once '../database.php';
require_once '../models/users.php';
require_once '../controllers/usercontroller.php';

$db = new Database();
$userModel = new Users($db);
$userController = new Usercontroller($userModel);

$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $user = $userController->getUserByUsername($username);

        if ($user && $user['Password'] === $password) {
            header("Location: display.php");
            exit();
        } else {
            $errorMessage = "Invalid username or password.";
        }
    } else {
        $errorMessage = "Please enter a username and password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login Page</title>
    </head>
    <body>
        <h2>Login</h2>

        <?php if (!empty($errorMessage)): ?>
            <p style="color: red; font-weight: bold;">
                <?php echo htmlspecialchars($errorMessage); ?>
            </p>
        <?php endif; ?>

        <form action="" method="POST">
            <p>
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </p>
            <p>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </p>
            <p>
                <button type="submit">Login</button>
            </p>
        </form>
    </body>
</html>