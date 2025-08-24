
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php
$connection = new mysqli("localhost", "root", "", "houstel_db");

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mess_name = $_POST['mess_name'];
    $location = $_POST['location'];
    $per_day_charges = $_POST['per_day_charges'];
    $monthly_charges = $_POST['monthly_charges'];
    $menu_options = $_POST['menu_options'];
    $terms = $_POST['terms'];
    $city = $_POST['city'];

    $stmt = $connection->prepare("INSERT INTO mess_details (mess_name,  location, per_day_charges, monthly_charges, menu_options, terms, city) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssddss", $mess_name, $location, $per_day_charges, $monthly_charges, $menu_options, $terms ,$city);

    if ($stmt->execute()) {
        echo "<script>alert('Mess details added successfully!'); window.location.href='food_provider_dashboard.html';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$connection->close();
?>
