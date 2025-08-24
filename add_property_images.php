<!-- add_property_images.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Images to Property</title>
</head>
<body>

<h2>Add Images to Property</h2>

<form action="save_images.php" method="POST" enctype="multipart/form-data">
    <label>Property ID:</label><br>
    <input type="number" name="property_id" required><br><br>

    <label>Upload Property Images:</label><br>
    <input type="file" name="images[]" multiple required><br><br>

    <button type="submit">Upload</button>
</form>

</body>
</html>
