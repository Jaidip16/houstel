<?php
$conn = new mysqli("localhost", "root", "", "houstel_db");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $college = $_POST['college'];
    $contact = $_POST['contact'];
    $city = $_POST['city'];
    $gender = $_POST['gender'];
    $interests = strtolower(trim($_POST['interests'])); // Normalize

    // Insert new request
    $stmt = $conn->prepare("INSERT INTO homiee_requests (name, college_name, contact_no, city, gender, interests) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $college, $contact, $city, $gender, $interests);
    $stmt->execute();
    $new_id = $stmt->insert_id;

    // Fetch all other students
    $result = $conn->query("SELECT * FROM homiee_requests WHERE id != $new_id");
    while ($row = $result->fetch_assoc()) {
        // Match interests
        $input_interests = explode(',', $interests);
        $existing_interests = explode(',', strtolower($row['interests']));
        $matches = array_intersect(array_map('trim', $input_interests), array_map('trim', $existing_interests));
        $match_score = count($matches);

        if ($match_score > 0) {
            // Store match
            $stmtMatch = $conn->prepare("INSERT INTO homiee_matches (student1_id, student2_id, match_score) VALUES (?, ?, ?)");
            $stmtMatch->bind_param("iii", $new_id, $row['id'], $match_score);
            $stmtMatch->execute();
        }
    }

    header("Location: homiee_alerts.php?student_id=$new_id");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Find Homiee</title>
  <style>
    body { font-family: Arial; background: #fefefe; padding: 40px; }
    input, textarea, select { margin-bottom: 15px; padding: 10px; width: 100%; }
    button { background: #6c5ce7; color: white; padding: 12px; border: none; }
  </style>
</head>
<body>
  <h2>Find Your Homiee 🧑‍🤝‍🧑</h2>
  <form method="POST">
    <input name="name" placeholder="Your Name" required>
    <input name="college" placeholder="College Name" required>
    <input name="contact" placeholder="Contact Number" required>
    <input name="city" placeholder="City" required>
    <select name="gender" required>
      <option value="">Select Gender</option>
      <option>Male</option>
      <option>Female</option>
      <option>Other</option>
    </select>
    <textarea name="interests" placeholder="Enter interests (comma-separated like music,travel,sports)" required></textarea>
    <button type="submit">Submit & Find Match</button>
  </form>
</body>
</html>
