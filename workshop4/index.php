<?php

require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// SEARCH
$search = trim($_GET['q'] ?? '');

// COURSE FILTER
$courseId = filter_var(
    $_GET['course'] ?? '',
    FILTER_VALIDATE_INT
);

// PAGINATION
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

// Search by resource title
if ($search !== '') {
    $where[] = 'r.ResourceTitle LIKE :search';
    $params['search'] = '%' . $search . '%';
}

// Filter by course
if ($courseId !== false && $courseId > 0) {
    $where[] = 'r.CourseID = :course';
    $params['course'] = $courseId;
}

// Build WHERE clause
$whereSql = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

// Join Resource and Course tables
$fromSql = '
    FROM Resource r
    INNER JOIN Course c
    ON r.CourseID = c.CourseID
';

// Count matching records
$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);

$count->execute($params);

$totalRecords = (int)$count->fetchColumn();

// Calculate total pages
$totalPages = max(
    1,
    (int)ceil($totalRecords / $perPage)
);

// Prevent invalid page numbers
$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

// Retrieve database records
$sql = '
    SELECT
        r.ResourceID,
        r.ResourceTitle,
        r.ResourceType,
        r.CourseID,
        r.ThumbnailFile,
        c.CourseName
'
. $fromSql
. $whereSql
. ' ORDER BY r.ResourceID DESC'
. ' LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

// Bind search and filter parameters
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

// Bind pagination parameters
$stmt->bindValue(
    ':limit',
    $perPage,
    PDO::PARAM_INT
);

$stmt->bindValue(
    ':offset',
    $offset,
    PDO::PARAM_INT
);

// Execute query
$stmt->execute();

// Get database records
$resources = $stmt->fetchAll();

// Get courses for dropdown
$courses = $pdo->query(
    'SELECT CourseID, CourseName
     FROM Course
     ORDER BY CourseName'
)->fetchAll();

// Original images for resources without uploads
$courseImages = [
    'Web Development' => 'image/webdev.jpg',
    'Database Systems' => 'image/database.jpg',
    'Software Engineering' => 'image/softeng.jpg'
];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>StudyHub</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="container">

        <h1>StudyHub</h1>

        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="add.php">Add Resource</a></li>
                <li><a href="#video">Video</a></li>
                <li><a href="#audio">Audio</a></li>
            </ul>
        </nav>

    </div>
</header>

<main>

    <!-- HERO SECTION -->

    <section class="hero">

        <h2>Student Learning Resource Platform</h2>

        <p>
            Welcome to StudyHub.
            Explore educational resources,
            courses and learning materials.
        </p>

    </section>


    <!-- LEARNING RESOURCES -->

    <section id="resources">

        <h2>Learning Resources</h2>

        <!-- SEARCH AND FILTER -->

        <form method="GET" action="index.php">

            <input
                type="search"
                name="q"
                placeholder="Search resources"
                value="<?= htmlspecialchars($search) ?>"
            >

            <select name="course">

                <option value="">All Courses</option>

                <?php foreach ($courses as $course): ?>

                    <option
                        value="<?= (int)$course['CourseID'] ?>"
                        <?= (int)$course['CourseID'] === $courseId
                            ? 'selected'
                            : '' ?>
                    >
                        <?= htmlspecialchars($course['CourseName']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">Search</button>

            <a href="index.php">Reset</a>

        </form>

        <br>

        <!-- RESOURCE CARDS -->

        <div class="course-grid">

            <?php if (!$resources): ?>

                <p>No records found.</p>

            <?php endif; ?>

            <?php foreach ($resources as $row): ?>

                <article class="card">

                    <?php
                    // Get default image for the course
                    $image = $courseImages[$row['CourseName']]
                        ?? 'image/webdev.jpg';
                    ?>

                    <!-- SHOW UPLOADED IMAGE OR DEFAULT IMAGE -->

                    <?php if (!empty($row['ThumbnailFile'])): ?>

                        <img
                            src="uploads/<?= rawurlencode($row['ThumbnailFile']) ?>"
                            alt="<?= htmlspecialchars($row['ResourceTitle']) ?>"
                        >

                    <?php else: ?>

                        <img
                            src="<?= htmlspecialchars($image) ?>"
                            alt="<?= htmlspecialchars($row['ResourceTitle']) ?>"
                        >

                    <?php endif; ?>

                    <!-- CARD CONTENT -->

                    <div class="card-content">

                        <h3>
                            <?= htmlspecialchars($row['ResourceTitle']) ?>
                        </h3>

                        <p>
                            <strong>Type:</strong>
                            <?= htmlspecialchars($row['ResourceType'] ?? '') ?>
                        </p>

                        <p>
                            <strong>Course:</strong>
                            <?= htmlspecialchars($row['CourseName']) ?>
                        </p>

                        <a href="edit.php?id=<?= (int)$row['ResourceID'] ?>">
                            Edit
                        </a>

                        <br>

                        <a href="delete.php?id=<?= (int)$row['ResourceID'] ?>">
                            Delete
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- PAGINATION -->

    <nav class="pagination" aria-label="Resource pages">

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

            <?php
            $linkParams = [
                'page' => $i
            ];

            if ($search !== '') {
                $linkParams['q'] = $search;
            }

            if ($courseId !== false && $courseId > 0) {
                $linkParams['course'] = $courseId;
            }

            $url = 'index.php?' . http_build_query($linkParams);
            ?>

            <a
                href="<?= htmlspecialchars($url) ?>"
                <?= $i === $page ? 'aria-current="page"' : '' ?>
            >
                <?= $i ?>
            </a>

        <?php endfor; ?>

    </nav>


    <!-- EDUCATIONAL VIDEO -->

    <section id="video" class="media-section">

        <h2>Educational Video</h2>

        <video controls width="100%">

            <source
                src="htmlcssvid.mp4"
                type="video/mp4"
            >

            Your browser does not support video.

        </video>

    </section>


    <!-- EDUCATIONAL AUDIO -->

    <section id="audio" class="media-section">

        <h2>Educational Audio</h2>

        <audio controls>

            <source
                src="audio.mp3"
                type="audio/mpeg"
            >

            Your browser does not support audio.

        </audio>

    </section>

</main>


<footer>
    <p>StudyHub Student Learning Resource Platform</p>
</footer>

</body>
</html>