<?php


require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

if (!isLoggedIn()) {
    header("Location: ../Frontend/auth.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user_id = (int)$_SESSION['user_id'];
    $service_id = (int)($_POST['service_id'] ?? 0);
    $phone = trim($_POST['phone'] ?? '');
    $booking_date = $_POST['booking_date'] ?? '';
    $problem_description = trim($_POST['problem_description'] ?? '');
    $payment_method = $_POST['payment_method'] ?? 'cash';

    $allowed_methods = array('cash', 'credit_card', 'wallet');

    if (empty($service_id) || empty($phone) || empty($booking_date) || empty($problem_description)) {
        $_SESSION['booking_error'] = "All booking parameters are mandatory.";
        header("Location: ../Frontend/book.php");
        exit;
    }

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $booking_date) || $booking_date < date('Y-m-d')) {
        $_SESSION['booking_error'] = "Invalid schedule parameter: Date cannot be historical.";
        header("Location: ../Frontend/book.php");
        exit;
    }

    if (!in_array($payment_method, $allowed_methods, true)) {
        $_SESSION['booking_error'] = "Unsupported payment method selected.";
        header("Location: ../Frontend/book.php");
        exit;
    }

    global $connection;
    $safe_phone = mysqli_real_escape_string($connection, $phone);
    $safe_date = mysqli_real_escape_string($connection, $booking_date);
    $safe_desc = mysqli_real_escape_string($connection, $problem_description);
    $safe_method = mysqli_real_escape_string($connection, $payment_method);

    $price_query = mysqli_query($connection, "SELECT price FROM services WHERE id = '$service_id'");
    $service_data = $price_query ? mysqli_fetch_assoc($price_query) : null;

    if (!$service_data) {
        $_SESSION['booking_error'] = "Selected service no longer exists. Please choose another.";
        header("Location: ../Frontend/book.php");
        exit;
    }

    $amount = $service_data['price'];

    $query = "INSERT INTO bookings (user_id, service_id, phone, booking_date, problem_description, status)
              VALUES ('$user_id', '$service_id', '$safe_phone', '$safe_date', '$safe_desc', 'pending')";

    if (mysqli_query($connection, $query)) {
        $booking_id = mysqli_insert_id($connection);

        $pay_query = "INSERT INTO payments (booking_id, amount, payment_method, status)
                      VALUES ('$booking_id', '$amount', '$safe_method', 'pending')";
        mysqli_query($connection, $pay_query);

        $_SESSION['last_booking_id'] = $booking_id;
        header("Location: ../Frontend/success.php");
        exit;
    } else {
        $_SESSION['booking_error'] = "Critical database execution failure. Please retry.";
        header("Location: ../Frontend/book.php");
        exit;
    }
}

header("Location: ../Frontend/book.php");
exit;
?>
