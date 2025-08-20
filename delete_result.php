<?php
require_once 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$result_id = $data['result_id'] ?? null;

if ($result_id !== null) {
  $sql = "DELETE FROM Result_T WHERE result_id = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $result_id);

  if ($stmt->execute()) {
    echo 'success';
  } else {
    echo 'fail';
  }

  $stmt->close();
} else {
  echo 'invalid';
}

$conn->close();
?>
