
<?php
session_start();

$message = "";

if (!isset($_SESSION["students"])) {
    $_SESSION["students"] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = trim($_POST["student_id"]);

    $subjects = [
        "Mathematics",
        "English",
        "Programming",
        "Database",
        "Statistics"
    ];

    $marks = [];
    $valid = true;

    // Validate marks
    foreach ($subjects as $subject) {

        $value = $_POST[$subject] ?? "";

        if (
            $value === "" ||
            !is_numeric($value) ||
            $value < 0 ||
            $value > 100
        ) {
            $valid = false;
            break;
        }

        $marks[$subject] = (float)$value;
    }

    if (!$valid) {

        $message = "Please enter valid marks between 0 and 100!";

    } else {

        $student_found = false;

        foreach ($_SESSION["students"] as $index => $student) {

            if ($student["student_id"] === $student_id) {

                $student_found = true;

                $total = array_sum($marks);
                $average = $total / count($subjects);

                // Calculate Grade
                if ($average >= 90) {
                    $grade = "A";
                } elseif ($average >= 80) {
                    $grade = "B";
                } elseif ($average >= 70) {
                    $grade = "C";
                } elseif ($average >= 60) {
                    $grade = "D";
                } else {
                    $grade = "F";
                }

                // Calculate Result
                $status = ($average >= 50) ? "Pass" : "Fail";

                // Store results in student session
                $_SESSION["students"][$index]["marks"] = $marks;
                $_SESSION["students"][$index]["total"] = $total;
                $_SESSION["students"][$index]["average"] = $average;
                $_SESSION["students"][$index]["grade"] = $grade;
                $_SESSION["students"][$index]["status"] = $status;

                $message = "Student result calculated successfully!";

                break;
            }
        }

        if (!$student_found) {
            $message = "Student ID not found!";
        }
    }
}

$students = $_SESSION["students"];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Calculate Results</title>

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
    </nav>
</header>

<main>

    <section class="form-container">

        <h1>Calculate Student Result</h1>

        <?php if (!empty($message)): ?>
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <?php if (count($students) > 0): ?>

            <form method="POST" action="">

                <label>Select Student</label>

                <select name="student_id" required>

                    <option value="">Select Student</option>

                    <?php foreach ($students as $student): ?>

                        <option value="<?php echo htmlspecialchars($student["student_id"]); ?>">
                            <?php
                            echo htmlspecialchars(
                                $student["full_name"] .
                                " (" . $student["student_id"] . ")"
                            );
                            ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <h3 class="subject-title">Enter Subject Marks</h3>

                <?php foreach ([
                    "Mathematics",
                    "English",
                    "Programming",
                    "Database",
                    "Statistics"
                ] as $subject): ?>

                    <label><?php echo $subject; ?> (0-100)</label>

                    <input
                        type="number"
                        name="<?php echo $subject; ?>"
                        min="0"
                        max="100"
                        step="0.01"
                        required
                        placeholder="Enter <?php echo $subject; ?> mark"
                    >

                <?php endforeach; ?>

                <button type="submit" class="btn">
                    Calculate Result
                </button>

            </form>

        <?php else: ?>

            <p class="empty-message">
                No students registered yet!
            </p>

            <a href="add_student.php" class="btn">
                Add Student First
            </a>

        <?php endif; ?>

    </section>

    <!-- Display Calculated Results -->

    <section class="table-container">

        <h1>Student Results</h1>

        <div class="table-responsive">

            <table>

                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Total</th>
                        <th>Average</th>
                        <th>Grade</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $has_results = false;

                    foreach ($students as $student):

                        if (isset($student["average"])):
                            $has_results = true;
                    ?>

                        <tr>
                            <td>
                                <?php echo htmlspecialchars($student["student_id"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($student["full_name"]); ?>
                            </td>

                            <td>
                                <?php echo number_format($student["total"], 2); ?>
                            </td>

                            <td>
                                <?php echo number_format($student["average"], 2); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($student["grade"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($student["status"]); ?>
                            </td>
                        </tr>

                    <?php
                        endif;
                    endforeach;

                    if (!$has_results):
                    ?>

                        <tr>
                            <td colspan="6">
                                No results calculated yet.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

<footer>
    <p>© 2026 Student Result Management System</p>
</footer>

</body>
</html>
