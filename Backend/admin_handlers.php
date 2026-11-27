<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: ../Frontend/auth.php");
    exit;
}

global $connection;


if (isset($_POST['add_service'])) {
    $name = mysqli_real_escape_string($connection, $_POST['name']);
    $desc = mysqli_real_escape_string($connection, $_POST['description']);
    $price = (float)$_POST['price'];
    $cat_id = (int)$_POST['category_id'];
    mysqli_query($connection, "INSERT INTO services (category_id, name, description, price) VALUES ('$cat_id', '$name', '$desc', '$price')");
    header("Location: ../admin/manage_services.php?success=added");
    exit;
}

if (isset($_GET['delete_service'])) {
    $id = (int)$_GET['delete_service'];
    mysqli_query($connection, "DELETE FROM services WHERE id = '$id'");
    header("Location: ../admin/manage_services.php?success=deleted");
    exit;
}


if (isset($_GET['toggle_role'])) {
    $id = (int)$_GET['toggle_role'];
    if ($id === (int)$_SESSION['user_id']) {
        header("Location: ../admin/manage_users.php?error=self_demote");
        exit;
    }
    $current_row = mysqli_fetch_assoc(mysqli_query($connection, "SELECT role FROM users WHERE id = '$id'"));
    if ($current_row) {
        $new_role = ($current_row['role'] === 'admin') ? 'user' : 'admin';
        mysqli_query($connection, "UPDATE users SET role = '$new_role' WHERE id = '$id'");
    }
    header("Location: ../admin/manage_users.php?success=role_updated");
    exit;
}


if (isset($_POST['update_booking'])) {
    $id = (int)$_POST['booking_id'];
    $status = mysqli_real_escape_string($connection, $_POST['status']);
    $allowed = array('pending', 'completed', 'cancelled');
    if (in_array($status, $allowed, true)) {
        mysqli_query($connection, "UPDATE bookings SET status = '$status' WHERE id = '$id'");
    }
    header("Location: ../admin/view_bookings.php?success=updated");
    exit;
}

header("Location: ../admin/index.php");
exit;
?>
