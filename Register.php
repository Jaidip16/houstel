<?php
$conn = new mysqli("localhost", "root", "", "houstel_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_type = $_POST['user_type'] ?? '';
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validate user_type
    if (!in_array($user_type, ['student', 'rental', 'food'])) {
        echo "❌ Unknown user type selected.";
        exit();
    }

    // Fetch user by email and type
    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ? AND user_type = ?");
    $stmt->bind_param("ss", $email, $user_type);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check result
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            // Redirect based on role
            if ($user_type === 'student') {
                header("Location: student_dashboard.php");
            } elseif ($user_type === 'rental') {
                header("Location: Houstel_dashboard/owner_dashboard.php");
            } elseif ($user_type === 'food') {
                header("Location: food_provider_dashboard.html");
            }
            exit();
        } else {
            echo "❌ Incorrect password.";
        }
    } else {
        echo "❌ No user found with that email and user type.";
    }

    $stmt->close();
}

$conn->close();
?>
