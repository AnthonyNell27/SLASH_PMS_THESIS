<!-- New Employee Modal -->
<div id="new_employee" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog"> 
               <div class="modal-content modal-md">  
             
                  <div class="modal-header"> 
                     <h4 class="modal-title" id='head'>
                     <i class=""></i> New Employee
                     </h4> 
                 
                  </div> 
                       <form method="POST" id='emp_form'  > 
 <div class="modal-body">

   
    <div class="form-horizontal">
    <div class="form-group" id="form-login">
                            <div class="col-sm-12">
                                <div id="retCode2">
                                    <div class="alert alert-success" id="suc_msg" style="display: none;">
                                        <h4><i class="fa fa-check"></i> Data successfully added.</h4>
                                    </div>
                                    <div class="alert alert-danger" id="err_msg" style="display: none;">
                                        <h4><i class="fa fa-times"></i> Data failed to add.</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
      <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Last Name:</label>
          <div class="col-sm-8">
            <input class="form-control" style="text-transform:capitalize" id="" name="lname" type="text"  required>
          </div>
        </div>
   
      <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">First Name:</label>
          <div class="col-sm-8">
            <input class="form-control" style="text-transform:capitalize" id="" name="fname" type="text"  required>
          </div>
        </div> 

      <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Middle Name:</label>
          <div class="col-sm-8">
            <input class="form-control" style="text-transform:capitalize" id="" name="mname" type="text" >
          </div>
        </div>

      <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Birthday:</label>
          <div class="col-sm-8">
            <input class="form-control"  id="" name="bday" type="date"  required>
          </div>
        </div>

      <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Gender:</label>
          <div class="col-sm-4">
            <select class="form-control"  name="gender" type="text"  required>
            <option></option>
            <option>Female</option>
            <option>Male</option>
            </select>
          </div>
        </div>
        
        <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Address:</label>
          <div class="col-sm-8">
            <textarea class="form-control" rows="2"  id="" name="address" type="text"  required></textarea> 
          </div>
        </div>
        
        <div class="form-group" id="form-login">
    <label class="col-sm-4 control-label" for="contact-number">Contact no.:</label>
    <div class="col-sm-5">
        <input 
            type="number" 
            class="form-control text-right" 
            id="contact-number" 
            name="cn" 
            maxlength="11" 
            oninput="validatePhilippineNumber(this)" 
            aria-label="Philippine contact number, 11 digits starting with 09"
            required
        >
        <small id="contact-number-error" class="text-danger" style="display: none;">Please enter a valid Philippine mobile number starting with '09' and 11 digits long.</small>
    </div>
</div>


        <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Employment Date:</label>
          <div class="col-sm-8">
            <input class="form-control"  id="" name="edate" type="date"  required>
          </div>
        </div>

        <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Department:</label>
          <div class="col-sm-8">
            <select class="form-control"  id="" name="status" type="text"  required>
            <option></option>
            <option>Project Manager</option>
            <option>R&D Network and Telephony</option>
            <option>Software Development team</option>
            <option>Project Management</option>
            <option>QA and Pre-Sales Software Quality Assurance</option>
            <option>Technical Helpdesk Department</option>
            </select>
          </div>
        </div>


        <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Position:</label>
          <div class="col-sm-8">
            <select class="form-control"  id="" name="position" type="text"  required>
            <option></option>
            <?php
            include '../includes/db.php';
              $pos_query = mysqli_query($conn,"SELECT * FROM position order by position ASC");
              while($pos_row = mysqli_fetch_assoc($pos_query)){
             ?>
            <option style="text-transform:capitalize" value="<?php echo $pos_row['pid'] ?>"><?php echo $pos_row['position'] ?></option>
            <?php } ?>
            </select>
          </div>
        </div>

        
    
    </div>
   </div>
          <div class="modal-footer">
               <button type="submit" class="btn btn-info btn-sm" id="btn_sub">Save</button>
                <button data-dismiss="modal" class="btn btn-info btn-sm"><i class="glyphicon glyphicon-close"></i>Close</button>
            </form>
                     </div>
                     </div> 
            </div>
          </div>

          <?php
include '../includes/db.php';

// Get the current logged-in user's ID from the session
$userId = $_SESSION['UID'] ?? 0;

// Fetch the logged-in user's name
$managerQuery = mysqli_query($conn, "SELECT CONCAT(lastname, ', ', firstname, ' ', midname) AS name FROM employee WHERE eid = '$userId'");
$manager = mysqli_fetch_assoc($managerQuery);
$managerName = $manager['name'] ?? 'Unknown';

