<?php
require_once 'db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['email'])) {
  $email = $conn->real_escape_string($data['email']);

  $sql = "DELETE FROM User_T WHERE email='$email' AND role='teacher'";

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
