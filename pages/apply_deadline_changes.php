<?php
include '../includes/db.php'; // Include your database connection

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deadlines = $_POST['deadline']; // Array of new deadlines for each division

    // Loop through each division and update its deadline
    foreach ($deadlines as $divisionId => $newDeadline) {
        // Log the new deadline and division ID for debugging
        file_put_contents('debug_log.txt', "Updating Division ID: $divisionId, New Deadline: $newDeadline\n", FILE_APPEND);

        // Sanitize the inputs
        $divisionId = intval($divisionId);
        $newDeadline = mysqli_real_escape_string($conn, $newDeadline);

        // Prepare SQL query to update the deadline
        $updateQuery = "UPDATE project_partition SET duration_deadline = '$newDeadline' WHERE pd_id = $divisionId";

        // Log the query
        file_put_contents('debug_log.txt', "Executing Query: $updateQuery\n", FILE_APPEND);

        // Execute the query and check for errors
        if (!mysqli_query($conn, $updateQuery)) {
            $error = mysqli_error($conn);
            file_put_contents('debug_log.txt', "Error: $error\n", FILE_APPEND);
            echo json_encode(['success' => false, 'error' => 'Failed to update deadlines']);
            exit;
        }
    }

    // If all updates succeed, return a success response
    echo json_encode(['success' => true]);
} else {
    // Handle invalid request methods
    file_put_contents('debug_log.txt', "Error: Invalid request method\n", FILE_APPEND);
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}
?>
