
<?php
session_start();

$students = $_SESSION["students"] ?? [];

$total_students = count($students);

$passed_students = 0;
$failed_students = 0;
$not_calculated = 0;

foreach ($students as $student) {

    if (!isset($student["status"])) {

        $not_calculated++;

    } elseif ($student["status"] === "Pass") {

        $passed_students++;

    } else {

        $failed_students++;
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Result Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header -->
    <header>
        <h2>Student Result System</h2>

        <nav>
            <a href="index.php">Home</a>
            <a href="add_student.php">Add Student</a>
            <a href="view_students.php">View Students</a>
            <a href="search_student.php">Search</a>
            <a href="student_performance.php">Performance</a>
            <a href="delete_student.php">Delete Student</a>
        </nav>
    </header>

    <!-- Main Content -->
    <main>

        <section class="welcome">
            <h1>Welcome to Student Result Management System</h1>

            <p>
                Manage student information and academic
                results easily and efficiently.
            </p>

            <a href="add_student.php" class="btn">
                Add New Student
            </a>
        </section>
<!-- 
dashbord -->
<div class="dashboard">

    <div class="card">
        <h3>Total Students</h3>
        <h2><?php echo $total_students; ?></h2>
    </div>

    <div class="card">
        <h3>Passed Students</h3>
        <h2><?php echo $passed_students; ?></h2>
    </div>

    <div class="card">
        <h3>Failed Students</h3>
        <h2><?php echo $failed_students; ?></h2>
    </div>

    <div class="card">
        <h3>Not Calculated</h3>
        <h2><?php echo $not_calculated; ?></h2>
    </div>

</div>


    </main>

    <!-- Footer -->
    <footer>
        <p>
            &copy; 2026 Student Result Management System.
            All Rights Reserved.
        </p>
    </footer>

</body>
</html>
