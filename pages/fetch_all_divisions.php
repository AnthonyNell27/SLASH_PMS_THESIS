<?php
include '../includes/db.php'; // Include your database connection

// Get project ID from the request
$projectId = $_GET['projectId'] ?? null;
file_put_contents('debug_log.txt', "fetch_all_divisions.php - Project ID: $projectId\n", FILE_APPEND);

// Check if projectId is provided
if (empty($projectId)) {
    file_put_contents('debug_log.txt', "Error: projectId not provided in request (fetch_all_divisions.php)\n", FILE_APPEND);
    echo json_encode(['success' => false, 'error' => 'projectId not provided']);
    exit;
}

// Sanitize the project ID to prevent SQL injection
$projectId = intval($projectId);

// Prepare SQL query to fetch all divisions for the specified project
$divisionQuery = "SELECT pd.pd_id, pd.division, pp.duration_deadline 
                  FROM project_division pd
                  JOIN project_partition pp ON pd.pd_id = pp.pd_id
                  WHERE pp.project_id = $projectId";

file_put_contents('debug_log.txt', "Executing Division Query (fetch_all_divisions.php): $divisionQuery\n", FILE_APPEND);

// Execute the query and handle errors
$divisionResult = mysqli_query($conn, $divisionQuery);
if (!$divisionResult) {
    $errorMsg = mysqli_error($conn);
    file_put_contents('debug_log.txt', "Error: Failed to execute division query - $errorMsg\n", FILE_APPEND);
    echo json_encode(['success' => false, 'error' => 'Failed to fetch divisions']);
    exit;
}

// Fetch divisions and store them in an array
$divisions = [];
while ($row = mysqli_fetch_assoc($divisionResult)) {
    $divisions[] = [
        'pd_id' => $row['pd_id'],
        'division' => $row['division'],
        'duration_deadline' => $row['duration_deadline']
    ];
}

// Log the fetched divisions for debugging
file_put_contents('debug_log.txt', "Fetched Divisions (fetch_all_divisions.php): " . json_encode($divisions) . "\n", FILE_APPEND);

// Output the divisions as a JSON response
echo json_encode(['success' => true, 'divisions' => $divisions]);
?>
