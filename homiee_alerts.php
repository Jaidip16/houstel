<?php
$conn = new mysqli("localhost", "root", "", "houstel_db");
$student_id = $_GET['student_id'];

// Get matches
$result = $conn->query("SELECT hr.* FROM homiee_matches hm 
JOIN homiee_requests hr ON hm.student2_id = hr.id 
WHERE hm.student1_id = $student_id ORDER BY hm.match_score DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Your Homiee Matches</title>
  <style>
    body { font-family: Arial; padding: 20px; background: #f0f0f0; }
    .card { background: white; padding: 15px; margin-bottom: 10px; border-radius: 8px; }
    .card h3 { margin-top: 0; }
  </style>
</head>
<body>
  <h2>Your Potential Homiees 💡</h2>

  <?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="card">
        <h3><?= htmlspecialchars($row['name']) ?> (<?= htmlspecialchars($row['gender']) ?>)</h3>
        <p><strong>College:</strong> <?= htmlspecialchars($row['college_name']) ?></p>
        <p><strong>City:</strong> <?= htmlspecialchars($row['city']) ?></p>
        <p><strong>Contact:</strong> <?= htmlspecialchars($row['contact_no']) ?></p>
        <p><strong>Interests:</strong> <?= htmlspecialchars($row['interests']) ?></p>
        <strong style="color: green;">✨ Vibe Match Found!</strong>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p>No matches found yet. Check back later!</p>
  <?php endif; ?>
</body>
</html>
