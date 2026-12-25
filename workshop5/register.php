<?php

require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Check empty fields
    if ($username === '' || $password === '') {

        $error = 'Please fill in all fields.';

    } elseif (mb_strlen($username) > 50) {

        $error = 'Username must be 50 characters or fewer.';

    } else {

        // Check whether username already exists
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {

            $error = 'That username is already taken.';

        } else {

            // Hash the password before saving
            $hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insert new user
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password)
                 VALUES (?, ?)'
            );

            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Register - StudyHub</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="container">

        <h1>StudyHub</h1>

        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="login.php">Login</a></li>
            </ul>
        </nav>

    </div>
</header>

<main>

    <section class="media-section">

        <h2>Create an Account</h2>

        <?php if ($error): ?>

            <p class="errors">
                <?= htmlspecialchars($error) ?>
            </p>

        <?php endif; ?>

        <form method="POST">

            <label for="username">Username:</label>

            <br>

            <input
                type="text"
                id="username"
                name="username"
                maxlength="50"
                required
            >

            <br><br>

            <label for="password">Password:</label>

            <br>

            <input
                type="password"
                id="password"
                name="password"
                required
            >

            <br><br>

            <button type="submit">Register</button>

        </form>

        <p>
            Already have an account?
            <a href="login.php">Login here</a>.
        </p>

    </section>

</main>

<footer>
    <p>StudyHub Student Learning Resource Platform</p>
</footer>

</body>
</html>