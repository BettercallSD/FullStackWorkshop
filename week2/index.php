
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">

    <title>Courseguru</title>
</head>

<body>

    <header>
        <nav>
            <h1><a href="index.php" id="logo">Courseguru</a></h1>

            <ul id="lists">
                <li><a href="#courses">Enrolled Courses</a></li>
                <li><a href="#resources">Available Courses</a></li>
                <li><a href="#dashboard">My Dashboard</a></li>
                <li><a href="tutors.html">Tutors</a></li>
            </ul>
        </nav>
    </header>

    <main>

        <?php
            require_once 'function.php';
        $courses = [

            ["name"=>"Fullstack",
            "description"=>"A full-stack developer is a software engineer proficient in both the front-end (client-side user interface) and back-end (server-side logic and database) of web applications.",
            "image"=>"fullstacv.png",
            "alt"=>"Laptop screen showing HTML code in an editor",
            "category"=>[
                "Level"=>"Beginner",
                "Length"=>4
            ]],

            ["name"=>"Applied Machine Learning: From Data to Predictive Models",
            "description"=>"Learn how to build, train, and deploy intelligent systems that learn from data without explicit programming. This covers core algorithms—including supervised, unsupervised, and deep learning—alongside data preprocessing, model evaluation, and real-world predictive analytics.",
            "image"=>"ml.jpg",
            "alt"=>"Laptop screen with person working on Google Colab",
            "category"=>[
                "Level"=>"Expert",
                "Length"=>8
            ]],

            ["name"=>"Python Programming",
            "description"=>"Learn Python programming from the fundamentals,
                    including variables, data types, conditional statements,
                    loops, functions and object-oriented programming.",
            "image"=>"python.mp4",
            "alt"=>"Python logo",
            "category"=>[
                "Level"=>"Expert",
                "Length"=>4
            ]],

            ["name"=>"Modern Cybersecurity: Threat Detection, Defense & Risk Management",
            "description"=>"Protect networks, systems, and sensitive data from evolving digital threats. Explore core security principles including cryptography, vulnerability assessment, ethical hacking, incident response, and compliance frameworks to build resilient, defense-in-depth infrastructures.",
            "image"=>"cyb.jpg",
            "alt"=>"Person using AWS on his desktop",
            "category"=>[
                "Level"=>"Intermediate",
                "Length"=>7
            ]]

        ];

        ?>

        <section id="courses">

            <h2>My Enrolled Courses</h2>

            <?php foreach($courses as $course):?>
                <article class="courses-card">
                    <h3><?=$course["name"]?></h3>

                    <figure class="photos">
                        <?php if(str_ends_with($course["image"],".mp4")):?>
                            <video controls>
                                <source src="<?=$course["image"]?>" type="video/mp4">
                                Your browser does not support the video
                            </video>
                        <?php else: ?>
                            <img src="<?=$course["image"]?>" alt="<?=$course["alt"]?>">
                        <?php endif; ?>
                    </figure>

                    <p><?=$course["description"]?></p>

                    <ul class="course-info">
                        <li>Level: <?=$course["category"]["Level"]?></li>
                        <li>Length: <?=$course["category"]["Length"]?> Weeks</li>
                    </ul>
                </article>
            <?php endforeach; ?>

        </section>

        <section id="beginners">
            <h2>Beginner Courses</h2>

            <?php
                /*
                $beginnerCourses = array_filter($courses, function($course) {
                    return $course["category"]["Level"] === "Beginner";
                });
                
                foreach($beginnerCourses as $course) {
                    echo $course["name"] . "<br>";
                }
                */

                $beginnerCourses = getCoursesByLevel($courses, "Beginner");

                foreach($beginnerCourses as $course) {
                    echo $course["name"] . "<br>";
                }
            ?>
        </section>

        <section id="coursesummary">
            <h2>Courses at a Glance</h2>

            <?php
                /*
                $summaries = array_map(function($course) {
                    return $course["name"] . " (" . $course["category"]["Length"] . " Weeks)";
                }, $courses);

                foreach($summaries as $summary) {
                    echo $summary . "<br>";
                }
                */

                $summaries = getCourseSummaries($courses);

                foreach($summaries as $summary) {
                    echo $summary . "<br>";
                }
            ?>

        </section>

        <section id="totalduration">
            <h2>Total Course Duration</h2>

            <?php
                /*
                $totalWeeks = array_reduce($courses, function($total, $course) {
                    return $total + $course["category"]["Length"];
                }, 0);

                echo "Total Duration: " . $totalWeeks . " Weeks";
                */

                $totalWeeks = getTotalWeeks($courses);

                echo "Total Duration: " . formatDuration($totalWeeks);
            ?>
        </section>

        <section id="resources">

            <h2>Learning Resources</h2>

            <audio src="lecture.mp3" controls>
                Your browser does not support the audio.
            </audio>

            <p>Explore additional resources to improve your knowledge.</p>

            <article>
                <h3>Video Tutorial</h3>
                <p>
                    Learn programming through video lessons.
                    Provided step by step for your easier learning.
                </p>
            </article>

            <article>
                <h3>Practical Exercises</h3>
                <p>
                    Improve your programming skills by solving practical problems.
                </p>
                <a href="https://www.codynn.com/challenges/bundles">
                    Start Practicing
                </a>
            </article>

        </section>

        <aside id="dashboard">

            <h2>Student Dashboard</h2>

            <section>
                <h3>My Progress</h3>

                <p>Full Stack Development - 55%</p>
                <p>Machine Learning - 30%</p>
                <p>Python Programming - 40%</p>
            </section>

            <section>
                <h3>Announcements</h3>
                <p>New learning materials are now available!!!</p>
            </section>

        </aside>

    </main>

    <footer>
        <p>Contact: 96621460</p>
        <p>Location: Kalopul, Kathmandu</p>
    </footer>

</body>
</html>
