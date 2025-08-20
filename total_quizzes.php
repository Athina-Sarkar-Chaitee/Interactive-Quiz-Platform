<?php
include 'db.php';

// Fetch exams and count questions dynamically
$sql = "SELECT exam_id, title, duration_minutes, created_at FROM Exam_T ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $serial = 1;
    while ($row = $result->fetch_assoc()) {
        // Count questions from Question_T
        $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM Question_T WHERE exam_id = ?");
        $stmt->bind_param("i", $row['exam_id']);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $total_questions = $res['total'];
        $stmt->close();

        echo "<tr>";
        echo "<td>" . $serial++ . "</td>";
        echo "<td>" . htmlspecialchars($row["title"]) . "</td>";
        echo "<td>" . $total_questions . "</td>";
        echo "<td>" . $row["duration_minutes"] . "</td>";
        echo "<td>" . $row["created_at"] . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5' class='text-center'>No quizzes found</td></tr>";
}

$conn->close();
?>
