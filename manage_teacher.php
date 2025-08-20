<?php
require_once 'db.php';

$sql = "SELECT name, email FROM User_T WHERE role = 'teacher'";
$result = $conn->query($sql);

$teachers = [];

if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $teachers[] = $row;
  }
}

header('Content-Type: application/json');
echo json_encode($teachers);
$conn->close();
?>
