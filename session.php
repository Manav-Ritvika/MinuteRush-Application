<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Session timeout: 10 minutes
if (isset($_SESSION['start_time']) && (time() - $_SESSION['start_time'] > 600)) {
    session_destroy();
    header("Location: login.php");
    exit();
} else {
    $_SESSION['start_time'] = time(); // Reset session timer
}
?>
