
<?php
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));

$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'Level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$count = $pdo->prepare(
    'SELECT COUNT(*) FROM Courses' . $whereSql
);
$count->execute($params);

$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT CourseID, CourseName, Description, Level, Duration, Image, CategoryID
        FROM Courses'
        . $whereSql .
        ' ORDER BY CourseID DESC
          LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$rows = $stmt->fetchAll();

$beginnerStmt = $pdo->query(
    "SELECT CourseName FROM Courses WHERE Level = 'Beginner'"
);
$beginnerCourses = $beginnerStmt->fetchAll();

$summaryStmt = $pdo->query(
    'SELECT CourseName, Duration FROM Courses'
);
$summaries = $summaryStmt->fetchAll();

$durationStmt = $pdo->query(
    'SELECT SUM(Duration) FROM Courses'
);
$totalWeeks = (int) $durationStmt->fetchColumn();

$announcementStmt = $pdo->query(
    'SELECT
        Announcements.Title,
        Announcements.Message,
        Announcements.AnnouncementDate,
        Courses.CourseName
     FROM Announcements
     INNER JOIN Courses
        ON Announcements.CourseID = Courses.CourseID
     ORDER BY Announcements.AnnouncementDate DESC'
);

$announcements = $announcementStmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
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
            <li><a href="add.php">Add Course</a></li>
            <li><a href="#dashboard">My Dashboard</a></li>
            <li><a href="tutors.html">Tutors</a></li>
        </ul>
    </nav>
</header>

<main>

    <section id="courses">

        <form method="get" action="index.php">
            <input
                type="search"
                name="q"
                placeholder="Search courses..."
                value="<?= htmlspecialchars($search) ?>"
            >

            <select name="filter">
                <option value="">All Levels</option>
                <option value="Beginner" <?= $filter === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                <option value="Intermediate" <?= $filter === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                <option value="Advanced" <?= $filter === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
                <option value="Expert" <?= $filter === 'Expert' ? 'selected' : '' ?>>Expert</option>
            </select>

            <button type="submit">Search</button>
            <a href="index.php">Reset</a>
        </form>

        <h2>My Enrolled Courses</h2>

        <?php if (!$rows): ?>

            <p>No records found.</p>

        <?php else: ?>

            <?php foreach ($rows as $row): ?>

                <article class="courses-card">

                    <h3><?= htmlspecialchars($row['CourseName']) ?></h3>

                    <?php if (!empty($row['Image'])): ?>

                        <?php
                        $extension = strtolower(pathinfo($row['Image'], PATHINFO_EXTENSION));
                        $imageName = basename($row['Image']);
                        $uploadPath = __DIR__ . '/uploads/' . $imageName;

                        if (is_file($uploadPath)) {
                            $mediaPath = 'uploads/' . rawurlencode($imageName);
                        } else {
                            $mediaPath = 'asset/' . rawurlencode($imageName);
                        }
                        ?>

                        <figure class="photos">

                            <?php if (in_array($extension, ['mp4', 'webm', 'ogv'])): ?>

                                <video controls>
                                    <source src="<?= htmlspecialchars($mediaPath) ?>" type="<?= $extension === 'mp4' ? 'video/mp4' : ($extension === 'webm' ? 'video/webm' : 'video/ogg') ?>">
                                    Your browser does not support the video element.
                                </video>

                            <?php else: ?>

                                <img src="<?= htmlspecialchars($mediaPath) ?>" alt="<?= htmlspecialchars($row['CourseName']) ?>">

                            <?php endif; ?>

                        </figure>

                    <?php endif; ?>

                    <p><?= htmlspecialchars($row['Description']) ?></p>

                    <ul class="course-info">
                        <li>Level: <?= htmlspecialchars($row['Level']) ?></li>
                        <li>Length: <?= htmlspecialchars($row['Duration']) ?> Weeks</li>
                    </ul>

                    <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
                    <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

            <?php
            $linkParams = ['page' => $i];

            if ($search !== '') {
                $linkParams['q'] = $search;
            }

            if ($filter !== '') {
                $linkParams['filter'] = $filter;
            }

            $url = 'index.php?' . http_build_query($linkParams);
            ?>

            <a href="<?= htmlspecialchars($url) ?>">
                <?= $i ?>
            </a>

        <?php endfor; ?>

    </section>

    <section id="beginners">

        <h2>Beginner Courses</h2>

        <?php foreach ($beginnerCourses as $course): ?>
            <?= htmlspecialchars($course['CourseName']) ?><br>
        <?php endforeach; ?>

    </section>

    <section id="coursesummary">

        <h2>Courses at a Glance</h2>

        <?php foreach ($summaries as $summary): ?>
            <?= htmlspecialchars($summary['CourseName']) ?>
            (<?= htmlspecialchars($summary['Duration']) ?> Weeks)<br>
        <?php endforeach; ?>

    </section>

    <section id="totalduration">

        <h2>Total Course Duration</h2>

        Total Duration: <?= $totalWeeks ?> Weeks

    </section>

    <section id="resources">

        <h2>Learning Resources</h2>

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

        <article>
            <h3>Audio Books</h3>
            <p>
                Listen to educational audiobooks and improve your knowledge
                while learning on the go.
            </p>

            <audio controls>
                <source src="asset/horse.ogv" type="audio/ogg">
                <source src="asset/horse.mp3" type="audio/mpeg">
                Your browser does not support the audio element.
            </audio>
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

        <section id="announcements">

            <h3>Announcements</h3>

            <?php if (!$announcements): ?>

                <p>No announcements available.</p>

            <?php else: ?>

                <?php foreach ($announcements as $announcement): ?>

                    <article>

                        <h4><?= htmlspecialchars($announcement['Title']) ?></h4>

                        <p><?= htmlspecialchars($announcement['Message']) ?></p>

                        <p>
                            Course: <?= htmlspecialchars($announcement['CourseName']) ?>
                        </p>

                        <small>
                            <?= htmlspecialchars($announcement['AnnouncementDate']) ?>
                        </small>

                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </section>

    </aside>

</main>

<footer>
    <p>Contact: 96621460</p>
    <p>Location: Kalopul, Kathmandu</p>
</footer>

</body>
</html>
