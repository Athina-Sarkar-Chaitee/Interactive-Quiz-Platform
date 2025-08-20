<?php
header('Content-Type: application/json');
include 'db.php';

// Query students by registration date
$sql_students = "SELECT DATE(created_at) AS date, COUNT(*) AS count FROM User_T WHERE role = 'student' GROUP BY DATE(created_at)";
$result_students = $conn->query($sql_students);

$data = [];
if ($result_students && $result_students->num_rows > 0) {
    while ($row = $result_students->fetch_assoc()) {
        $data[] = [
            'date' => $row['date'],
            'type' => 'student',
            'count' => $row['count']
        ];
    }
}

// Query exams by created date
$sql_exams = "SELECT DATE(created_at) AS date, COUNT(*) AS count FROM Exam_T GROUP BY DATE(created_at)";
$result_exams = $conn->query($sql_exams);

if ($result_exams && $result_exams->num_rows > 0) {
    while ($row = $result_exams->fetch_assoc()) {
        $data[] = [
            'date' => $row['date'],
            'type' => 'exam',
            'count' => $row['count']
        ];
    }
}

$conn->close();
echo json_encode($data);
?>
