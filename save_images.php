<?php
$conn = new mysqli("localhost", "root", "", "houstel_db");

$property_id = $_POST['property_id'];
$uploadDir = 'uploads/';

// Allowed MIME types
$allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp', 'image/svg+xml'];

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

foreach ($_FILES['images']['tmp_name'] as $index => $tmpName) {
    $fileName = basename($_FILES['images']['name'][$index]);
    $fileType = mime_content_type($tmpName); // Get MIME type
    $safeFileName = time() . '_' . preg_replace("/[^a-zA-Z0-9\._-]/", "", $fileName);
    $targetFile = $uploadDir . $safeFileName;

    if (in_array($fileType, $allowedTypes)) {
        if (move_uploaded_file($tmpName, $targetFile)) {
            // Store only the file name, not full path
            $stmt = $conn->prepare("INSERT INTO property_images (property_id, image_path) VALUES (?, ?)");
            $stmt->bind_param("is", $property_id, $safeFileName);
            $stmt->execute();
        }
    } else {
        echo "<script>alert('Invalid file type: " . htmlspecialchars($fileType) . "');</script>";
    }
}

echo "<script>alert('Images uploaded successfully'); window.location.href='add_property_images.php';</script>";
?>
