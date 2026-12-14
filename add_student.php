
<?php
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = trim($_POST["student_id"]);
    $full_name = trim($_POST["full_name"]);
    $department = trim($_POST["department"]);
    $year = trim($_POST["year"]);
    $gender = trim($_POST["gender"]);

    if (
        empty($student_id) ||
        empty($full_name) ||
        empty($department) ||
        empty($year) ||
        empty($gender)
    ) {
        $message = "Please fill in all fields!";
    } else {

        if (!isset($_SESSION["students"])) {
            $_SESSION["students"] = [];
        }

        $exists = false;

        foreach ($_SESSION["students"] as $student) {
            if ($student["student_id"] == $student_id) {
                $exists = true;
                break;
            }
        }

        if ($exists) {
            $message = "Student ID already exists!";
        } else {

            $_SESSION["students"][] = [
                "student_id" => $student_id,
                "full_name" => $full_name,
                "department" => $department,
                "year" => $year,
                "gender" => $gender
            ];

            $message = "Student added successfully!";
        }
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
    <section class="form-container">

        <h1>Add New Student</h1>

        <?php if (!empty($message)): ?>
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="">

            <label>Student ID</label>
            <input type="text" name="student_id"
                placeholder="Enter Student ID" required>

            <label>Full Name</label>
            <input type="text" name="full_name"
                placeholder="Enter Full Name" required>

            <label>Department</label>
            <input type="text" name="department"
                placeholder="Enter Department" required>

            <label>Year</label>
            <select name="year" required>
                <option value="">Select Year</option>
                <option value="1">Year 1</option>
                <option value="2">Year 2</option>
                <option value="3">Year 3</option>
                <option value="4">Year 4</option>
                <option value="5">Year 5</option>
            </select>

            <label>Gender</label>
            <select name="gender" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <button type="submit" class="btn">
                Add Student
            </button>

        </form>

    </section>
</main>

<footer>
    <p>© 2026 Student Result Management System</p>
</footer>

</body>
</html>
