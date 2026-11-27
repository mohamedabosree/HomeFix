<?php


require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isLoggedIn()) {
    header("Location: ../Frontend/auth.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $connection;
    $u_id = (int)$_SESSION['user_id'];

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $street = trim($_POST['street'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($email) || empty($city) || empty($street)) {
        $_SESSION['profile_error'] = "Identity, city, and street name fields cannot be empty.";
        header("Location: ../Frontend/profile.php");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['profile_error'] = "Please enter a valid email address.";
        header("Location: ../Frontend/profile.php");
        exit;
    }

    $safe_name = mysqli_real_escape_string($connection, $name);
    $safe_email = mysqli_real_escape_string($connection, $email);
    $safe_city = mysqli_real_escape_string($connection, $city);
    $safe_street = mysqli_real_escape_string($connection, $street);

    $user_query = "UPDATE users SET name = '$safe_name', email = '$safe_email'";

    if (!empty($password)) {
        if ($password !== $confirm_password) {
            $_SESSION['profile_error'] = "Security update failed: Passwords do not match.";
            header("Location: ../Frontend/profile.php");
            exit;
        }
        if (strlen($password) < 8) {
            $_SESSION['profile_error'] = "Password must be at least 8 characters long.";
            header("Location: ../Frontend/profile.php");
            exit;
        }
        $safe_pass = mysqli_real_escape_string($connection, password_hash($password, PASSWORD_DEFAULT));
        $user_query .= ", password = '$safe_pass'";
    }

    $user_query .= " WHERE id = '$u_id'";

    if (mysqli_query($connection, $user_query)) {

        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;

        // locations has no user_id column in the schema; link through users.location_id
        $loc_check = mysqli_query($connection, "SELECT location_id FROM users WHERE id = '$u_id'");
        $loc_row = mysqli_fetch_assoc($loc_check);
        $loc_id = $loc_row['location_id'] ?? null;

        if ($loc_id) {
            $loc_query = "UPDATE locations SET city = '$safe_city', street_name = '$safe_street' WHERE location_id = '$loc_id'";
        } else {
            $loc_query = "INSERT INTO locations (city, street_name) VALUES ('$safe_city', '$safe_street')";
        }

        if (mysqli_query($connection, $loc_query)) {
            if (!$loc_id) {
                $new_loc = mysqli_insert_id($connection);
                mysqli_query($connection, "UPDATE users SET location_id = '$new_loc' WHERE id = '$u_id'");
            }
            $_SESSION['profile_success'] = "Profile configuration and geographic parameters updated successfully.";
        } else {
            $_SESSION['profile_error'] = "Identity saved, but location parameters failed to update.";
        }
    } else {
        $_SESSION['profile_error'] = "System error: Email might already be assigned to another account.";
    }

    header("Location: ../Frontend/profile.php");
    exit;
}

header("Location: ../Frontend/profile.php");
exit;
?>
