<?php
session_start();

require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get ID
$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    header("Location: index.php");
    exit;
}

// Retrieve resource
$stmt = $pdo->prepare(
    "SELECT
        ResourceID,
        ResourceTitle,
        ThumbnailFile
     FROM Resource
     WHERE ResourceID = :id"
);

$stmt->execute(['id' => $id]);

$resource = $stmt->fetch();

if (!$resource) {
    exit("Resource not found.");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Check CSRF token
    if (!hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )) {

        $error = "Invalid form submission.";

    } else {

        try {

            // Delete database record
            $delete = $pdo->prepare(
                "DELETE FROM Resource
                 WHERE ResourceID = :id"
            );

            $delete->execute(['id' => $id]);

            // Delete uploaded image
            if (!empty($resource['ThumbnailFile'])) {

                $path =
                    __DIR__ . '/uploads/' .
                    basename($resource['ThumbnailFile']);

                if (is_file($path)) {
                    unlink($path);
                }
            }

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $error = "Resource could not be deleted.";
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

    <title>Delete Resource - StudyHub</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>

    <div class="container">

        <h1>StudyHub</h1>

        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
            </ul>
        </nav>

    </div>

</header>

<main>

    <section class="media-section">

        <h2>Delete Learning Resource</h2>

        <?php if ($error): ?>

            <p style="color:red;">
                <?= htmlspecialchars($error) ?>
            </p>

        <?php endif; ?>

        <p>
            Are you sure you want to delete

            <strong>
                <?= htmlspecialchars($resource['ResourceTitle']) ?>
            </strong>?
        </p>

        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
            >

            <button type="submit">
                Yes, Delete
            </button>

            <a href="index.php">
                Cancel
            </a>

        </form>

    </section>

</main>

<footer>
    <p>StudyHub Student Learning Resource Platform</p>
</footer>

</body>
</html>