<?php include '../includes/db.php' ?>
<!-- Position Modal -->
<div id="pos<?php echo $id ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog"> 
               <div class="modal-content modal-md">  
             
                  <div class="modal-header"> 
                     <h4 class="modal-title" id='head'>
                     <i class=""></i> 
                     </h4> 
                     <div id="retCode"></div>
                  </div> 
                       <form method="POST" id='update_pos' > 
 <div class="modal-body">

   
    <div class="form-horizontal">
        
      <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Position</label>
          <div class="col-sm-8">
          <input name="id" value='<?php echo $id; ?>' type='hidden'>
            <input class="form-control" style="text-transform:capitalize" id="" name="pos" type="text" value="<?php echo $row['position'] ?>" required>
          </div>
        </div>

        <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Daily Rate</label>
          <div class="col-sm-8">

            <input class="form-control" style="text-align:right" id="" name="dr" type="number" value="<?php echo $row['dept'] ?>" required>
          </div>
        </div>

    </div>
   </div>
          <div class="modal-footer">
               <button type="submit" class="btn btn-info" id="btn_sub"><i class="fa fa-save"></i>Update</button>
                <button data-dismiss="modal" class="btn btn-info"><i class="glyphicon glyphicon-close"></i>Close</button>
            </form>
                     </div>
                     </div> 
            </div>
          </div>

       
<!-- change pic -->
<div id="change_pic" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog"> 
               <div class="modal-content modal-md">  
             
                  <div class="modal-header"> 
                     <h4 class="modal-title" id='head'>
                     <i class=""></i> Change Picture
                     </h4> 
                     <div id="retCode1"></div>
                  </div> 
                       <form method="POST" id='new_pic' action="../forms/update_forms.php?action=change_pic&id=<?php echo $_GET['id'] ?>" enctype="multipart/form-data"> 
 <div class="modal-body">
  
  <div class="col-md-12">
    <div class="alert alert-success" id="suc_msg"><h4><i class="fa fa-check"></i> Image successfully updated.</h4></div>
  </div>
   
    <div class="form-horizontal">
        
      <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">FILE:</label>
          <div class="col-sm-8">
          <input id="id" value='<?php echo $_GET['id']; ?>' type='hidden'>
            <input class="form-control" style="text-transform:capitalize" id="" name="file" type="file" required>
          </div>
        </div>

    </div>
   </div>
          <div class="modal-footer">
               <button type="submit" class="btn btn-md btn-info" id="btn_sub"><i class="fa fa-save"></i> Save</button>
                <button data-dismiss="modal" class="btn btn-md btn-info"><i class="glyphicon glyphicon-close"></i>Close</button>
            </form>
                     </div>
                     </div> 
            </div>
          </div>

