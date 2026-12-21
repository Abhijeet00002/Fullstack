
<?php
require_once 'functions.php';

// Course details stored in an array
$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and JavaScript.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600",
        "alt" => "Computer showing web development code",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "link" => "https://developer.mozilla.org/en-US/docs/Learn"
    ],
    [
        "title" => "Programming",
        "description" => "Learn programming concepts and Python.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",
        "alt" => "Programming code on a computer",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ],
        "link" => "https://www.python.org/about/gettingstarted/"
    ],
    [
        "title" => "Mathematics",
        "description" => "Improve your mathematical skills.",
        "image" => "https://images.unsplash.com/photo-1509228468518-180dd4864904?w=600",
        "alt" => "Mathematical calculations",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ],
        "link" => "https://www.khanacademy.org/math"
    ]
];

// Using reusable functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>LearnSpace</h1>
    <p>Student Learning Resource Platform</p>
</header>

<nav>
    <a href="#home">Home</a>
    <a href="#courses">Courses</a>
    <a href="#resources">Resources</a>
    <a href="#media">Media</a>
    <a href="#about">About</a>
</nav>

<main id="home">

    <section class="welcome">
        <h2>Welcome to LearnSpace</h2>
        <p>
            LearnSpace is an online learning platform where
            students can find educational materials,
            tutorials and useful resources.
        </p>
        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=900"
             alt="Students studying together">
    </section>

    <section id="courses">
        <h2>Our Courses</h2>

        <div class="course-container">
            <?php foreach ($featuredCourses as $course): ?>
                <article class="card">
                    <img src="<?= htmlspecialchars($course["image"]) ?>"
                         alt="<?= htmlspecialchars($course["alt"]) ?>">

                    <h3><?= htmlspecialchars($course["title"]) ?></h3>
                    <p><?= htmlspecialchars($course["description"]) ?></p>
                    <p>Level: <?= htmlspecialchars($course["category"]["Level"]) ?></p>
                    <p>Duration: <?= htmlspecialchars($course["category"]["Length"]) ?></p>

                    <a href="<?= htmlspecialchars($course["link"]) ?>">Learn More</a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section>
        <h2>Beginner Courses</h2>

        <div class="course-container">
            <?php foreach ($beginnerCourses as $course): ?>
                <article class="card">
                    <h3><?= htmlspecialchars($course["title"]) ?></h3>
                    <p><?= htmlspecialchars($course["description"]) ?></p>
                    <p>Duration: <?= htmlspecialchars($course["category"]["Length"]) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section>
        <h2>Course at a Glance</h2>
        <ul>
            <?php foreach ($courseSummaries as $summary): ?>
                <li><?= htmlspecialchars($summary) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section>
        <h2>Total Study Time</h2>
        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
    </section>

    <section id="resources">
        <h2>Learning Resources</h2>

        <div class="resource-container">
            <article class="resource">
                <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600"
                     alt="Computer learning">
                <h3>HTML Tutorials</h3>
                <p>Learn the basics of HTML.</p>
            </article>

            <article class="resource">
                <img src="https://images.unsplash.com/photo-1455390582262-044c85d5e1fc?w=600"
                     alt="Notebook and pen">
                <h3>Study Materials</h3>
                <p>Improve your study habits.</p>
            </article>
        </div>
    </section>

    <section id="media">
        <h2>Learning Multimedia</h2>

        <h3>Educational Video</h3>
        <video controls width="400">
            <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                    type="video/mp4">
            Your browser does not support video.
        </video>

        <h3>Educational Audio</h3>
        <audio controls>
            <source src="https://www.w3schools.com/html/horse.mp3"
                    type="audio/mpeg">
            Your browser does not support audio.
        </audio>
    </section>

    <aside id="about">
        <h2>Announcements</h2>
        <p>Welcome to our learning platform.</p>
        <p>New study materials are available.</p>

        <h3>Study Tips</h3>
        <ul>
            <li>Manage your time.</li>
            <li>Read books regularly.</li>
            <li>Practise programming.</li>
            <li>Complete assignments.</li>
        </ul>
    </aside>

</main>

<footer>
    <p>&copy; 2026 LearnSpace. All Rights Reserved.</p>
    <p>Student Learning Resource Platform</p>
</footer>

</body>
</html>
