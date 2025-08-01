<?php
session_start();
require 'config.php';

// Redirect to login if user is not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Retrieve current user ID and form data
$user_id     = $_SESSION['user_id'];
$route_name  = trim($_POST['route_name']);
$source      = trim($_POST['source']);
$destination = trim($_POST['destination']);

// Basic validation: check if source and destination are provided
if (!$source || !$destination) {
    $_SESSION['error'] = "Source and destination are required to save a route.";
    header("Location: dashboard.php");
    exit();
}

// Check how many routes this user has already saved
$stmt = $conn->prepare("SELECT COUNT(*) FROM saved_routes WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();

// Restrict to max 2 saved routes per user
if ($count >= 2) {
    $_SESSION['error'] = "You can only save up to 2 routes.";
    header("Location: dashboard.php");
    exit();
}

// Insert the new route into the database
$stmt = $conn->prepare(
    "INSERT INTO saved_routes (user_id, route_name, source, destination) VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("isss", $user_id, $route_name, $source, $destination);

// Store success or error message based on execution result
if ($stmt->execute()) {
    $_SESSION['success'] = "Route saved successfully.";
} else {
    $_SESSION['error'] = "Failed to save route.";
}
$stmt->close();

// Redirect back to dashboard with UUID in query string
header("Location: dashboard.php?uuid=" . urlencode($_SESSION['uuid']));
exit();
