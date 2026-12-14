
<?php
session_start();

$students = $_SESSION["students"] ?? [];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $student_id = trim($_POST["student_id"]);

    $found = false;

    foreach ($students as $key => $student) {

        if ($student["student_id"] === $student_id) {

            unset($students[$key]);

            $found = true;
            break;
        }
    }

    if ($found) {

        // Re-index the array after deleting
        $_SESSION["students"] = array_values($students);

        $message = "Student deleted successfully!";

    } else {

        $message = "Student ID not found!";
    }
}

$students = $_SESSION["students"] ?? [];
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

<header>
    <h2>Student Result System</h2>

    <nav>
        <a href="index.php">Home</a>
        <a href="add_student.php">Add Student</a>
        <a href="view_students.php">View Students</a>
        <a href="calculate_result.php">Calculate Results</a>
        <a href="student_performance.php">Performance</a>
        <a href="search_student.php">Search</a>
        <a href="delete_student.php">Delete Student</a>
    </nav>
</header>

<main>

    <section class="form-container">

        <h1>Delete Student</h1>

        <?php if ($message !== ""): ?>
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <?php if (count($students) > 0): ?>

            <form method="POST">

                <label>Enter Student ID:</label>

                <input
                    type="text"
                    name="student_id"
                    placeholder="Example: SE001"
                    required
                >

                <label>
                    <input type="checkbox" name="confirm" value="yes" required>
                    I confirm that I want to delete this student.
                </label>

                <button type="submit">Delete Student</button>

            </form>

        <?php else: ?>

            <p class="empty-message">No students available to delete.</p>

        <?php endif; ?>

    </section>

</main>

<footer>
    <p>© 2026 Student Result Management System</p>
</footer>

</body>
</html>
