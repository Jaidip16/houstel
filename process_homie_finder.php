<?php
$conn = new mysqli("localhost", "root", "", "houstel_db");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Collect form data
$name = $_POST['name'];
$college_name = $_POST['college_name'];
$contact_no = $_POST['contact_no'];
$city = $_POST['city'];
$gender = $_POST['gender'];
$interests = $_POST['interests'];

// Insert into database
$stmt = $conn->prepare("INSERT INTO homie_finder (name, college_name, contact_no, city, gender, interests) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $name, $college_name, $contact_no, $city, $gender, $interests);
$stmt->execute();

// Redirect to result page (or display confirmation)
echo "<script>alert('Alert created successfully! We’ll notify if someone matches your vibe.'); window.location.href='homie_finder.php';</script>";
?>
