<?php
require_once 'db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['email'], $data['name'])) {
  $email = $conn->real_escape_string($data['email']);
  $name = $conn->real_escape_string($data['name']);

  $sql = "UPDATE User_T SET name='$name' WHERE email='$email' AND role='teacher'";

  if ($conn->query($sql) === TRUE) {
    echo 'success';
  } else {
    echo 'error';
  }
} else {
  echo 'invalid';
}
$conn->close();
?>
