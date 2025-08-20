<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'];
$name = $data['name'];

$stmt = $conn->prepare("UPDATE User_T SET name = ? WHERE email = ?");
$stmt->bind_param("ss", $name, $email);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}
?>
