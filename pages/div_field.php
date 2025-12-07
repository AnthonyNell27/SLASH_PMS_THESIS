<div class="form-group" id="form-login">
    <label class="col-sm-4 control-label">Divisions:</label>
    <div class="col-sm-8" style="max-width: 100%;">
    <?php
    include '../includes/db.php';
    $id = $_GET['id'];
    if ($id == '1' || $id == '2' || $id == '3') { 
        $typ = '1';
    } else if ($id == '2') { 
        $typ = '2';
    } else { 
        $typ = '3';
    }
    $query = mysqli_query($conn, "SELECT * FROM project_division WHERE project_type = '$typ' OR project_type = '3' ORDER BY pd_id ASC");

    while ($row = mysqli_fetch_assoc($query)) {
    ?>
        <div class="form-row" style="display: inline-flex; justify-content: space-between; align-items: center; width: 100%; margin-bottom: 15px;">
    <!-- Checkbox (Hidden) -->
    <div style="flex: 0 0 5%; text-align: center; display: none;">
        <input type="checkbox" name="divs[]" value='<?php echo $row['pd_id'] ?>' id="div<?php echo $row['pd_id'] ?>" checked/>
    </div>
    <!-- Division Label -->
    <div style="flex: 0 0 25%; text-transform: capitalize; text-align: left;">
        <label for="div<?php echo $row['pd_id'] ?>"><?php echo $row['division'] ?></label>
    </div>
    <!-- From Date Input -->
    <div style="flex: 0 0 30%;">
        <input type="date" class="form-control division-from-date" 
               name="from_date[<?php echo $row['pd_id'] ?>]" 
               id="division_from_<?php echo $row['pd_id'] ?>" 
               data-id="<?php echo $row['pd_id'] ?>" 
               style="width: 100%;" />
    </div>
    <!-- Deadline (Date) Input -->
    <div style="flex: 0 0 30%;">
        <input type="date" class="form-control division-date" 
               name="duration_deadline[<?php echo $row['pd_id'] ?>]" 
               id="division_<?php echo $row['pd_id'] ?>" 
               data-id="<?php echo $row['pd_id'] ?>" 
               style="width: 100%;" />
    </div>
</div>
    <?php
    }
    ?>
    </div>
</div>

<script>
/**
 * Dynamically updates the min and max attributes for division dates
 * based on the Start Date, Deadline, and previous division's selected date.
 */

// Update Division Dates based on Start Date or Deadline changes
// Update Division Dates based on Start and Deadline
function updateDivisionDateLimits() {
    const startDate = document.querySelector('input[name="sdate"]').value;
    const deadline = document.querySelector('input[name="deadline"]').value;

    if (startDate && deadline) {
        const startDateObj = new Date(startDate);
        const deadlineObj = new Date(deadline);

        if (deadlineObj < startDateObj) {
            alert("Deadline cannot be earlier than the Starting Date.");
            document.querySelector('input[name="deadline"]').value = startDate;
            return;
        }

        // Get all division rows
        const rows = document.querySelectorAll('.form-row');
        let previousToDate = startDate; // Initialize with the Start Date

        rows.forEach((row, index) => {
            const fromDateInput = row.querySelector('.division-from-date');
            const toDateInput = row.querySelector('.division-date');

            if (fromDateInput && toDateInput) {
                // Set constraints for "From Date"
                fromDateInput.min = previousToDate; // Start after the previous division's "To Date"
                fromDateInput.max = deadline;

                // Set constraints for "To Date"
                toDateInput.min = fromDateInput.value || previousToDate; // Start after "From Date" or previous "To Date"
                toDateInput.max = deadline;

                // Update the "To Date" minimum when "From Date" changes
                fromDateInput.addEventListener('change', () => {
                    toDateInput.min = fromDateInput.value;
                    if (new Date(toDateInput.value) < new Date(fromDateInput.value)) {
                        toDateInput.value = ""; // Clear invalid "To Date"
                    }
                });

                // Update the next division's "From Date" minimum when "To Date" changes
                toDateInput.addEventListener('change', () => {
                    const nextRow = rows[index + 1];
                    if (nextRow) {
                        const nextFromDateInput = nextRow.querySelector('.division-from-date');
                        if (nextFromDateInput) {
                            nextFromDateInput.min = toDateInput.value; // Set the next "From Date" minimum
                        }
                    }
                });

                // Update the previousToDate for the next iteration
                previousToDate = toDateInput.value || previousToDate;
            }
        });
    }
}

// Attach event listeners for Start Date and Deadline
document.querySelector('input[name="sdate"]').addEventListener('change', updateDivisionDateLimits);
document.querySelector('input[name="deadline"]').addEventListener('change', updateDivisionDateLimits);

// Initialize validation on page load
document.addEventListener('DOMContentLoaded', updateDivisionDateLimits);


</script>
