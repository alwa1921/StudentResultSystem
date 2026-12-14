
<?php
session_start();

$students = $_SESSION["students"] ?? [];
$search = "";
$results = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $search = trim($_POST["search"]);

    foreach ($students as $student) {

        if (
            stripos($student["student_id"], $search) !== false ||
            stripos($student["full_name"], $search) !== false
        ) {
            $results[] = $student;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h2>Student Result System</h2>

    <nav>
        <a href="index.php">Home</a>
        <a href="add_student.php">Add Student</a>
        <a href="view_students.php">View Students</a>
        <a href="calculate_result.php">Calculate Results</a>
        <a href="student_performance.php">Performance</a>
        <a href="search_student.php">Search</a>
    </nav>
</header>

<main>
    <section class="form-container">

        <h1>Search Student</h1>

        <form method="POST">

            <label>Enter Student ID or Full Name:</label>

            <input
                type="text"
                name="search"
                placeholder="Example: SE001 or Abebe"
                value="<?php echo htmlspecialchars($search); ?>"
                required
            >

            <button type="submit">Search Student</button>

        </form>

        <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>

            <h2>Search Results</h2>

            <?php if (count($results) > 0): ?>

                <div class="table-responsive">

                    <table>
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Full Name</th>
                                <th>Department</th>
                                <th>Year</th>
                                <th>Gender</th>
                                <th>Average</th>
                                <th>Grade</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($results as $student): ?>

                            <tr>
                                <td><?php echo htmlspecialchars($student["student_id"]); ?></td>
                                <td><?php echo htmlspecialchars($student["full_name"]); ?></td>
                                <td><?php echo htmlspecialchars($student["department"]); ?></td>
                                <td><?php echo htmlspecialchars($student["year"]); ?></td>
                                <td><?php echo htmlspecialchars($student["gender"]); ?></td>
                                <td><?php echo isset($student["average"]) ? number_format($student["average"], 2) : "-"; ?></td>
                                <td><?php echo htmlspecialchars($student["grade"] ?? "-"); ?></td>
                                <td><?php echo htmlspecialchars($student["status"] ?? "-"); ?></td>
                            </tr>

                        <?php endforeach; ?>

                        </tbody>
                    </table>

                </div>

            <?php else: ?>

                <p class="empty-message">
                    No student found!
                </p>

            <?php endif; ?>

        <?php endif; ?>

    </section>
</main>

<footer>
    <p>© 2026 Student Result Management System</p>
</footer>

</body>
</html>
