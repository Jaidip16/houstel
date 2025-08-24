<?php
// Fetch interested students data from the database
$conn = new mysqli("localhost", "root", "", "houstel_db");
$students = [];

if (!$conn->connect_error) {
    $result = $conn->query("SELECT * FROM interested_students ORDER BY id DESC");
    if ($result) {
        $students = $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Owner Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-cover bg-center bg-no-repeat min-h-screen" style="background-image: url('uploads/propertybackground.jpg');">


    <h1 class="text-3xl font-bold mb-6 text-center">Rental Owner Dashboard</h1>

    <!-- Add Property Form -->
    <div class="bg-white rounded-lg shadow p-6 mb-8 max-w-3xl mx-auto">
        <h2 class="text-xl font-semibold mb-4">Add Property Details</h2>
        <form action="add_property.php" method="POST" enctype="multipart/form-data">
            <div class="mb-4">
                <input type="text" name="property_title" placeholder="Property Title" required class="w-full p-2 border rounded">
            </div>
            <div class="mb-4">
                <input type="number" name="rent" placeholder="Rent (₹)" required class="w-full p-2 border rounded">
            </div>
            <div class="mb-4">
                <input type="text" name="city" placeholder="city" required class="w-full p-2 border rounded">
            </div>
            <div class="mb-4">
                <input type="text" name="location" placeholder="Location" required class="w-full p-2 border rounded">
            </div>
            <div class="mb-4">
                <!-- ✅ Accept all image formats and allow multiple uploads -->
                <input type="file" name="property_images[]" accept="image/*" multiple class="w-full p-2 border rounded">
            </div>
            <div class="mb-4">
                <textarea name="amenities" rows="2" placeholder="Amenities" required class="w-full p-2 border rounded"></textarea>
            </div>
            <div class="mb-4">
                <textarea name="rules" rows="2" placeholder="Rules" required class="w-full p-2 border rounded"></textarea>
            </div>
            <div class="mb-4">
                <textarea name="terms" rows="2" placeholder="Terms & Conditions" required class="w-full p-2 border rounded"></textarea>
            </div>
            <button type="submit" class="bg-orange-600 text-white px-4 py-2 rounded hover:bg-orange-700">Add Property</button>
        </form>
    </div>

    <!-- Interested Students -->
    <div class="bg-white rounded-lg shadow p-6 max-w-4xl mx-auto">
        <h2 class="text-xl font-semibold mb-4">Interested Students</h2>
        <?php if (count($students) > 0): ?>
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-4 py-2 text-left">Name</th>
                        <th class="px-4 py-2 text-left">Contact</th>
                        <th class="px-4 py-2 text-left">Message</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($students as $student): ?>
                    <tr>
                        <td class="px-4 py-2"><?= htmlspecialchars($student['name']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($student['contact']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($student['message']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-gray-600">No inquiries yet.</p>
        <?php endif; ?>
    </div>

</body>
</html>
