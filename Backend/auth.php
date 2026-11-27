<?php


require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function loginUser($email, $password) {
    global $connection;
    $safe_email = mysqli_real_escape_string($connection, $email);

    $query = "SELECT id, name, email, role, picture, password FROM users WHERE email = '$safe_email' LIMIT 1";
    $result = mysqli_query($connection, $query);

    if (!$result || !($row = mysqli_fetch_assoc($result))) {
        $_SESSION["Login"] = "NO";
        return false;
    }

    $stored = $row['password'];
    $valid = false;

    if (password_verify($password, $stored)) {
        // Modern hashed password
        $valid = true;
    } elseif (hash_equals($stored, $password)) {
        // Legacy plaintext password: accept once, then upgrade to a secure hash
        $valid = true;
        $new_hash = mysqli_real_escape_string($connection, password_hash($password, PASSWORD_DEFAULT));
        $uid = (int)$row['id'];
        mysqli_query($connection, "UPDATE users SET password = '$new_hash' WHERE id = '$uid'");
    }

    if ($valid) {
        session_regenerate_id(true);

        $_SESSION["Login"] = "YES";
        $_SESSION["datetime"] = date("h:i:s - D, d/M/Y");

        $_SESSION['user_id'] = $row['id'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['picture'] = $row['picture'] ?? 'default.png';
        return true;
    }

    $_SESSION["Login"] = "NO";
    return false;
}

function registerUser($name, $email, $password) {
    global $connection;
    $safe_name = mysqli_real_escape_string($connection, $name);
    $safe_email = mysqli_real_escape_string($connection, $email);
    $safe_pass = mysqli_real_escape_string($connection, password_hash($password, PASSWORD_DEFAULT));

    $check = mysqli_query($connection, "SELECT id FROM users WHERE email = '$safe_email'");
    if (mysqli_num_rows($check) > 0) {
        return false;
    }

    $query = "INSERT INTO users (name, email, password, role)
              VALUES ('$safe_name', '$safe_email', '$safe_pass', 'user')";

    if (mysqli_query($connection, $query)) {
        return mysqli_insert_id($connection);
    }
    return false;
}

function logoutUser() {
    $_SESSION = array();
    session_destroy();
}

function isLoggedIn() {
    return isset($_SESSION["Login"]) && $_SESSION["Login"] === "YES";
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}
?>
