<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyHub - Student Learning Resource Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="container">
        <h1>StudyHub</h1>

        <nav>
            <ul>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#video">Video</a></li>
                <li><a href="#audio">Audio</a></li>
                <li><a href="#about">About</a></li>
            </ul>
        </nav>
    </div>
</header>

<main>

    <section class="hero">
        <h2>Student Learning Resource Platform</h2>

        <p>
            Welcome to StudyHub. Access high-quality learning resources,
            educational videos, tutorials and study materials to support
            your academic success.
        </p>

        <a href="#courses" class="btn">Explore Courses</a>
    </section>

    <section id="courses">
        <h2>Featured Courses</h2>

        <div class="course-grid">

            <article class="card">
                <img src="image/webdev.jpg" alt="Web Development">

                <div class="card-content">
                    <h3>Web Development</h3>

                    <p>
                        Learn HTML, CSS and responsive web design fundamentals.
                    </p>
                </div>
            </article>

            <article class="card">
                <img src="image/database.jpg" alt="Database Systems">

                <div class="card-content">
                    <h3>Database Systems</h3>

                    <p>
                        Understand SQL and database management concepts.
                    </p>
                </div>
            </article>

            <article class="card">
                <img src="image/softeng.jpg" alt="Software Engineering">

                <div class="card-content">
                    <h3>Software Engineering</h3>

                    <p>
                        Explore modern software development practices and methodologies.
                    </p>
                </div>
            </article>

        </div>
    </section>

    <section id="video" class="media-section">
        <h2>Educational Video</h2>

        <video controls>
            <source src="htmlcssvid.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>

        <p>
            Watch this educational video to strengthen your web development skills.
        </p>
    </section>

    <section id="audio" class="media-section">
        <h2>Educational Audio</h2>

        <audio controls>
            <source src="audio.mp3" type="audio/mpeg">
            Your browser does not support the audio element.
        </audio>

        <p>
            