
<?php

// Include the functions file
require_once 'function.php';
require_once 'function.php';

// Store learning resources in an array
$featuredCourses = [
    [
        "title" => "Programming",
        "description" => "Learn programming basics and problem solving.",
        "image" => "https://images.unsplash.com/photo-1461749280684-dccba630e2f6",
        "alt" => "Programming code on a computer",
        "url" => "https://www.geeksforgeeks.org/",
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],
    [
        "title" => "Web Development",
        "description" => "Learn how HTML and CSS build websites.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085",
        "alt" => "Website design on a computer screen",
        "url" => "https://www.w3schools.com/html/",
        "category" => [
            "Level" => "Beginner",
            "Length" => 4
        ]
    ],
    [
        "title" => "Databases",
        "description" => "Learn about tables and storing data.",
        "image" => "https://images.unsplash.com/photo-1558494949-ef010cbdcc31",
        "alt" => "Database on a screen",
        "url" => "https://www.w3schools.com/sql/",
        "category" => [
            "Level" => "Intermediate",
            "Length" => 6
        ]
    ]
];

// Use the functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudyBuddy | Student Learning Resources</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header>
        <div class="logo">StudyBuddy</div>

        <nav>
            <a href="#home">Home</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="layout">

        <div class="content">

            <!-- Home Section -->
            <section id="home">
                <h1>Learn something worth knowing</h1>

                <p>
                    Find useful learning materials and make studying easier.
                </p>

                <figure>
                    <img
                        src="https://images.unsplash.com/photo-1501504905252-473c47e087f8"
                        alt="Students learning together"
                    >

                    <figcaption>
                        A little progress every day adds up.
                    </figcaption>
                </figure>
            </section>

            <!-- Featured Resources -->
            <section id="resources">

                <h2>Featured Resources</h2>

                <div class="cards">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="card">

                            <img
                                src="<?php echo htmlspecialchars($course['image']); ?>"
                                alt="<?php echo htmlspecialchars($course['alt']); ?>"
                            >

                            <h3>
                                <?php echo htmlspecialchars($course['title']); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($course['description']); ?>
                            </p>

                            <a
                                href="<?php echo htmlspecialchars($course['url']); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Explore
                            </a>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

            <!-- Beginner Courses -->
            <section id="beginner">

                <h2>Beginner Courses</h2>

                <div class="cards">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="card">

                            <h3>
                                <?php echo htmlspecialchars($course['title']); ?>
                            </h3>

                            <p>
                                Level:
                                <?php echo htmlspecialchars($course['category']['Level']); ?>
                            </p>

                            <p>
                                Duration:
                                <?php echo formatDuration($course['category']['Length']); ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

            <!-- Course Summary -->
            <section>

                <h2>Course at a Glance</h2>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li>
                            <?php echo htmlspecialchars($summary); ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </section>

            <!-- Total Study Time -->
            <section>

                <h2>Total Study Time</h2>

                <p>
                    Total duration of all courses:
                    <strong><?php echo $totalWeeks; ?> weeks</strong>
                </p>

            </section>

            <!-- Learning Media -->
            <section id="media">

                <h2>Learning Media</h2>

                <iframe
                    width="560"
                    height="315"
                    src="https://www.youtube.com/embed/GI85h-b8QOw"
                    title="Hamster Dance video"
                    allowfullscreen>
                </iframe>

                <br><br>

                <audio controls>
                    <source
                        src="https://www.w3schools.com/html/horse.mp3"
                        type="audio/mpeg"
                    >
                    Your browser does not support audio.
                </audio>

            </section>

        </div>

    </main>

    <!-- Footer -->
    <footer id="about">

        <p>
            StudyBuddy - a simple place with useful resources for students.
        </p>

        <p>
            &copy; 2026 StudyBuddy.
        </p>

    </footer>

</body>
</html>
