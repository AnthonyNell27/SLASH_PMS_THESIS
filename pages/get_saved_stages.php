<?php
include '../includes/db.php';

if (isset($_GET['divisionId'])) {
    $divisionId = $_GET['divisionId'];

    // Sanitize input to prevent SQL injection
    $divisionId = mysqli_real_escape_string($conn, $divisionId);

    // Fetch total progress for the division
    $query = mysqli_query($conn, "SELECT SUM(progress) AS total_progress FROM project_progress WHERE pp_id = '$divisionId'");
    $row = mysqli_fetch_assoc($query);
    $totalProgress = isset($row['total_progress']) ? (float)$row['total_progress'] : 0;

    // Default 5 stages (20% each) for all divisions, including "Development"
    $savedStages = [];
    $stages = 5; // Number of stages
    for ($i = 1; $i <= $stages; $i++) {
        if ($totalProgress >= ($i * 20)) {
            $savedStages[] = "Stage $i"; // Mark completed stages
        }
    }

    // Return the saved stages as JSON
    echo json_encode(['success' => true, 'savedStages' => $savedStages]);
} else {
    // Handle invalid or missing divisionId
    echo json_encode(['success' => false, 'error' => 'Invalid division ID']);
}
?>
