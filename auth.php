<?php
session_start();
require 'config.php';

$username = trim($_POST['username']);
$password = $_POST['password'];

$sql = "SELECT id, uuid, password FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 1) {
    $stmt->bind_result($user_id, $uuid, $hashed_password);
    $stmt->fetch();

    if (password_verify($password, $hashed_password)) {
        // ✅ FIXED: use $uuid, not undefined $user_uuid
        $_SESSION['username'] = $username;
        $_SESSION['user_id'] = $user_id;
        $_SESSION['uuid'] = $uuid;
        $_SESSION['start_time'] = time();

        // ✅ Redirect with UUID in the URL
        header("Location: dashboard.php?uuid=" . urlencode($uuid));
        exit();
    }
}
// ❌ Login failed — handle cleanly
$_SESSION['error'] = "Invalid login credentials.";
header("Location: dashboard.php?uuid=".urlencode($user_uuid));
exit();
