<?php
$conn = new mysqli("localhost", "root", "", "houstel_db");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Fetch property details
    $property = $conn->query("SELECT * FROM property WHERE id = $id")->fetch_assoc();

    // Fetch all additional images from property_images
    $images = $conn->query("SELECT image_path FROM property_images WHERE property_id = $id");
} else {
    echo "No property ID provided!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    
     <title>Property Details</title>
     <!-- Swiper CSS -->
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

      <!-- Swiper JS -->
      <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    
    
     <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

<div class="max-w-5xl mx-auto p-6">
    <h1 class="text-3xl font-bold mb-4"><?= htmlspecialchars($property['property_title']) ?></h1>

    <!-- 🌟 Main Image from property table -->
    <?php if (!empty($property['image'])): ?>
        <img src="uploads/<?= htmlspecialchars($property['image']) ?>" class="w-full max-h-[400px] object-cover mb-6 rounded shadow" alt="Main Property Image" />
    <?php endif; ?>

    <!-- 🖼️ Gallery from property_images table -->
   <?php if ($images->num_rows > 0): ?>
    <h2 class="text-xl font-semibold mb-4">Gallery</h2>
    <div class="swiper mySwiper mb-6">
        <div class="swiper-wrapper">
            <?php while ($img = $images->fetch_assoc()) { ?>
                <div class="swiper-slide">
                    <img src="<?= htmlspecialchars($img['image_path']) ?>" class="w-full h-64 object-cover rounded shadow" alt="Property Image">
                </div>
            <?php } ?>
        </div>

        <!-- Optional: navigation buttons -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>

        <!-- Optional: pagination dots -->
        <div class="swiper-pagination"></div>
    </div>
<?php endif; ?>


    <!-- 🏠 Property Info -->
    <div class="bg-white p-4 rounded shadow">
        <p><strong>Rent:</strong> ₹<?= htmlspecialchars($property['rent']) ?></p>
         <p><strong>city:</strong> ₹<?= htmlspecialchars($property['city']) ?></p>
        <p><strong>Location:</strong> <?= htmlspecialchars($property['location']) ?></p>
        <p><strong>Amenities:</strong> <?= htmlspecialchars($property['aminities']) ?></p>
        <p><strong>Rules:</strong> <?= htmlspecialchars($property['rules']) ?></p>
        <p><strong>Terms & Conditions:</strong> <?= htmlspecialchars($property['terms']) ?></p>
    </div>
</div>
<script>
  const swiper = new Swiper(".mySwiper", {
    loop: true,
    spaceBetween: 20,
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
  });
</script>

</body>
</html>
