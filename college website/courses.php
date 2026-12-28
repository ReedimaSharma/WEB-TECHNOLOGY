<?php
session_start();

echo "<pre>";
echo "Session ID: ";
echo session_id();
echo "\nSession Data:\n";
var_dump($_SESSION);
echo "</pre>";

exit();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - GCET Jammu</title>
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

        <h1>My Courses</h1>
        <p>View your enrolled courses for the current semester.</p>

        <div class="personal-info">
            <h3>Course Details</h3>

            <p><b>Name:</b>
                <?php echo htmlspecialchars($student["name"]); ?>
            </p>

            <p><b>Roll Number:</b>
                <?php echo htmlspecialchars($student["roll"]); ?>
            </p>

            <p><b>Branch:</b>
                <?php echo htmlspecialchars($student["branch"]); ?>
            </p>

            <p><b>Semester:</b>
                <?php echo htmlspecialchars($student["semester"]); ?>
            </p>
        </div>

        <div class="personal-info">
            <h3>My Course Details</h3>

            <table class="courses-table">
                <thead>
                    <tr>
                        <th>S.No.</th>
                        <th>Course Name</th>
                        <th>Course Code</th>
                        <th>Credits</th>
                    </tr>
                </thead>

                <tbody>
                    <tr><td>1</td><td>Engineering Mathematics</td><td>—</td><td>—</td></tr>
                    <tr><td>2</td><td>Applied Engineering Physics</td><td>—</td><td>—</td></tr>
                    <tr><td>3</td><td>Programming in C</td><td>—</td><td>—</td></tr>
                    <tr><td>4</td><td>Basic Electronics Engineering</td><td>—</td><td>—</td></tr>
                    <tr><td>5</td><td>Engineering Drawing</td><td>—</td><td>—</td></tr>
                    <tr><td>6</td><td>Universal Human Values</td><td>—</td><td>—</td></tr>
                </tbody>
            </table>
        </div>

    </main>
</div>

</body>
</html>
```