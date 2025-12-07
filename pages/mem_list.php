<?php
include '../includes/db.php';

// Get the team ID from the AJAX request
$teamId = $_GET['id'] ?? 0;
if (!$teamId) {
    echo '<p class="text-danger">No team selected.</p>';
    exit;
}

// Fetch team members for the selected team
$query = mysqli_query($conn, "
    SELECT CONCAT(firstname, ' ', lastname) AS name 
    FROM team_member 
    JOIN employee ON team_member.eid = employee.eid 
    WHERE team_member.tid = '$teamId'
");

if (!$query) {
    echo '<p class="text-danger">Database error: ' . mysqli_error($conn) . '</p>';
    exit;
}

// Display team members
if (mysqli_num_rows($query) > 0) {
    while ($row = mysqli_fetch_assoc($query)) {
        echo '<p>- ' . ucwords($row['name']) . '</p>';
    }
} else {
    echo '<p>No members found for this team.</p>';
}
?>
