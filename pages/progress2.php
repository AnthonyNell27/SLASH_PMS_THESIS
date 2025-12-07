<?php 
include '../includes/db.php'; // Ensure DB connection is included

// Retrieve the project ID from the request
$id = $_GET['id'];

// Query to fetch all divisions and their progress
$pp = mysqli_query($conn, "SELECT * FROM project_progress NATURAL JOIN project_division WHERE project_id = '$id' ORDER BY division");
?>

<!-- Title Section -->
<center><h5><b>-- Project Progress --</b></h5></center>

<!-- Progress Form -->
<form id="progress-form" method="POST" action="save_progress.php">
    <?php while ($p_row = mysqli_fetch_assoc($pp)) { ?>
        <input type="hidden" name="id[]" value="<?php echo $p_row['pp_id'] ?>">
        
        <div class="col-sm-4 text-right">
            <label for="<?php echo $p_row['pp_id'] ?>" style="text-transform:capitalize">
                <?php echo $p_row['division'] ?>:
            </label>
        </div>

        <div class="col-sm-4">
            <input type="number" style="text-align:center" 
                   class="form-control input-sm progress-input" 
                   name="prog[]" 
                   value="<?php echo $p_row['progress'] ?>" 
                   id="<?php echo $p_row['pp_id'] ?>" 
                   required />
        </div>

        <div class="col-sm-1">
            <p>%</p>
        </div>

        <!-- Validation message section for each input -->
        <div class="col-sm-12" id="validation-message-<?php echo $p_row['pp_id'] ?>"></div>
        <br><br>
    <?php } ?>

    <div class="col-sm-12 text-right">
        <button type="submit" id="btn_save" class="btn btn-sm btn-info" disabled>
            <i class="fa fa-save"></i> Save
        </button>
    </div>
</form>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
// Function to validate progress input dynamically
function validateProgressInput(pp_id) {
    let newProgress = parseFloat($('#' + pp_id).val()); // Get input value
    if (isNaN(newProgress)) newProgress = 0; // Default to 0 if invalid

    // AJAX request to validate the entered progress
    $.ajax({
        url: "validate_progress.php",
        type: "GET",
        data: { id: pp_id, prog: newProgress },
        success: function(response) {
            let result = JSON.parse(response); // Parse JSON response

            // Display the validation message
            $('#validation-message-' + pp_id).html(
                `<div class='alert ${result.valid ? 'alert-success' : 'alert-danger'}'>
                    ${result.message}
                 </div>`
            );

            // Enable or disable the Save button based on validation
            if (result.valid) {
                $('#btn_save').prop('disabled', false); // Enable save if valid
            } else {
                $('#btn_save').prop('disabled', true); // Disable save if invalid
            }
        },
        error: function() {
            alert("An error occurred while validating progress.");
        }
    });
}

// Attach input event listeners to all progress input fields
$(document).ready(function() {
    $('.progress-input').on('input', function() {
        const pp_id = $(this).attr('id'); // Get the input field ID (division ID)
        validateProgressInput(pp_id); // Validate progress on input change
    });
});
</script>
