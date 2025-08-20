<?php
require_once 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$result_id = $data['result_id'] ?? null;
$score = $data['score'] ?? null;

if ($result_id !== null && is_numeric($score)) {
  $sql = "UPDATE Result_T SET score = ? WHERE result_id = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ii", $score, $result_id);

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
