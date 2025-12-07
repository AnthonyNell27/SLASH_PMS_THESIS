<?php 
include '../includes/db.php';

// Check if the 'id' parameter is set in the URL
if(isset($_GET['id'])) {
    // Sanitize the input to prevent SQL injection
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Execute the query only if 'id' is set
    $query = mysqli_query($conn,"SELECT eid, concat(lastname,', ',firstname,' ',midname) as name FROM employee where eid = '$id'");
    $row = mysqli_fetch_assoc($query);

    // Check if a row was returned
    if($row) {
        $id = $row['eid'];
        $name = $row['name'];

        // Output the table row
        echo '<tr id="m'.$id.'">
                <td>
                    <input type="hidden" name="mid[]" value="'.$id.'">
                    '.ucwords($name).'
                </td>
                <td><center><button onclick="rem_mem('.$id.')" type="button"> X </button></center></td>
              </tr>';
    } else {
        // Handle the case where no row was found for the given id
        echo "No employee found with the provided ID.";
    }
} else {
    // Handle the case where the 'id' parameter is not set in the URL
    echo "No ID parameter provided.";
}
?>
