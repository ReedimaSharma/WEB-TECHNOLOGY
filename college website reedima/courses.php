```php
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
    <title>GCET Jammu - My Courses</title>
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
            <li><a href="courses.php" class="active">My Courses</a></li>
            <li><a href="results.php">My Results</a></li>
            <li><a href="notice.php">Notices</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <h1>My Courses</h1>

        <p>
            Welcome,
            <?php echo htmlspecialchars($student["name"]); ?>
        </p>

        <p>
            Branch:
            <?php echo htmlspecialchars($student["branch"]); ?>
        </p>

        <p>
            Semester:
            <?php echo htmlspecialchars($student["semester"]); ?>
        </p>

        <h2>Course Details</h2>

        <table>
            <thead>
                <tr>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th>Credits</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>CS301</td>
                    <td>Data Structures</td>
                    <td>4</td>
                </tr>
                <tr>
                    <td>CS302</td>
                    <td>Database Management System</td>
                    <td>4</td>
                </tr>
                <tr>
                    <td>CS303</td>
                    <td>Object Oriented Programming</td>
                    <td>4</td>
                </tr>
                <tr>
                    <td>CS304</td>
                    <td>Computer Organization</td>
                    <td>3</td>
                </tr>
                <tr>
                    <td>CS305</td>
                    <td>Mathematics</td>
                    <td>3</td>
                </tr>
            </tbody>
        </table>
    </main>
</div>

</body>
</html>
```