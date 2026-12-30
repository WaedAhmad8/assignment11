<?php
require_once "db.php";

// Get student ID from URL
$id = $_GET["id"];

// Fetch student from database
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);

$student = $stmt->fetch();

// Check if student exists
if (!$student) {
    setFlash("error", "Student not found!");
    header("Location: index.php");
    exit;
}
// Store errors
$errors = [];

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form values
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $major = trim($_POST["major"]);
    $gpa = trim($_POST["gpa"]);

    // Keep entered values if there are errors
    $student['name'] = $name;
    $student['email'] = $email;
    $student['major'] = $major;
    $student['gpa'] = $gpa;

    // Validate name
    if (empty($name)) {
        $errors[] = "Name is required.";
    } elseif (strlen($name) < 3) {
        $errors[] = "Name must be at least 3 characters.";
    }

    // Validate email
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Validate major
    $allowedMajors = [
        "Computer Science",
        "Information Technology",
        "Data Science",
        "Cybersecurity"
    ];

    if (empty($major)) {
        $errors[] = "Major is required.";
    } elseif (!in_array($major, $allowedMajors)) {
        $errors[] = "Invalid major.";
    }

    // Validate GPA
    if ($gpa === "") {
        $errors[] = "GPA is required.";
    } elseif (!is_numeric($gpa) || $gpa < 0 || $gpa > 4) {
        $errors[] = "GPA must be between 0 and 4.";
    }

    // Check if email belongs to another student
    if (empty($errors)) {

        $stmt = $pdo->prepare(
            "SELECT id FROM students WHERE email = ? AND id != ?"
        );

        $stmt->execute([$email, $id]);

        if ($stmt->fetch()) {
            $errors[] = "This email already exists.";
        }
    }

    // Update student
    if (empty($errors)) {

        $stmt = $pdo->prepare(
            "UPDATE students
             SET name = ?, email = ?, major = ?, gpa = ?
             WHERE id = ?"
        );

        $stmt->execute([$name, $email, $major, $gpa, $id]);

        setFlash("success", "Student updated successfully!");

        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
    <h1>Edit Student</h1>
    <?php if (!empty($errors)): ?>
    <div style="color: red;">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

    <form method="POST">

        <label>Name:</label>
        <input type="text" name="name"
       value="<?= htmlspecialchars($student['name']) ?>">
        <br><br>

        <label>Email:</label>
        <input type="email" name="email"
       value="<?= htmlspecialchars($student['email']) ?>">
        <br><br>

        <label>Major:</label>
        <select name="major">

            <option value="Computer Science"
                <?= $student['major'] == "Computer Science" ? "selected" : "" ?>>
                Computer Science
            </option>

            <option value="Information Technology"
                <?= $student['major'] == "Information Technology" ? "selected" : "" ?>>
                Information Technology
            </option>

            <option value="Data Science"
                <?= $student['major'] == "Data Science" ? "selected" : "" ?>>
                Data Science
            </option>

            <option value="Cybersecurity"
                <?= $student['major'] == "Cybersecurity" ? "selected" : "" ?>>
                Cybersecurity
            </option>

        </select>
        <br><br>

        <label>GPA:</label>
        <input type="number" name="gpa" step="0.01"
       value="<?= htmlspecialchars($student['gpa']) ?>">
        <br><br>

        <button type="submit">Update Student</button>

    </form>

    <br>

    <a href="index.php">Back to Students</a>
</div>
</body>
</html>