<?php
require_once "db.php";

// Get search query from URL
$query = isset($_GET["q"]) ? trim($_GET["q"]) : "";

// Store search results
$students = [];

// Check if search query is not empty
if ($query != "") {

    // Search in database
$sql = "SELECT * FROM students
        WHERE name LIKE :name
        OR email LIKE :email
        OR major LIKE :major
        ORDER BY name ASC";

$stmt = $pdo->prepare($sql);

// Add wildcards to search term
$search = "%" . $query . "%";

// Execute query
$stmt->execute([
    "name" => $search,
    "email" => $search,
    "major" => $search
]);

// Get all matching students
$students = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Students</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div class="container">
    <h1>Search Students</h1>

    <!-- Search Form -->
    <form method="GET" action="search.php">

        <input
            type="text"
            name="q"
            placeholder="Search by name, email or major"
            value="<?= htmlspecialchars($query) ?>"
        >

        <button type="submit">Search</button>

    </form>

    <br>

    <a href="index.php">Back to Students</a>

    <hr>

    <?php if ($query != ""): ?>

        <h3>
            Found <?= count($students) ?>
            results for "<?= htmlspecialchars($query) ?>"
        </h3>

        <?php if (!empty($students)): ?>

            <table border="1">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Major</th>
                        <th>GPA</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($students as $student): ?>

                        <tr>

                            <td><?= $student['id'] ?></td>
                            <td><?= htmlspecialchars($student['name']) ?></td>
                            <td><?= htmlspecialchars($student['email']) ?></td>
                            <td><?= htmlspecialchars($student['major']) ?></td>
                            <td><?= htmlspecialchars($student['gpa']) ?></td>

                            <td>
                                <a href="edit.php?id=<?= $student['id'] ?>">Edit</a>
                                |
                                <a href="delete.php?id=<?= $student['id'] ?>">Delete</a>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php else: ?>

            <p>No students found.</p>

        <?php endif; ?>

    <?php endif; ?>
</div>
</body>
</html>