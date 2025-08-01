<?php
if (isset($_GET['status']) && isset($_GET['eta'])) {
  $status = $_GET['status'];
  $eta = (int) $_GET['eta']; // Cast to int for safety

  // Combine both into a single string (optional format)
  $content = "$eta minutes\n$status";

  // Save to file
  file_put_contents("status.txt", $content);

  // Respond to the request
  echo "Status updated: $status | ETA: $eta minutes";
} else {
  echo "Missing status or eta.";
}
?>
