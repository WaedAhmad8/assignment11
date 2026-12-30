
<?php
require_once "db.php";

// Current page
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

// Make sure page is not less than 1
$page = max(1, $page);

// Number of students per page
$perPage = 10;

// Count total students
$countStmt = $pdo->query("SELECT COUNT(*) FROM students");
$totalStudents = (int) $countStmt->fetchColumn();

// Calculate total pages
$totalPages = (int) ceil($totalStudents / $perPage);

if ($totalPages < 1) {
    $totalPages = 1;
}

// Make sure requested page does not exceed total pages
$page = min($page, $totalPages);

// Calculate offset
$offset = ($page - 1) * $perPage;

// Fetch students for current page
$sql = "SELECT * FROM students
        ORDER BY id DESC
        LIMIT ? OFFSET ?";

$stmt = $pdo->prepare($sql);

$stmt->bindValue(1, $perPage, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);

$stmt->execute();

$students = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div class="container">
    <h1>Student Management System</h1>

<?php
$flash = getFlash();

if ($flash):
?>

    <div class="alert">
        <?= htmlspecialchars($flash['message']) ?>
    </div>

<?php endif; ?>

<div>
    <a href="add.php">Add Student</a>
</div>

<form action="search.php" method="GET">

    <input 
        type="text" 
        name="q" 
        placeholder="Search by name, email or major"
    >

    <button type="submit">Search</button>

</form>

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
                <td><?= htmlspecialchars($student['id']) ?></td>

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

<div class="pagination">

    <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>">Previous</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPages; $i++): ?>

        <a href="?page=<?= $i ?>"
           <?= ($i == $page) ? 'style="font-weight: bold;"' : '' ?>>
            <?= $i ?>
        </a>

    <?php endfor; ?>

    <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page + 1 ?>">Next</a>
    <?php endif; ?>

</div>

</div>
</body>

</html>



