<?php


require_once __DIR__ . '/auth.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (loginUser($email, $password)) {

        if (isAdmin()) {
            header("Location: ../admin/index.php");
        } else {
            header("Location: ../Frontend/index.php");
        }
        exit;

    } else {

        $_SESSION['login_error'] = "Invalid email address or password. Please try again.";
        header("Location: ../Frontend/auth.php");
        exit;
    }
}


header("Location: ../Frontend/auth.php");
exit;
?>