<!-- Change Progress Modal -->
<div id="progess<?php echo $row2['prog_id'] ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog"> 
       <div class="modal-content modal-md">  
          <div class="modal-header"> 
             <h4 class="modal-title" id='head'>
             <i class=""></i> Update Progress
             </h4> 
             <div id="retCode1"></div>
          </div> 
          <form method="POST" id='new_pic' action="../forms/update_forms.php?action=progress" enctype="multipart/form-data"> 
              <div class="modal-body">
                  <div class="form-horizontal">
                      <!-- Division Selection -->
                      <div class="form-group" id="form-login">
                          <label class="col-sm-4 control-label">Division:</label>
                          <div class="col-sm-8">
                              <input type="hidden" name="id" value="<?php echo $row2['prog_id'] ?>">
                              <select name="div" id="div" class="form-control" required>
                                  <option value="<?php echo $row2['pp_id'] ?>" selected><?php echo ucwords($row2['division']) ?></option>
                                  <?php 
                                  $div= mysqli_query($conn,"SELECT * FROM project_partition NATURAL JOIN project_division WHERE project_id = '$id' AND pp_id != '".$row2['pp_id']."' ORDER BY division ");
                                  while($div_row = mysqli_fetch_assoc($div)){
                                      $test = mysqli_query($conn,"SELECT SUM(progress) as prog FROM project_progress WHERE pp_id = '".$div_row['pp_id']."' ");
                                      $test_row= mysqli_fetch_assoc($test);
                                      $prog = $test_row['prog'] ?? 0;
                                      if($prog < 100) { ?>
                                          <option value="<?php echo $div_row['pp_id'] ?>"><?php echo ucwords($div_row['division']) ?></option>
                                  <?php }} ?>
                              </select>
                          </div>
                      </div>
                      
                      <!-- Progress Stages -->
                      <div class="form-group" id="form-login">
                          <label class="col-sm-4 control-label">Stages:</label>
                          <div class="col-sm-8" id="progress-stages">
                              <!-- Checkboxes will be dynamically added here by JavaScript -->
                          </div>
                      </div>
                      
                      <!-- Remarks -->
                      <div class="form-group" id="form-login">
                          <label class="col-sm-4 control-label">Remarks:</label>
                          <div class="col-sm-8">
                              <input type="text" class="form-control" name="remarks" id="remarks" value="<?php echo $row2['remarks']; ?>" required>
                          </div>
                      </div>
                  </div>
              </div>
              <div class="modal-footer">
                   <button type="submit" class="btn btn-md btn-info" id="btn_sub"><i class="fa fa-save"></i> Save</button>
                   <button data-dismiss="modal" class="btn btn-md btn-info"><i class="glyphicon glyphicon-close"></i>Close</button>
              </div>
              <!-- Hidden input to store the aggregated progress -->
              <input type="hidden" name="prog" id="hidden-progress">
          </form>
       </div> 
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const modal = document.querySelector("#progess<?php echo $row2['prog_id'] ?>");
    const divisionSelect = modal.querySelector("#div");
    const progressStagesContainer = modal.querySelector("#progress-stages");
    const remarksField = modal.querySelector("#remarks");
    const form = modal.querySelector("form");

    // Fetch and render stages dynamically when modal is opened or division is changed
    divisionSelect.addEventListener("change", function () {
        const selectedDivisionId = divisionSelect.value;

        // Clear existing stages
        progressStagesContainer.innerHTML = "";

        if (selectedDivisionId) {
            fetch(`get_saved_stages.php?divisionId=${selectedDivisionId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const savedStages = data.savedStages;

                        // Render 5 stages (20% each)
                        for (let i = 1; i <= 5; i++) {
                            const checkbox = document.createElement("input");
                            checkbox.type = "checkbox";
                            checkbox.value = 20; // Each stage is worth 20%
                            checkbox.id = `stage-${i}`;
                            checkbox.name = `stage-${i}`;
                            checkbox.dataset.stage = i;

                            // Pre-check completed stages
                            if (savedStages.includes(`Stage ${i}`)) {
                                checkbox.checked = true;
                            }

                            const label = document.createElement("label");
                            label.htmlFor = `stage-${i}`;
                            label.innerText = `Stage ${i} (20%)`;

                            const div = document.createElement("div");
                            div.appendChild(checkbox);
                            div.appendChild(label);

                            progressStagesContainer.appendChild(div);
                        }
                    } else {
                        alert("Error fetching saved stages: " + data.error);
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    alert("Failed to fetch saved stages.");
                });
        }
    });

    // Calculate total progress and add it to the hidden field before form submission
    form.addEventListener("submit", function (e) {
        const stageCheckboxes = progressStagesContainer.querySelectorAll("input[type='checkbox']");
        let totalProgress = 0;

        stageCheckboxes.forEach((checkbox) => {
            if (checkbox.checked) {
                totalProgress += parseInt(checkbox.value);
            }
        });

        // Set total progress in the hidden field
        const progressField = modal.querySelector("#hidden-progress");
        progressField.value = totalProgress;

        // Validate total progress before submitting
        if (totalProgress > 100 || totalProgress < 0) {
            alert("Total progress must be between 0% and 100%.");
            e.preventDefault();
        }
    });

    // Trigger the initial fetch for the default selected division
    divisionSelect.dispatchEvent(new Event("change"));
});
</script>

<script>
/**
 * Validates the progress input in real time.
 * - Shows an error if progress exceeds 100 or is less than 0.
 * - Disables the Save button for invalid input.
 */
function validateProgress() {
    const progressInput = document.getElementById('prog'); // Progress input field
    const saveButton = document.getElementById('btn_sub'); // Save button
    const errorDiv = document.getElementById('progress-error'); // Error message container

    // Parse input value as a number
    const progressValue = parseInt(progressInput.value, 10);

    // Validate the value
    if (progressValue > 100) {
        errorDiv.textContent = "Progress cannot exceed 100.";
        saveButton.disabled = true; // Disable Save button
    } else if (progressValue < 0) {
        errorDiv.textContent = "Progress cannot be less than 0.";
        saveButton.disabled = true; // Disable Save button
    } else {
        errorDiv.textContent = ""; // Clear error message
        saveButton.disabled = false; // Enable Save button
    }

    // Additional safeguard: enforce the max value in real-time
    if (progressValue > 100) {
        progressInput.value = 100; // Cap the value to 100
    }
}
</script>


  <!-- change project pic -->
<div id="change_pic2" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog"> 
               <div class="modal-content modal-md">  
             
                  <div class="modal-header"> 
                     <h4 class="modal-title" id='head'>
                     <i class=""></i> Change Picture
                     </h4> 
                     <div id="retCode1"></div>
                  </div> 
                       <form method="POST" id='new_pic' action="../forms/update_forms.php?action=change_pic2&id=<?php echo $_GET['id'] ?>" enctype="multipart/form-data"> 
 <div class="modal-body">
  
    <div class="form-horizontal">
        
      <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">FILE:</label>
          <div class="col-sm-8">
          <input id="id" value='<?php echo $_GET['id']; ?>' type='hidden'>
            <input class="form-control" style="text-transform:capitalize" id="" name="file" type="file" required>
          </div>
        </div>

    </div>
   </div>
          <div class="modal-footer">
               <button type="submit" class="btn btn-md btn-info" id="btn_sub"><i class="fa fa-save"></i> Save</button>
                <button data-dismiss="modal" class="btn btn-md btn-info"><i class="glyphicon glyphicon-close"></i>Close</button>
            </form>
                     </div>
                     </div> 
            </div>
          </div>
 <!-- Update Employee Modal -->
<div id="update_emp" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog"> 
               <div class="modal-content modal-md">  
             
                  <div class="modal-header"> 
                     <h4 class="modal-title" id='head'>
                     <i class=""></i> Edit Employee
                     </h4> 
                 
                  </div> 
                       <form method="POST" id='update_employee'  > 
 <div class="modal-body">
<?php
 $emp_query = mysqli_query($conn,"SELECT * from employee natural join position where eid = '".$_GET['id']."'");
 $emp_row = mysqli_fetch_assoc($emp_query);
 ?>
   
    <div class="form-horizontal">
        
        <div class="form-group" id="form-login">
            <div class="col-sm-12">
             <div id="retCode2">
               <div class="alert alert-success" id="suc_msg1">
               <h4><i class="fa fa-check"></i> Data successfully updated.</h4>
             </div>
             <div class="alert alert-danger" id="err_msg1">
               <h4><i class="fa fa-times"></i> Data failed to add.</h4>
             </div>
             </div>
             </div>
        </div>
      <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Last Name:</label>
          <div class="col-sm-8">
          <input type="hidden" name="id" value="<?php echo $_GET['id'] ?>">
            <input class="form-control" style="text-transform:capitalize" id="" name="lname" type="text" value="<?php echo $emp_row['lastname'] ?>"  required>
          </div>
        </div>
   
      <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">First Name:</label>
          <div class="col-sm-8">
            <input class="form-control" style="text-transform:capitalize" id="" name="fname" type="text" value="<?php echo $emp_row['firstname'] ?>"  required>
          </div>
        </div> 

      <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Middle Name:</label>
          <div class="col-sm-8">
            <input class="form-control" style="text-transform:capitalize" id="" name="mname" type="text" value="<?php echo $emp_row['midname'] ?>" >
          </div>
        </div>

      <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Birthday:</label>
          <div class="col-sm-8">
            <input class="form-control"  id="" name="bday" type="date" value="<?php echo $emp_row['bday'] ?>"  required>
          </div>
        </div>

      <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Gender:</label>
          <div class="col-sm-4">
            <select class="form-control"  name="gender" type="text"  required>
            <option><?php echo $emp_row['gender'] ?></option>
            <?php
            if($emp_row['gender']=='Male'){
             ?>
             <option>Female</option>
            <?php }else{ ?>
            
            <option>Male</option>
            <?php } ?>
            </select>
          </div>
        </div>

        <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Address:</label>
          <div class="col-sm-8">
            <textarea class="form-control" rows="2"  id="" name="address" type="text"  required><?php echo $emp_row['address'] ?></textarea> 
          </div>
        </div>
        
        <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Contact no.:</label>
          <div class="col-sm-5">
            <input class="form-control text-right"  id="" value="<?php echo $emp_row['contact_no'] ?>" name="cn" type="text"   required>
          </div>
        </div>

        <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Date of Employment:</label>
          <div class="col-sm-8">
            <input class="form-control"  id="" name="edate" type="date" value="<?php echo $emp_row['date_employment'] ?>"  required>
          </div>
        </div>

        <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Department:</label>
          <div class="col-sm-8">
            <select class="form-control"  id="" name="status" type="text"  required>
            <option><?php echo $emp_row['status'] ?></option>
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
            <select class="form-control"  style="text-transform:capitalize"  id="" name="position" type="text"  required>
            <option style="text-transform:capitalize" value="<?php echo $emp_row['pid'] ?>"><?php echo $emp_row['position'] ?></option>
            <?php
              $pos_query = mysqli_query($conn,"SELECT * FROM position where pid != '".$emp_row['pid']."' order by position ASC");
              while($pos_row = mysqli_fetch_assoc($pos_query)){
             ?>
            <option style="text-transform:capitalize" value="<?php echo $pos_row['pid'] ?>"><?php echo $pos_row['position'] ?></option>
            <?php } ?>
            </select>
          </div>
        </div>

        <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Profile Status:</label>
          <div class="col-sm-8">
            <select class="form-control"  id="" name="ps" type="text"  required>
                <option value="<?php echo $emp_row['io'] ?>"> <?php if($emp_row['io'] == '1'){ echo 'Active';}else{ echo 'Inactive';} ?></option>
            <?php if($emp_row['io'] == '1'){ ?>
               <option value="2">Inactive</option>
            <?php  }else{ ?>
               <option value="1">Active</option>
                <?php } ?>
            </select>
          </div>
        </div>

       
    
    </div>
   </div>
          <div class="modal-footer">
               <button type="submit" class="btn btn-info btn-sm" id="btn_sub"><i class="fa fa-save"></i> Save</button>
                <button data-dismiss="modal" class="btn btn-info btn-sm"><i class="fa fa-close"></i> Close</button>
            </form>
                     </div>
                     </div> 
            </div>
          </div>


          <style>
    #project-name-group {
        display: none; /* Initially hidden */
    }
</style>

<!-- Update Project Modal -->
<div id="update_proj" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-md">
            <div class="modal-header">
                <h4 class="modal-title" id="head">
                    <i class=""></i> Edit Project
                </h4>
            </div>

            <form method="POST" id="proj_form" action="update_project.php">
                <div class="modal-body">
                <?php
                    $id = $_GET['id'];

                    // Fetch project details
                    $query_proj = mysqli_query($conn, "
                        SELECT *, CONCAT(e.lastname, ', ', e.firstname, ' ', e.midname) AS manager_name, projects.io AS status 
                        FROM projects
                        LEFT JOIN project_team ON projects.tid = project_team.tid
                        LEFT JOIN employee e ON project_team.eid = e.eid
                        WHERE project_id = '$id'");
                    $prow = mysqli_fetch_assoc($query_proj);

                    // Fetch teams managed by the logged-in project manager
                    $userId = $_SESSION['UID'] ?? 0;
                    $teamQuery = mysqli_query($conn, "
    SELECT pt.tid, pt.team_name
    FROM project_team pt
    WHERE pt.eid = '$userId'
");
                    ?>


                    <div class="form-horizontal">
                        <input type="hidden" name="id" value="<?php echo $id ?>">

                        <!-- Alert Messages -->
                        <div class="form-group" id="form-login">
                            <div class="col-sm-12">
                                <div id="retCode2">
                                    <div class="alert alert-success" id="suc_msg2">
                                        <h4><i class="fa fa-check"></i> Data successfully updated.</h4>
                                    </div>
                                    <div class="alert alert-danger" id="err_msg2">
                                        <h4><i class="fa fa-times"></i> Data failed to update.</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Project Name -->
                        <div id="project-name-group" class="form-group" id="form-login">
    <label class="col-sm-4 control-label">Project Name:</label>
    <div class="col-sm-8">
        <input class="form-control" style="text-transform:capitalize" name="pname" type="text" value="<?php echo $prow['project'] ?>" required>
    </div>
</div>

                        <!-- Proposed Project -->
                        <div class="form-group" id="form-login">
                            <label class="col-sm-4 control-label">Proposed Project:</label>
                            <div class="col-sm-8">
                                <select class="form-control" name="p_type" id="p_type" onchange="div_field()" required>
                                    <option value="<?php echo $prow['proposed_project'] ?>">
                                        <?php
                                        if ($prow['proposed_project'] == '1') echo 'Voice';
                                        elseif ($prow['proposed_project'] == '2') echo 'Non-Voice';
                                        elseif ($prow['proposed_project'] == '3') echo 'Voice / Non-Voice';
                                        ?>
                                    </option>
                                    <option value="1">Voice</option>
                                    <option value="2">Non-Voice</option>
                                    <option value="3">Voice / Non-Voice</option>
                                </select>
                            </div>
                        </div>

                        <!-- Product -->
                        <div class="form-group" id="form-login">
                            <label class="col-sm-4 control-label">Product:</label>
                            <div class="col-sm-8">
                                <textarea class="form-control" name="chnnel" required><?php echo $prow['channel']; ?></textarea>
                            </div>
                        </div>

                        <!-- Client/Companies -->
                        <div class="form-group" id="form-login">
                            <label class="col-sm-4 control-label">Client/Companies:</label>
                            <div class="col-sm-8">
                                <input class="form-control" name="cname" type="text" value="<?php echo $prow['client'] ?>" required>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="form-group" id="form-login">
                            <label class="col-sm-4 control-label">Description:</label>
                            <div class="col-sm-8">
                                <textarea class="form-control" name="desc" required><?php echo $prow['description']; ?></textarea>
                            </div>
                        </div>

                        <!-- Licenses -->
                        <div class="form-group" id="form-login">
                            <label class="col-sm-4 control-label">Licenses:</label>
                            <div class="col-sm-8">
                                <input class="form-control" name="licen" type="text" value="<?php echo $prow['license'] ?>" required>
                            </div>
                        </div>

                        <!-- Location -->
                        <div class="form-group" id="form-login">
                            <label class="col-sm-4 control-label">Location:</label>
                            <div class="col-sm-8">
                                <textarea class="form-control" name="location" required><?php echo $prow['location']; ?></textarea>
                            </div>
                        </div>

                        <!-- Project Cost -->
                        <div class="form-group" id="form-login">
                            <label class="col-sm-4 control-label">Project Cost:</label>
                            <div class="col-sm-6">
                                <input class="form-control" name="cost" type="text" placeholder="Php." oninput="formatNumber(this)" maxlength="15" value="<?php echo $prow['overall_cost'] ?>" required>
                            </div>
                        </div>

                        <!-- Start Date -->
                        <div class="form-group" id="form-login">
                            <label class="col-sm-4 control-label">Starting Date:</label>
                            <div class="col-sm-8">
                                <input class="form-control" name="sdate" type="date" value="<?php echo $prow['start_date'] ?>" >
                            </div>
                        </div>

                        <!-- Deadline -->
                        <div class="form-group" id="form-login">
                            <label class="col-sm-4 control-label">Deadline:</label>
                            <div class="col-sm-8">
                                <input class="form-control" name="deadline" type="date" value="<?php echo $prow['deadline'] ?>" >
                            </div>
                        </div>

                         <!-- Status -->
             <div class="form-group" id="form-login">
                            <label class="col-sm-4 control-label">Status:</label>
                            <div class="col-sm-8">
                                <select class="form-control" id="" name="stats">
                                    <option value="<?php echo $prow['status'] ?>">
                                        <?php
                                        if ($prow['status'] == '1') {
                                            echo 'On Going';
                                        } elseif ($prow['status'] == '2') {
                                            echo 'Finished';
                                        } elseif ($prow['status'] == '3') {
                                            echo 'Canceled';
                                        }
                                        ?>
                                    </option>
                                    <?php if ($prow['status'] != '1') { ?><option value="1">On Going</option><?php } ?>
                                    <?php if ($prow['status'] != '2') { ?><option value="2">Finished</option><?php } ?>
                                    <?php if ($prow['status'] != '3') { ?><option value="3">Cancel</option><?php } ?>
                                </select>
                            </div>
                        </div>
<!-- Team Name -->
<div class="form-group" id="form-login">
    <label class="col-sm-4 control-label">Team:</label>
    <div class="col-sm-8">
        <select class="form-control" id="tid" name="tid" onchange="loadTeamMembers(this.value)" required>
            <option value="">Select Team</option>
            <?php
            // Fetch team names for the dropdown
            while ($team = mysqli_fetch_assoc($teamQuery)) {
                $selected = ($team['tid'] == $prow['tid']) ? 'selected' : '';
                echo '<option value="' . $team['tid'] . '" ' . $selected . '>' . $team['team_name'] . '</option>';
            }
            ?>
        </select>
    </div>
</div>

                        <!-- Divisions -->
                        <div class="form-group" id="form-login">
                            <label class="col-sm-4 control-label">Divisions and Deadlines:</label>
                            <div class="col-sm-8">
                                <ol>
                                    <?php
                                    $div_query = mysqli_query($conn, "SELECT project_partition.pp_id, project_division.division, project_partition.duration_deadline 
                                                                      FROM project_partition 
                                                                      JOIN project_division ON project_partition.pd_id = project_division.pd_id 
                                                                      WHERE project_partition.project_id = '$id'");
                                    while ($div_row = mysqli_fetch_assoc($div_query)) {
                                        $deadline = $div_row['duration_deadline'] == '0000-00-00' ? '' : $div_row['duration_deadline'];
                                    ?>
                                        <li>
                                            <?php echo $div_row['division'] ?>:
                                            <input type="date" class="form-control division-deadline" 
                                                   name="deadlines[<?php echo $div_row['pp_id'] ?>]" 
                                                   value="<?php echo $deadline; ?>" >
                                        </li>
                                    <?php
                                    }
                                    ?>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-info btn-sm" id="btn_sub"><i class="fa fa-save"></i> Save</button>
                    <button data-dismiss="modal" class="btn btn-info btn-sm"><i class="glyphicon glyphicon-close"></i> Close</button>
                </div>
            </form>
        </div>
    </div>
</div>


  <!-- change project pic -->
<div id="update_user" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog"> 
               <div class="modal-content modal-md">  
             
                  <div class="modal-header"> 
                     <h4 class="modal-title" id='head'>
                     <i class=""></i> Edit User
                     </h4> 
                     <div id="retCode1"></div>
                  </div> 
                       <form method="POST" id='new_pic' action="../forms/update_forms.php?action=change_pic2&id=<?php echo $_GET['id'] ?>" enctype="multipart/form-data"> 
 <div class="modal-body">
  
    <div class="form-horizontal">
        
      <div class="form-group" id="form-login">
          <label class="col-sm-4 control-label">Employee:</label>
          <div class="col-sm-8">
          <input id="id" value='<?php echo $_GET['id']; ?>' type='hidden'>
            <select class=" chosen-select" style="text-transform:capitalize" id="" name="text"  required>
            </select>
          </div>
        </div>

    </div>
   </div>
          <div class="modal-footer">
               <button type="submit" class="btn btn-md btn-info" id="btn_sub"><i class="fa fa-save"></i> Save</button>
                <button data-dismiss="modal" class="btn btn-md btn-info"><i class="glyphicon glyphicon-close"></i>Close</button>
            </form>
                     </div>
                     </div> 
            </div>
          </div>




  <script>

$(document).ready(function () {
    // Hide the Project Name field initially
    $('#project-name-group').hide();

    // Handle Team selection
    $('#tid').on('change', function () {
        const selectedTeam = $('#tid option:selected').text(); // Get the selected team's name

        if (selectedTeam && selectedTeam !== "Select Team") {
            // Populate the Project Name field and make it visible
            $('input[name="pname"]').val(selectedTeam).prop('readonly', true);
            $('#project-name-group').show(); // Show the Project Name field
        } else {
            // Reset and hide the Project Name field
            $('input[name="pname"]').val('').prop('readonly', false);
            $('#project-name-group').hide(); // Hide the Project Name field
        }
    });

    // Ensure existing functionality is unaffected
    updateDivisionDateLimits(); // Run any pre-existing functions if required
});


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

function mem_list() {
    var id = $('#tid').val();
    $.ajax({
      url: "mem_list.php?id=" + id,
      success: function (html) {
        $('#mem-field').html(html);
      }
    });
}

  
   // Function to load division fields dynamically via AJAX
  function div_field() {
    var id = 1; // Hardcoded project type ID
    $.ajax({
      url: "div_field.php?id=" + id,
      success: function(html) {
        $('#div-field').html(html); // Populate the div-field container with the HTML
      },
      error: function() {
        console.error('Failed to load division fields');
      }
    });
  }

  // Automatically load division fields on page load
  jQuery(document).ready(function() {
    $('#suc_msg2').hide();
    $('#err_msg2').hide();
    div_field(); // Load division fields by default
  }); 
  
  jQuery(document).ready(function(){
    $('#suc_msg').hide();
    $('#suc_msg1').hide();
    $('#err_msg1').hide();
    $('#suc_msg2').hide();
    $('#err_msg2').hide();
            jQuery("#update_pos").submit(function(e){
                e.preventDefault();
                var formData = jQuery(this).serialize();
                $.ajax({
                  type: "POST",
                  url: "../forms/update_forms.php?action=position",
                  data: formData,
                  success: function(html){
                   $('#retCode').html(html);
                  var delay = 1500;
                    setTimeout(function(){  window.location = 'index.php?page=position';   }, delay);  
                  
                  }
                });
                  return false;
            });

            jQuery("#update_employee").submit(function(e){
                e.preventDefault();
                var formData = jQuery(this).serialize();
                $.ajax({
                  type: "POST",
                  url: "../forms/update_forms.php?action=employee",
                  data: formData,
                  success: function(html){
                   $('#retCode2').append(html);
                  
                  
                  }
                });
                  return false;
            });

            });
</script>
<script type="text/javascript">
    var config = {
      '.chosen-select'           : {},
      '.chosen-select-deselect'  : {allow_single_deselect:true},
      '.chosen-select-no-single' : {disable_search_threshold:10},
      '.chosen-select-no-results': {no_results_text:'Oops, nothing found!'},
      '.chosen-select-width'     : {width:"95%"}
    }
    for (var selector in config) {
      $(selector).chosen(config[selector]);
    }
  </script>

<script>
/**
 * Enforce sequential division deadlines and ensure they are within Start Date and Deadline.
 */
function updateDivisionDateLimits() {
    const startDate = document.querySelector('input[name="sdate"]').value;
    const deadline = document.querySelector('input[name="deadline"]').value;

    if (startDate && deadline) {
        const startDateObj = new Date(startDate);
        const deadlineObj = new Date(deadline);

        const allDivisions = document.querySelectorAll('.division-deadline');
        allDivisions.forEach((input, index) => {
            input.min = startDate;
            input.max = deadline;

            if (index > 0) {
                const prevInput = allDivisions[index - 1];
                if (prevInput.value) {
                    input.min = prevInput.value;
                }
            }

            const divisionDate = new Date(input.value);
            if (divisionDate < new Date(input.min) || divisionDate > deadlineObj) {
                input.setCustomValidity("Invalid date range.");
            } else {
                input.setCustomValidity("");
            }
        });
    }
}

// Attach validation to division deadlines
document.querySelectorAll('.division-deadline').forEach(input => {
    input.addEventListener('input', updateDivisionDateLimits);
});

// Start Date and Deadline change listeners
document.querySelector('input[name="sdate"]').addEventListener('change', updateDivisionDateLimits);
document.querySelector('input[name="deadline"]').addEventListener('change', updateDivisionDateLimits);

// Run validation on page load
jQuery(document).ready(updateDivisionDateLimits);
</script>