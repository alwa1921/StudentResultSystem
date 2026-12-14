
<?php
session_start();

$students = $_SESSION["students"] ?? [];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Performance</title>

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
    </nav>
</header>

<main>

    <section class="table-container">

        <h1>Student Academic Performance</h1>

        <?php if (count($students) > 0): ?>

            <div class="table-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>Department</th>
                            <th>Subject Marks</th>
                            <th>Total</th>
                            <th>Average</th>
                            <th>Grade</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($students as $student): ?>

                            <tr>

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
                                    <?php if (isset($student["marks"])): ?>

                                        <?php foreach ($student["marks"] as $subject => $mark): ?>

                                            <div>
                                                <?php
                                                echo htmlspecialchars($subject)
                                                    . ": "
                                                    . htmlspecialchars((string)$mark);
                                                ?>
                                            </div>

                                        <?php endforeach; ?>

                                    <?php else: ?>

                                        Not calculated

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php
                                    echo isset($student["total"])
                                        ? number_format($student["total"], 2)
                                        : "-";
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo isset($student["average"])
                                        ? number_format($student["average"], 2)
                                        : "-";
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars($student["grade"] ?? "-");
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars($student["status"] ?? "-");
                                    ?>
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

        <?php endif; ?>

    </section>

</main>

<footer>
    <p>© 2026 Student Result Management System</p>
</footer>

</body>
</html>
