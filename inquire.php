<?php
$conn = new mysqli("localhost", "root", "", "houstel_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$type = $_POST['type'] ?? '';
$reference_id = $_POST['id'] ?? 0;
$student_id = 1; // This should be dynamic once login is implemented.

if ($type && $reference_id > 0) {
    $stmt = $conn->prepare("INSERT INTO inquiries (student_id, type, reference_id) VALUES (?, ?, ?)");
    $stmt->bind_param("isi", $student_id, $type, $reference_id);
    $stmt->execute();

    echo "<script>alert('Inquiry submitted successfully!'); window.location.href='student_dashboard.php';</script>";
} else {
    echo "<script>alert('Invalid data.'); window.location.href='student_dashboard.php';</script>";
}
?>