// Fetch teams managed by the logged-in user
$teamQuery = mysqli_query($conn, "
    SELECT pt.tid, pt.team_name
    FROM project_team pt
    WHERE pt.eid = '$userId'
");

// Fetch team members for all teams managed by the logged-in manager
$teamMembersQuery = mysqli_query($conn, "
    SELECT tm.tid, CONCAT(e.lastname, ', ', e.firstname, ' ', e.midname) AS member_name
    FROM team_member tm
    JOIN employee e ON tm.eid = e.eid
    WHERE tm.tid IN (SELECT tid FROM project_team WHERE eid = '$userId')
");
?>


<style>
    #project-name-group {
        display: none; /* Hide the Project Name group by default */
    }
</style>


<!-- New Project Modal -->
<div id="new_project" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
  <div class="modal-dialog">
    <div class="modal-content modal-md">

      <div class="modal-header">
        <h4 class="modal-title" id='head'>
          <i class=""></i> New Project
        </h4>
      </div>
      <form method="POST" id='proj_form'>
        <div class="modal-body">
          <div class="form-horizontal">

            <div class="form-group" id="form-login">
              <div class="col-sm-12">
                <div id="retCode2">
                  <div class="alert alert-success" id="suc_msg2">
                    <h4><i class="fa fa-check"></i> Data successfully added.</h4>
                  </div>
                  <div class="alert alert-danger" id="err_msg2">
                    <h4><i class="fa fa-times"></i> Data failed to add.</h4>
                  </div>
                </div>
              </div>
            </div>

            <div id="project-name-group" class="form-group" id="form-login">
    <label class="col-sm-4 control-label">Project Name:</label>
    <div class="col-sm-8">
        <input class="form-control" style="text-transform:capitalize" name="pname" type="text" required>
        <small id="project-name-error" class="text-danger" style="display: none;"></small>
    </div>
</div>

            <!-- Proposed Project Dropdown -->
            <div class="form-group" id="form-login">
              <label class="col-sm-4 control-label">Channel:</label>
              <div class="col-sm-8">
                <select type="text" class="form-control input-sm" style="text-transform:capitalize" autocomplete="off" name="p_type" id="p_type" onchange="handleProjectTypeChange(); div_field();" required>
                  <option value=""></option>
                  <option value="1">Voice</option>
                  <option value="2">Non-Voice</option>
                  <option value="3">Voice / Non-Voice</option>
                </select>
              </div>
            </div>

            <div class="form-group" id="form-login">
              <label class="col-sm-4 control-label">Product:</label>
              <div class="col-sm-8">
                <textarea class="form-control" style="text-transform:capitalize" id="" name="chnnel" type="text" required></textarea>
              </div>
            </div>

            <div class="form-group" id="form-login">
              <label class="col-sm-4 control-label">Client/Companies:</label>
              <div class="col-sm-8">
                <input class="form-control" style="text-transform:capitalize" id="" name="cname" type="text" required>
              </div>
            </div>

            <div class="form-group" id="form-login">
              <label class="col-sm-4 control-label">Description:</label>
              <div class="col-sm-8">
                <textarea class="form-control" style="text-transform:capitalize" id="" name="desc" type="text" required></textarea>
              </div>
            </div>

            <div class="form-group" id="form-login">
              <label class="col-sm-4 control-label">Licenses:</label>
              <div class="col-sm-8">
                <input class="form-control" style="text-transform:capitalize" id="" name="licen" type="text" >
              </div>
            </div>

            <div class="form-group" id="form-login">
              <label class="col-sm-4 control-label">Location:</label>
              <div class="col-sm-8">
                <textarea class="form-control" style="text-transform:capitalize" id="" name="location" type="text" ></textarea>
              </div>
            </div>

            <div class="form-group" id="form-login">
              <label class="col-sm-4 control-label">Project Cost:</label>
              <div class="col-sm-6">
                <input class="form-control" 
                       style="text-align:right" 
                       id="cc" 
                       name="cost" 
                       type="text" 
                       placeholder="Php." 
                       oninput="formatNumber(this)" 
                       maxlength="15">
              </div>
            </div>

            <!-- Starting Date -->
            <div class="form-group" id="form-login">
              <label class="col-sm-4 control-label">Starting Date:</label>
              <div class="col-sm-8">
                <input class="form-control" id="" name="sdate" type="date" >
              </div>
            </div>

            <!-- Deadline -->
            <div class="form-group" id="form-login">
              <label class="col-sm-4 control-label">Deadline:</label>
              <div class="col-sm-8">
                <input class="form-control" id="" name="deadline" type="date" >
              </div>
            </div>

            <div class="form-group" id="form-login">
    <label class="col-sm-4 control-label">Team:</label>
    <div class="col-sm-8">
        <select class="form-control" id="tid" name="tid" onchange="loadTeamMembers(this.value)" required>
            <option value="">Select Team</option>
            <?php
            // Update query to fetch team names
            while ($team = mysqli_fetch_assoc($teamQuery)) {
                echo '<option value="' . $team['tid'] . '">' . $team['team_name'] . '</option>';
            }
            ?>
        </select>
    </div>
</div>

            <!-- Members -->
            <div class="form-group" id="form-login">
              <label class="col-sm-4 control-label">Members:</label>
              <div class="col-sm-8" id="members-list">
                <!-- Team members will be dynamically loaded here -->
              </div>
            </div>

            <div id="div-field"></div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-info btn-sm" id="btn_sub"><i class="fa fa-save"></i> Save</button>
          <button data-dismiss="modal" class="btn btn-info btn-sm"><i class="glyphicon glyphicon-close"></i> Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>

$(document).ready(function () {
    // Hide Project Name field initially
    $('#project-name-group').hide();

    // Handle Team selection
    $('#tid').on('change', function () {
        const selectedTeam = $('#tid option:selected').text(); // Get the selected team name

        if (selectedTeam && selectedTeam !== "Select Team") {
            // Populate the Project Name field and show it
            $('input[name="pname"]').val(selectedTeam).prop('readonly', true);
            $('#project-name-group').show(); // Make the Project Name field visible
        } else {
            // Reset and hide the Project Name field if no valid team is selected
            $('input[name="pname"]').val('').prop('readonly', false);
            $('#project-name-group').hide(); // Hide the Project Name field
        }
    });

    // Existing validation logic for the Project Name field
    $('input[name="pname"]').on('blur', function () {
        const projectName = $(this).val().trim();

        if (projectName) {
            // Validate the project name for duplicates
            $.ajax({
                url: 'check_project_name.php',
                method: 'POST',
                data: { pname: projectName },
                success: function (response) {
                    const errorContainer = $('#project-name-error');

                    if (response === 'exists') {
                        errorContainer.text('Project name already exists. Please use a different team.').show();
                        $('#btn_sub').prop('disabled', true);
                    } else {
                        errorContainer.hide();
                        $('#btn_sub').prop('disabled', false);
                    }
                },
                error: function () {
                    console.error('Error checking project name.');
                }
            });
        }
    });
});




function loadTeamMembers(teamId) {
  console.log("Selected Team ID:", teamId); // Debugging log
  if (!teamId) {
    $('#members-list').html('<p class="text-danger">Please select a team.</p>');
    return;
  }

  $.ajax({
    url: "mem_list.php",
    type: "GET",
    data: { id: teamId },
    success: function (data) {
      console.log("Members Loaded:", data); // Debugging log
      $('#members-list').html(data); // Populate the members list dynamically
    },
    error: function (xhr, status, error) {
      console.error("AJAX Error:", error); // Debugging log
      $('#members-list').html('<p class="text-danger">Failed to load members.</p>');
    }
  });
}



// Function to load division fields dynamically via AJAX
function div_field() {
    var id = $('#p_type').val(); // Get the project type ID (1, 2, or 3)

    // Perform an AJAX request to fetch division fields from div_field.php
    $.ajax({
        url: "div_field.php?id=" + id,
        success: function (html) {
            $('#div-field').html(html); // Populate the div-field container with the HTML
        },
        error: function () {
            console.error('Failed to load division fields');
        }
    });
}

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

        document.querySelectorAll('#div-field input[type="date"]').forEach(input => {
            input.min = startDate;
            input.max = deadline;

            const divisionDate = new Date(input.value);
            if (divisionDate < startDateObj || divisionDate > deadlineObj) {
                input.value = ""; // Clear invalid date
            }
        });
    }
}

