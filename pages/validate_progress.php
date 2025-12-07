<?php
include '../includes/db.php';

// Retrieve the division ID and new progress value from the GET request
$pp_id = $_GET['id'];
$new_progress = $_GET['prog'] ?? 0;

// Query to get the current total progress for this division
$query = mysqli_query($conn, "SELECT SUM(progress) as total_progress FROM project_progress WHERE pp_id = '$pp_id'");
$row = mysqli_fetch_assoc($query);
$current_progress = $row['total_progress'] ?? 0;  // Default to 0 if no progress exists

// Calculate the remaining progress allowed
$remaining_progress = 100 - $current_progress;

if ($new_progress > $remaining_progress) {
    // If new progress exceeds the remaining limit, send error response
    echo json_encode([
        "valid" => false,
        "message" => "You can only enter up to $remaining_progress% more to complete 100%."
    ]);
} else {
    // If valid, allow saving
    echo json_encode([
        "valid" => true,
        "message" => "Progress is valid."
    ]);
}
?>