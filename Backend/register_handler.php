<?php


require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $connection;

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $city = trim($_POST['city'] ?? '');
    $street = trim($_POST['street'] ?? '');

    if (empty($name) || empty($email) || empty($password) || empty($city) || empty($street)) {
        $_SESSION['register_error'] = "All identity and location fields are strictly required.";
        header("Location: ../Frontend/auth.php");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['register_error'] = "Please enter a valid email address.";
        header("Location: ../Frontend/auth.php");
        exit;
    }

    if ($password !== $confirm_password) {
        $_SESSION['register_error'] = "Passwords do not match. Please verify your input.";
        header("Location: ../Frontend/auth.php");
        exit;
    }

    if (strlen($password) < 8) {
        $_SESSION['register_error'] = "Password must be at least 8 characters long.";
        header("Location: ../Frontend/auth.php");
        exit;
    }

    $new_user_id = registerUser($name, $email, $password);

    if ($new_user_id) {
        // locations has no user_id column in the schema; link through users.location_id
        $safe_city = mysqli_real_escape_string($connection, $city);
        $safe_street = mysqli_real_escape_string($connection, $street);

        $loc_query = "INSERT INTO locations (city, street_name) VALUES ('$safe_city', '$safe_street')";

        if (mysqli_query($connection, $loc_query)) {
            $loc_id = mysqli_insert_id($connection);
            mysqli_query($connection, "UPDATE users SET location_id = '$loc_id' WHERE id = '$new_user_id'");
        }

        loginUser($email, $password);
        header("Location: ../Frontend/index.php");
        exit;
    } else {
        $_SESSION['register_error'] = "This email address is already associated with an active account.";
        header("Location: ../Frontend/auth.php");
        exit;
    }
}

header("Location: ../Frontend/auth.php");
exit;
?>