document.querySelector('input[name="sdate"]').addEventListener('change', updateDivisionDateLimits);
document.querySelector('input[name="deadline"]').addEventListener('change', updateDivisionDateLimits);

jQuery(document).ready(function () {
    updateDivisionDateLimits();
});

// Project type change handler to load division fields
function handleProjectTypeChange() {
    var projectType = $('#p_type').val(); // Fetch selected project type
    if (projectType == "1") { // CRM
        $('#channel_group').show();
    } else { // RTM and Ticketing
        $('#channel_group').hide();
        $('#non_voice_options').hide(); // Hide Non-Voice options if CRM is not selected
    }

    // Call div_field.php to dynamically load division fields
    div_field(); 
}

jQuery(document).ready(function () {
    $('#suc_msg2').hide();
    $('#err_msg2').hide();
  });

// Function to load team members dynamically via AJAX
function mem_list() {
    var id = $('#tid').val();
    $.ajax({
      url: "mem_list.php?id=" + id,
      success: function (html) {
        $('#mem-field').html(html);
      }
    });
}

 // Function to allow only numbers, dot, and format the integer part with commas
 function formatNumber(input) {
        let value = input.value.replace(/,/g, ''); // Remove existing commas

        // Regex to allow only numbers and a single dot for decimals
        if (!/^\d*\.?\d*$/.test(value)) {
            input.value = input.value.slice(0, -1); // Prevent invalid input
            return;
        }

        // Split integer and decimal parts
        let [integer, decimal] = value.split('.');

        // Format the integer part with commas
        integer = new Intl.NumberFormat('en-US').format(integer);

        // Recombine integer and decimal parts
        input.value = decimal !== undefined ? `${integer}.${decimal}` : integer;
    }

    function validatePhilippineNumber(input) {
        const number = input.value;
        const errorMessage = document.getElementById('contact-number-error');
        
        // Check if the input starts with "09" and is exactly 11 digits long
        if (!/^09\d{9}$/.test(number)) {
            errorMessage.style.display = 'block';
            input.setCustomValidity("Invalid number");
        } else {
            errorMessage.style.display = 'none';
            input.setCustomValidity(""); // Clears the error
        }
    }
</script>


