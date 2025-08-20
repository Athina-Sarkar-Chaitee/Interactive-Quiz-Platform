<?php
include 'db.php';

header('Content-Type: application/json');

// Fetch students only and calculate their average score
$sql = "
SELECT u.name, u.email, ROUND(AVG(r.score), 2) AS avg_score
FROM User_T u
LEFT JOIN Result_T r ON u.email = r.student_mail
WHERE u.role = 'student'
GROUP BY u.email
ORDER BY u.name ASC
";

$result = $conn->query($sql);

$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

echo json_encode($students);
$conn->close();
?>



