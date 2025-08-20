<?php
header('Content-Type: application/json');
include 'db.php';

// Check database connection
if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Query: Count users by date & role (only student/teacher)
$sql = "
    SELECT DATE(created_at) AS date, role, COUNT(*) AS count
    FROM User_T
    WHERE role IN ('student', 'teacher')
    GROUP BY DATE(created_at), role
    ORDER BY DATE(created_at) ASC
";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode(['error' => $conn->error]);
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    // Ensure count is integer
    $row['count'] = (int)$row['count'];
    $data[] = $row;
}

// Output JSON
echo json_encode($data);

// Close connection
$conn->close();
?>
