
<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName
     FROM Courses
     WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare(
            'DELETE FROM Courses
             WHERE CourseID = :id'
        );

        $stmt->execute(['id' => $id]);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        $error = 'This course cannot be deleted because announcements are linked to it.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Delete Course</title>
</head>
<body>

<header>
    <nav>
        <h1><a href="index.php" id="logo">Courseguru</a></h1>
        <ul id="lists">
            <li><a href="index.php">Courses</a></li>
        </ul>
    </nav>
</header>

<main class="form-page">
    <div class="form-card">
    <h2>Delete Course</h2>

    <?php if ($error): ?>
        <p class="errors"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <p>Are you sure you want to delete
        <?= htmlspecialchars($record['CourseName']) ?>?
    </p>

    <form method="post">
        <button type="submit">Yes, Delete</button>
        <a href="index.php">Cancel</a>
    </form>
</div>
</main>

</body>
</html>
