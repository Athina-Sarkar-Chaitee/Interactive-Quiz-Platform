<?php
require_once 'db.php';

$sql = "SELECT 
        r.result_id,
        u.name AS student_name,
        e.title AS exam_title,
        r.score,
        r.submitted_at
        FROM Result_T r
        JOIN User_T u ON r.student_mail = u.email
        JOIN Exam_T e ON r.exam_id = e.exam_id
        ORDER BY r.result_id DESC";

$result = $conn->query($sql);

$results = [];
$serial = 1;

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $row['serial'] = $serial++;   // serial for display
        $results[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($results);
$conn->close();
?>
