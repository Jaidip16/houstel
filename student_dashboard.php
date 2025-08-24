<?php
$conn = new mysqli("localhost", "root", "", "houstel_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$selected_city = isset($_GET['city']) ? $_GET['city'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

// ------------------- PROPERTY QUERY -------------------
$property_sql = "SELECT * FROM property WHERE 1=1";
$property_params = [];
$property_types = "";

// City filter
if (!empty($selected_city)) {
    $property_sql .= " AND city = ?";
    $property_params[] = $selected_city;
    $property_types .= "s";
}

// Location search filter
if (!empty($search)) {
    $searchLike = "%$search%";
    $property_sql .= " AND location LIKE ?";
    $property_params[] = $searchLike;
    $property_types .= "s";
}

// Prepare & execute
$stmt = $conn->prepare($property_sql);
if (!empty($property_params)) {
    $stmt->bind_param($property_types, ...$property_params);
}
$stmt->execute();
$properties = $stmt->get_result();
$stmt->close();


// ------------------- MESS QUERY -------------------
$mess_sql = "SELECT * FROM mess_details WHERE 1=1";
$mess_params = [];
$mess_types = "";

// City filter
if (!empty($selected_city)) {
    $mess_sql .= " AND city = ?";
    $mess_params[] = $selected_city;
    $mess_types .= "s";
}

// Location search filter
if (!empty($search)) {
    $searchLike = "%$search%";
    $mess_sql .= " AND location LIKE ?";
    $mess_params[] = $searchLike;
    $mess_types .= "s";
}

// Prepare & execute
$stmt2 = $conn->prepare($mess_sql);
if (!empty($mess_params)) {
    $stmt2->bind_param($mess_types, ...$mess_params);
}
$stmt2->execute();
$mess_services = $stmt2->get_result();
$stmt2->close();


?>



<!DOCTYPE html>
<html lang="en">
<head>
  
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Student Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- SwiperJS for image slider -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  <style>
    .swiper {
      width: 100%;
      height: 200px;
    }
    .swiper-slide img {
      object-fit: cover;
      width: 100%;
      height: 100%;
      border-radius: 10px;
    }
    .swiper-button-next, .swiper-button-prev {
  color: #ff7f00;
}

</style>

<div class="search-container">
    <form method="GET" action="student_dashboard.php" class="search-box">
        <input type="text" 
               name="search" 
               placeholder="🔍 Search by area, colony, location..." 
               value="<?php echo htmlspecialchars($search ?? '', ENT_QUOTES); ?>">
        <button type="submit">🔍</button>
    </form>
</div>

  </style>
</head>
<body class="bg-gray-100 font-sans">

  <header class="bg-gradient-to-r from-pink-500 to-purple-600 text-white text-center p-4 text-2xl font-bold shadow-lg";>
  Student Dashboard
</header>

    Student Dashboard

    <!-- 🌆 City & Search Form -->
<!-- 🌆 City & Search Form -->
<form method="GET" action="student_dashboard.php" class="flex justify-center items-center gap-3 my-6 w-full max-w-3xl mx-auto">
  
  <!-- City Dropdown -->
  <select name="city" id="city" class="p-3 border rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500">
    <option value="">-- Select City --</option>
    <option value="Nashik" <?= ($selected_city == 'Nashik') ? 'selected' : '' ?>>Nashik</option>
    <option value="Pune" <?= ($selected_city == 'Pune') ? 'selected' : '' ?>>Pune</option>
    <option value="Mumbai" <?= ($selected_city == 'Mumbai') ? 'selected' : '' ?>>Mumbai</option>
    <option value="Nagpur" <?= ($selected_city == 'Nagpur') ? 'selected' : '' ?>>Nagpur</option>
    <option value="Ahmedabad" <?= ($selected_city == 'Ahmedabad') ? 'selected' : '' ?>>Ahmedabad</option>
    <option value="Delhi" <?= ($selected_city == 'Delhi') ? 'selected' : '' ?>>Delhi</option>
    <option value="Bengaluru" <?= ($selected_city == 'Bengaluru') ? 'selected' : '' ?>>Bengaluru</option>
    <option value="Chennai" <?= ($selected_city == 'Chennai') ? 'selected' : '' ?>>Chennai</option>
    <option value="Hyderabad" <?= ($selected_city == 'Hyderabad') ? 'selected' : '' ?>>Hyderabad</option>
    <option value="Kolkata" <?= ($selected_city == 'Kolkata') ? 'selected' : '' ?>>Kolkata</option>
  </select>

  <!-- 🔍 Search Bar -->
  <div class="relative w-full">
    <input 
      type="text" 
      name="search" 
      placeholder="🔍 Search by area, colony, location..." 
      value="<?php echo htmlspecialchars($search ?? '', ENT_QUOTES); ?>"
      class="w-full p-3 pl-10 border rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500"
    >
    <span class="absolute left-3 top-3.5 text-gray-500">🔍</span>
  </div>

  <!-- Button -->
  <button type="submit" 
    class="bg-gradient-to-r from-pink-500 to-purple-600 text-white px-5 py-3 rounded-lg shadow-md hover:scale-105 transform transition">
    Search
  </button>
</form>



  </header>
  

  <main class="p-6 max-w-6xl mx-auto space-y-12">

    <!-- Properties -->
    <section>
      <h2 class="text-2xl font-bold mb-6">Available Properties</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php while ($row = $properties->fetch_assoc()): ?>
        <div class="bg-white p-4 rounded-lg shadow-lg">
          
          <!-- 🖼️ Image Carousel -->
          <?php
            $pid = $row['id'];
            $imgRes = $conn->query("SELECT image_path FROM property_images WHERE property_id = $pid");
          ?>
          <?php if ($imgRes && $imgRes->num_rows > 0): ?>
            <div class="swiper mySwiper mb-3">
              <div class="swiper-wrapper">
                <?php while ($img = $imgRes->fetch_assoc()): ?>
                  <div class="swiper-slide">
                    <img src="uploads/<?= htmlspecialchars($img['image_path']) ?>" alt="Property Image">
                  </div>
                <?php endwhile; ?>
              </div>
              <div class="swiper-pagination"></div>
              <div class="swiper-button-prev"></div>
              <div class="swiper-button-next"></div>
            </div>
          <?php endif; ?>

          <h3 class="text-xl font-semibold mb-1"><?= htmlspecialchars($row['property_title']) ?></h3>
          <p><strong>Rent:</strong> ₹<?= htmlspecialchars($row['rent']) ?></p>
          <p><strong>Location:</strong> <?= htmlspecialchars($row['location']) ?></p>
          <p><strong>Amenities:</strong> <?= htmlspecialchars($row['amenities']) ?></p>
          <p><strong>Rules:</strong> <?= htmlspecialchars($row['rules']) ?></p>
          <p><strong>Terms:</strong> <?= htmlspecialchars($row['terms']) ?></p>

          <a href="property_details.php?id=<?= $row['id'] ?>" class="text-blue-600 underline mt-2 block">View Details</a>
          <form method="POST" action="inquire.php" class="mt-3">
            <input type="hidden" name="type" value="property">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <button class="bg-orange-600 text-white px-4 py-2 mt-2 rounded hover:bg-orange-700">Inquire</button>
          </form>
        </div>
        <?php endwhile; ?>
      </div>
    </section>

    <!-- Mess Services -->
    <section>
      <h2 class="text-2xl font-bold mb-6">Available Mess Services</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php while ($row = $mess_services->fetch_assoc()): ?>
        <div class="bg-white p-4 rounded-lg shadow-lg">
          <h3 class="text-xl font-semibold mb-1"><?= htmlspecialchars($row['mess_name']) ?></h3>
          <p><strong>Location:</strong> <?= htmlspecialchars($row['location']) ?></p>
          <p><strong>Daily Charges:</strong> ₹<?= htmlspecialchars($row['per_day_charges']) ?></p>
          <p><strong>Monthly Charges:</strong> ₹<?= htmlspecialchars($row['monthly_charges']) ?></p>
           <p><strong>city:</strong> <?= htmlspecialchars($row['city']) ?></p>
          
           <form method="POST" action="inquire.php" class="mt-3">
            <input type="hidden" name="type" value="mess">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <button class="bg-orange-600 text-white px-4 py-2 mt-2 rounded hover:bg-orange-700">Inquire</button>
          </form>
        </div>
        <?php endwhile; ?>
      </div>
    </section>

  </main>

  <!-- SwiperJS Init -->
  
 <script>
 
  document.querySelectorAll('.mySwiper').forEach((el) => {
    new Swiper(el, {
      loop: true,
      speed: 800, // 🔁 transition speed in milliseconds
      autoplay: {
        delay: 3000, // ⏱️ time between slides
        disableOnInteraction: false
      },
      pagination: {
        el: el.querySelector('.swiper-pagination'),
        clickable: true,
      },
      navigation: {
        nextEl: el.querySelector('.swiper-button-next'),
        prevEl: el.querySelector('.swiper-button-prev'),
      },
    });
  });
</script>






</body>
</html>
