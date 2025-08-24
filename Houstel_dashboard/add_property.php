<?php
$conn = new mysqli("localhost", "root", "", "houstel_db");

// 1. Get form values
$property_title = $_POST['property_title'];
$rent = $_POST['rent'];
$city = $_POST['city'];
$location = $_POST['location'];
$amenities = $_POST['amenities'];
$rules = $_POST['rules'];
$terms = $_POST['terms'];


// 2. Insert into property table
$stmt = $conn->prepare("INSERT INTO property (property_title, rent, city , location, amenities, rules, terms) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sisssss", $property_title, $rent, $city, $location, $amenities, $rules, $terms);
$stmt->execute();
$property_id = $stmt->insert_id; // 👈 get the last inserted property id

// 3. Handle image uploads
$uploadDir = "uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

foreach ($_FILES['property_images']['tmp_name'] as $key => $tmp_name) {
    $originalName = basename($_FILES['property_images']['name'][$key]);
    $uniqueName = time() . '_' . $originalName;
    $targetPath = $uploadDir . $uniqueName;

    if (move_uploaded_file($tmp_name, $targetPath)) {
        // Insert image path into property_images table
        $stmtImg = $conn->prepare("INSERT INTO property_images (property_id, image_path) VALUES (?, ?)");
        $stmtImg->bind_param("is", $property_id, $uniqueName); // Save just the file name, not full path
        $stmtImg->execute();
    }
}

echo "<script>alert('Property and images added successfully'); window.location.href='owner_dashboard.php';</script>";
?>
