<?php
$conn = new mysqli("localhost", "root", "", "houstel_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $user_type = $_POST['user_type'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // ✅ Check for duplicate email
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        echo "❌ Email already registered!";
        exit();
    }

    // ✅ Insert new user
    $stmt = $conn->prepare("INSERT INTO users (user_type, name, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $user_type, $name, $email, $password);

     if ($stmt->execute()) {
        // ✅ Redirect to login page after successful registration
        header("Location: login.html");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    if ($stmt->execute()) {
        echo "✅ Account created successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $check->close();
}

$conn->close();
?>
