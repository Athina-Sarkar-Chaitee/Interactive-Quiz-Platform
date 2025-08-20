<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'];

$stmt = $conn->prepare("DELETE FROM User_T WHERE email = ?");
$stmt->bind_param("s", $email);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}
?>
