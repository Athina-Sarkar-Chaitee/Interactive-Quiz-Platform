<?php
include 'db.php';

$sql = "SELECT name, email FROM User_T WHERE role = 'student'";
$result = $conn->query($sql);

$students = [];

if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $students[] = $row;
  }
}

header('Content-Type: application/json');
echo json_encode($students);
?>
