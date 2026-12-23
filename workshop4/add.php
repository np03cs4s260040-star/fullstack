<?php
session_start();

require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// Create security token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];
$title = '';
$type = '';
$courseId = 0;

// Get courses from database
$courses = $pdo->query(
    "SELECT CourseID, CourseName
     FROM Course
     ORDER BY CourseName"
)->fetchAll();

// Process form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $type = trim($_POST['type'] ?? '');

    $courseId = filter_var(
        $_POST['course_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    // Security check
    if (!hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )) {
        $errors[] = "Invalid form submission.";
    }

    // Validate title
    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = "Title must contain 1 to 100 characters.";
    }

    // Validate resource type
    $allowedTypes = ['PDF', 'Video', 'Worksheet', 'Audio'];

    if (!in_array($type, $allowedTypes, true)) {
        $errors[] = "Please select a valid resource type.";
    }

    // Validate course
    if (!$courseId || $courseId < 1) {

        $errors[] = "Please select a valid course.";

    } else {

        $check = $pdo->prepare(
            "SELECT COUNT(*)
             FROM Course
             WHERE CourseID = :id"
        );

        $check->execute(['id' => $courseId]);

        if (!$check->fetchColumn()) {
            $errors[] = "Selected course does not exist.";
        }
    }

    // IMAGE UPLOAD VALIDATION

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $thumbnailFile = null;
    $uploadedPath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null &&
        $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {

            $errors[] = "Image upload failed.";

        } elseif ($file['size'] > $maxSize) {

            $errors[] = "Image must be smaller than 2 MB.";

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {

                $errors[] = "Only JPG, PNG and WEBP images are allowed.";

                $mime = null;
            }
        }
    }

    // SAVE IMAGE

    if (empty($errors) && $mime !== null) {

        $thumbnailFile =
            bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        $uploadedPath =
            __DIR__ . '/uploads/' . $thumbnailFile;

        if (!move_uploaded_file(
            $file['tmp_name'],
            $uploadedPath
        )) {

            $errors[] = "Image could not be saved.";

            $thumbnailFile = null;
            $uploadedPath = null;
        }
    }

    // INSERT RESOURCE INTO DATABASE

    if (empty($errors)) {

        try {

            $stmt = $pdo->prepare(
                "INSERT INTO Resource
                (
                    ResourceTitle,
                    ResourceType,
                    CourseID,
                    ThumbnailFile
                )

                VALUES
                (
                    :title,
                    :type,
                    :course,
                    :thumbnail
                )"
            );

            $stmt->execute([
                'title' => $title,
                'type' => $type,
                'course' => $courseId,
                'thumbnail' => $thumbnailFile
            ]);

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            if ($uploadedPath !== null &&
                is_file($uploadedPath)) {

                unlink($uploadedPath);
            }

            error_log($e->getMessage());

            $errors[] = "Resource could not be saved.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Resource - StudyHub</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="container">

        <h1>StudyHub</h1>

        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="add.php">Add Resource</a></li>
            </ul>
        </nav>

    </div>
</header>

<main>

    <section class="media-section">

        <h2>Add Learning Resource</h2>

        <?php if ($errors): ?>

            <ul class="errors">

                <?php foreach ($errors as $error): ?>

                    <li>
                        <?= htmlspecialchars($error) ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
            >

            <label for="title">Resource Title:</label>

            <br>

            <input
                type="text"
                id="title"
                name="title"
                maxlength="100"
                required
                value="<?= htmlspecialchars($title) ?>"
            >

            <br><br>

            <label for="type">Resource Type:</label>

            <br>

            <select id="type" name="type" required>

                <option value="">Select Type</option>

                <?php foreach (['PDF', 'Video', 'Worksheet', 'Audio'] as $option): ?>

                    <option
                        value="<?= htmlspecialchars($option) ?>"
                        <?= $type === $option ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($option) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <br><br>

            <label for="course_id">Select Course:</label>

            <br>

            <select id="course_id" name="course_id" required>

                <option value="">Select Course</option>

                <?php foreach ($courses as $course): ?>

                    <option
                        value="<?= (int)$course['CourseID'] ?>"
                        <?= (int)$courseId === (int)$course['CourseID'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($course['CourseName']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <br><br>

            <label for="file">
                Upload Image (JPG, PNG or WEBP, maximum 2 MB):
            </label>

            <br>

            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp"
            >

            <br><br>

            <button type="submit">Add Resource</button>

            <a href="index.php">Cancel</a>

        </form>

    </section>

</main>

<footer>
    <p>StudyHub Student Learning Resource Platform</p>
</footer>

</body>
</html>