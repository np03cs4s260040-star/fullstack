<?php

require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Find the user
    $stmt = $pdo->prepare(
        'SELECT * FROM users WHERE username = ?'
    );

    $stmt->execute([
        trim($_POST['username'] ?? '')
    ]);

    $user = $stmt->fetch();

    // Check password
    if (
        $user &&
        password_verify(
            $_POST['password'] ?? '',
            $user['password']
        )
    ) {

        // Create new session ID
        session_regenerate_id(true);

        // Save user information in session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        // Redirect to home page
        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login - StudyHub</title>
</head>

<body>

    <h1>Login</h1>

    <?php if ($error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">

        <input
            type="text"
            name="username"
            placeholder="Username"
            required
        >

        <br><br>

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <br><br>

        <button type="submit">Login</button>

    </form>

    <p>
        Don't have an account?
        <a href="register.php">Register</a>
    </p>

</body>
</html>