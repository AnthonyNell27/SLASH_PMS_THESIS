<?php
include '../includes/db.php';

if (isset($_POST['project_id']) && isset($_POST['remarks'])) {
    $project_id = $_POST['project_id'];
    $remarks = mysqli_real_escape_string($conn, $_POST['remarks']);

    $query = "UPDATE projects SET remarks='$remarks' WHERE project_id='$project_id'";
    if (mysqli_query($conn, $query)) {
        echo "Remarks updated successfully.";
    } else {
        echo "Error updating remarks: " . mysqli_error($conn);
    }
}
?>
