<?php
require_once "db.php";

// Get student ID from URL
$id = $_GET["id"];

// Check if delete is confirmed
if (isset($_GET["confirm"]) && $_GET["confirm"] == "yes") {

    // Delete student from database
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);

    // Set success message
    setFlash("success", "Student deleted successfully!");

    // Redirect to index page
    header("Location: index.php");
    exit;
}

// Fetch student name
$stmt = $pdo->prepare("SELECT name FROM students WHERE id = ?");
$stmt->execute([$id]);

$student = $stmt->fetch();

// Check if student exists
if (!$student) {
    setFlash("error", "Student not found!");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
    <h1>Delete Student</h1>

    <p>
        Are you sure you want to delete
        <strong><?= htmlspecialchars($student['name']) ?></strong>?
    </p>

    <a href="delete.php?id=<?= $id ?>&confirm=yes">
        Yes, Delete
    </a>

    <br><br>

    <a href="index.php">Cancel</a>
</div>
</body>
</html>