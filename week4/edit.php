<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Description, Level, Duration, CategoryID, Image
     FROM Courses
     WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

$title = $record['CourseName'];
$description = $record['Description'];
$level = $record['Level'];
$duration = $record['Duration'];
$categoryID = $record['CategoryID'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $categoryID = trim($_POST['categoryID'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Course name is required.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    } elseif (mb_strlen($description) > 255) {
        $errors[] = 'Description cannot exceed 255 characters.';
    }

    if ($level !== 'Beginner' && $level !== 'Intermediate' && $level !== 'Advanced') {
        $errors[] = 'Choose a valid level.';
    }

    $durationInt = filter_var($duration, FILTER_VALIDATE_INT);

    if ($durationInt === false || $durationInt < 1) {
        $errors[] = 'Enter a valid duration.';
    }

    $categoryIDInt = filter_var($categoryID, FILTER_VALIDATE_INT);

    if ($categoryIDInt === false || $categoryIDInt < 1) {
        $errors[] = 'Enter a valid category ID.';
    }

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Courses
                 SET CourseName = :title,
                     Description = :description,
                     Level = :level,
                     Duration = :duration,
                     CategoryID = :categoryID,
                     Image = COALESCE(:image, Image)
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'level' => $level,
                'duration' => $durationInt,
                'categoryID' => $categoryIDInt,
                'image' => $imageFile,
                'id' => $id
            ]);

            if ($imageFile !== null && !empty($record['Image'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['Image']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Edit Course</title>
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
    <h2>Edit Course</h2>

    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <label for="title">Course Name</label>
        <input type="text" id="title" name="title"
               value="<?= htmlspecialchars($title) ?>">

        <label for="description">Description</label>
        <input type="text" id="description" name="description"
               value="<?= htmlspecialchars($description) ?>">

        <label for="level">Level</label>
        <select id="level" name="level">
            <option value="">Choose:</option>
            <option value="Beginner" <?= $level === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
            <option value="Intermediate" <?= $level === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
            <option value="Advanced" <?= $level === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
        </select>

        <label for="duration">Duration</label>
        <input type="number" id="duration" name="duration"
               value="<?= htmlspecialchars((string) $duration) ?>">

        <label for="categoryID">Category ID</label>
        <input type="number" id="categoryID" name="categoryID"
               value="<?= htmlspecialchars((string) $categoryID) ?>">

        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
        <input type="file" id="file" name="file"
               accept="image/jpeg,image/png,image/webp">

        <button type="submit">Save changes</button>

    </form>
</div>
</main>

</body>
</html>