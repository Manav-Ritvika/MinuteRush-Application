<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['route_id'])) {
  header("Location: dashboard.php");
  exit();
}

$user_id = $_SESSION['user_id'];
$route_id = intval($_POST['route_id']);

// Ensure the route belongs to the user
$stmt = $conn->prepare("DELETE FROM saved_routes WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $route_id, $user_id);
$stmt->execute();

$stmt->close();
$conn->close();

header("Location: dashboard.php?uuid=".urlencode($_SESSION['uuid']));
exit();
