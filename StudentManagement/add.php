<?php
require_once "db.php";

// Store errors
$errors = [];

// Store form values
$name = "";
$email = "";
$major = "";
$gpa = "";

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form values
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $major = trim($_POST["major"]);
    $gpa = trim($_POST["gpa"]);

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

    // Check if email already exists
    if (empty($errors)) {

        $stmt = $pdo->prepare(
            "SELECT id FROM students WHERE email = ?"
        );

        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errors[] = "This email already exists.";
        }
    }

    // Insert student
    if (empty($errors)) {

        $stmt = $pdo->prepare(
            "INSERT INTO students (name, email, major, gpa)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([$name, $email, $major, $gpa]);

        setFlash("success", "Student added successfully!");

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
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">

    <h1>Add New Student</h1>

<?php if (!empty($errors)): ?>
    <div style="color: red;">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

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
       value="<?= htmlspecialchars($name) ?>">

        <br><br>

        <label>Email:</label>
        <input type="email" name="email"
       value="<?= htmlspecialchars($email) ?>">

        <br><br>

        <label>Major:</label>

        <select name="major">

    <option value="">Select Major</option>

    <option value="Computer Science"
        <?= $major == "Computer Science" ? "selected" : "" ?>>
        Computer Science
    </option>

    <option value="Information Technology"
        <?= $major == "Information Technology" ? "selected" : "" ?>>
        Information Technology
    </option>

    <option value="Data Science"
        <?= $major == "Data Science" ? "selected" : "" ?>>
        Data Science
    </option>

    <option value="Cybersecurity"
        <?= $major == "Cybersecurity" ? "selected" : "" ?>>
        Cybersecurity
    </option>

</select>

        <br><br>

        <label>GPA:</label>
        <input type="number" name="gpa" step="0.01"
       value="<?= htmlspecialchars($gpa) ?>">

        <br><br>

        <button type="submit">Add Student</button>

    </form>

    <br>

    <a href="index.php">Back to Students</a>
</div>
</body>
</html>
