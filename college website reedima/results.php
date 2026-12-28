php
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
    <h2>GCET Jammu</h2>
    <a href="logout.php">Logout</a>
</header>

<div class="dashboard-container">

    <aside class="sidebar">
        <h3>Student Portal</h3>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="profile.php">My Profile</a></li>
            <li><a href="courses.php">My Courses</a></li>
            <li><a href="results.php" class="active">My Results</a></li>
            <li><a href="notice.php">Notices</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </aside>

    <main class="main-content">

        <h1>My Results</h1>

        <h3>Student Details</h3>

        <p><strong>Name:</strong>
            <?php echo htmlspecialchars($student["name"]); ?>
        </p>

        <p><strong>Roll Number:</strong>
            <?php echo htmlspecialchars($student["roll"]); ?>
        </p>

        <p><strong>Branch:</strong>
            <?php echo htmlspecialchars($student["branch"]); ?>
        </p>

        <p><strong>Semester:</strong>
            <?php echo htmlspecialchars($student["semester"]); ?>
        </p>

        <h2>Result Details</h2>

        <table>
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Result Status</th>
                    <th>Remarks</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Data Structures</td>
                    <td>Pending</td>
                    <td>Awaiting Declaration</td>
                </tr>

                <tr>
                    <td>Database Management System</td>
                    <td>Pending</td>
                    <td>Awaiting Declaration</td>
                </tr>

                <tr>
                    <td>Object Oriented Programming</td>
                    <td>Pending</td>
                    <td>Awaiting Declaration</td>
                </tr>

                <tr>
                    <td>Computer Organization</td>
                    <td>Pending</td>
                    <td>Awaiting Declaration</td>
                </tr>
            </tbody>
        </table>

    </main>

</div>

</body>
</html>
