<?php
include '../includes/db.php';

// Check if project name is sent via POST
if (isset($_POST['pname'])) {
    $projectName = mysqli_real_escape_string($conn, $_POST['pname']);

    // Query to check if project name exists
    $query = "SELECT COUNT(*) AS count FROM projects WHERE project = '$projectName'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    if ($row['count'] > 0) {
        echo 'exists'; // Project name exists
    } else {
        echo 'available'; // Project name is available
    }
}

mysqli_close($conn);
?>
