
<?php
session_start();

// Get student information from session
$students = $_SESSION["students"] ?? [];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>View Students</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h2>Student Result System</h2>

    <nav>
        <a href="index.php">Home</a>
        <a href="add_student.php">Add Student</a>
        <a href="view_students.php">View Students</a>
        <a href="search_student.php">Search</a>
    </nav>
</header>

<main>

    <section class="table-container">

        <h1>Registered Students</h1>

        <p class="total">
            Total Students: <?php echo count($students); ?>
        </p>

        <?php if (count($students) > 0): ?>

            <div class="table-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>Department</th>
                            <th>Year</th>
                            <th>Gender</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($students as $index => $student): ?>

                            <tr>

                                <td><?php echo $index + 1; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($student["student_id"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($student["full_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($student["department"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($student["year"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($student["gender"]); ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <p class="empty-message">
                No students registered yet!
            </p>

            <a href="add_student.php" class="btn">
                Add New Student
            </a>

        <?php endif; ?>

    </section>

</main>

<footer>
    <p>© 2026 Student Result Management System</p>
</footer>

</body>
</html>
