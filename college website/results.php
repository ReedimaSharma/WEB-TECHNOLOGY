
<?php
session_start();

if (!isset($_SESSION["student"])) {
    header("Location: login.php");
    exit();
}

$student = $_SESSION["student"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GCET Jammu - My Results</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="dashboard-header">
    <div class="dashboard-logo">
        <img src="college.jpg" alt="GCET Logo">
        <div>
            <h2>GCET Jammu</h2>
            <p>Student Portal</p>
        </div>
    </div>

    <div class="student-top">
        <span>Welcome, <?php echo htmlspecialchars($student["name"]); ?></span>
        <span>Roll No: <?php echo htmlspecialchars($student["roll"]); ?></span>
    </div>
</header>

<div class="dashboard-container">

    <aside class="sidebar">
        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">My Profile</a>
        <a href="courses.php">My Courses</a>
        <a href="results.php">My Results</a>
        <a href="notice.php">Notice Board</a>
        <a href="logout.php">Logout</a>
    </aside>

    <main class="dashboard-main">

        <h1>My Results</h1>
        <p>View your semester examination results.</p>

        <div class="dashboard-section">
            <div class="personal-info">
                <h3>Result Summary</h3>

                <p><b>Student Name:</b>
                    <?php echo htmlspecialchars($student["name"]); ?>
                </p>

                <p><b>Roll No:</b>
                    <?php echo htmlspecialchars($student["roll"]); ?>
                </p>

                <p><b>Branch:</b>
                    <?php echo htmlspecialchars($student["branch"]); ?>
                </p>

                <p><b>Semester:</b>
                    <?php echo htmlspecialchars($student["semester"]); ?>
                </p>
            </div>
        </div>

        <div class="personal-info">
            <h3>Examination Results</h3>

            <table class="result-table">
                <thead>
                    <tr>
                        <th>S.No.</th>
                        <th>Semester</th>
                        <th>Exam Type</th>
                        <th>Percentage</th>
                        <th>CGPA</th>
                        <th>Status</th>
                        <th>View</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>1st Semester</td>
                        <td>Regular</td>
                        <td>Not Declared</td>
                        <td>—</td>
                        <td>Pending</td>
                        <td>—</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </main>
</div>

</body>
</html>
