<?php
require_once "db.php";

$roll = "2512019";
$newPassword = "12345";

$hash = password_hash($newPassword, PASSWORD_DEFAULT);

$sql = "UPDATE students SET password = ? WHERE roll_no = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $hash, $roll);
$stmt->execute();

echo $stmt->affected_rows > 0
    ? "Password updated successfully!"
    : "No row updated. Check roll number.";

$stmt->close();
$conn->close();
?>