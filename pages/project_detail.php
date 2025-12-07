<div class="col-md-12">
    <br><br>
    <hr style="border-bottom:1px solid grey"></hr>
</div>
<style>
    .control-label {
        text-transform: capitalize;
        white-space: normal;
        overflow-wrap: break-word;
    }
    /* existing styles */
    .panel .form-group {
        margin: unset;
    }
    .chartdiv {
        background: #f3f3f3;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    .amcharts-chart-div a {
        display: none !important;
    }
</style>

<?php
include '../includes/db.php';
$id = isset($_GET['id']) ? $_GET['id'] : null;

// Check if $id is not null before fetching data
if ($id !== null) {
    $emp_query = mysqli_query($conn, "SELECT *, CONCAT(lastname, ', ', firstname, ' ', midname) as name, projects.io as stats 
                                      FROM projects 
                                      LEFT JOIN project_team ON projects.tid = project_team.tid 
                                      LEFT JOIN employee ON project_team.eid = employee.eid 
                                      WHERE project_id = '$id'");
    $row = mysqli_fetch_assoc($emp_query);
    
    // Fetch team members
    $team_query = mysqli_query($conn, "SELECT CONCAT(lastname, ', ', firstname, ' ', midname) as name 
                                       FROM team_member 
                                       LEFT JOIN employee ON team_member.eid = employee.eid 
                                       WHERE tid = '{$row['tid']}'");
    $team_members = [];
    while ($team_row = mysqli_fetch_assoc($team_query)) {
        $team_members[] = $team_row['name'];
    }
    $team_members_list = implode(', ', $team_members);
} else {
    // Handle the case when $id is null
    // You might want to display an error message or redirect the user
}
?>
</div>

<div class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-body">
            <div class="col-md-3">
                <center><img src="../images/<?php echo $row['site_pic'] ?>" width="200px" height="230px"></center>
                <?php if ($_SESSION['TYPE'] == 1): ?>
                    <center><a href="#change_pic2" data-toggle="modal">Change Picture</a></center>
                <?php endif; ?>
            </div>
            <div class="col-md-9">
                <div class="row form-group">
                    <label class="control-label" style="font-size:20px !important">Project Name:</label>
                    <label class="control-label" style="font-size:20px !important"><?php echo $row['project'] ?></label>
                </div>
                <div class="row form-group">
                    <label class="control-label" style="font-size:18px !important">Client:</label>
                    <label class="control-label" style="font-size:18px !important"><?php echo $row['client'] ?></label>
                </div>
                <hr>
              
                    <div class="col-md-6">
                    <div class="row form-group">
                        <label class="control-label">Product:</label>
                        <label class="control-label"><?php echo $row['channel'] ?></label>
                    </div>
                    <div class="row form-group">
                        <label class="control-label">Description:</label>
                        <label class="control-label"><?php echo $row['description'] ?></label>
                    </div>
                    <div class="row form-group">
                        <label class="control-label">Licenses:</label>
                        <label class="control-label"><?php echo $row['license'] ?></label>
                    </div>
                    <div class="row form-group">
                        <label class="control-label">Start Date:</label>
                        <label class="control-label"><?php echo ($row['start_date'] == '0000-00-00') ? 'N/A' : date("F d, Y", strtotime($row['start_date'])) ?></label>
                    </div>
                    <div class="row form-group">
                        <label class="control-label">Deadline:</label>
                        <label class="control-label"><?php echo ($row['deadline'] == '0000-00-00') ? 'N/A' : date("F d, Y", strtotime($row['deadline'])) ?></label>
                    </div>
                    <div class="row form-group">
                        <label class="control-label">Location:</label>
                        <label class="control-label"><?php echo $row['location'] ?></label>
                    </div>

                    <div class="row form-group">
                        <label class="control-label">Project Cost:</label>
                        <label class="control-label"><?php echo $row['overall_cost'] . ' Php.' ?></label>
                    </div>
                    <div class="row form-group">
                        <label class="control-label">Project Manager:</label>
                        <label class="control-label"><?php echo $row['name'] ?></label>
                    </div>
                    <div class="row form-group">
                        <label class="control-label">Team Members:</label>
                        <label class="control-label"><?php echo $team_members_list ?></label>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="row form-group">
                        <label class="control-label">Project Type:</label>
                        <label class="control-label">
                            <?php
                            if ($row['proposed_project'] == '1') {
                                echo 'Voice';
                            } elseif ($row['proposed_project'] == '2') {
                                echo 'Non-Voice';
                            } elseif ($row['proposed_project'] == '3') {
                                echo 'Voice / Non-Voice';
                            }
                            ?>
                        </label>
                    </div>

                    <?php if (!isset($_GET['dattyp'])) { ?>
                        <div class="row form-group">
                            <label class="control-label">Project Status:</label>
                            <label class="control-label">
                                <?php
                                if ($row['stats'] == '1') {
                                    echo 'On going';
                                } elseif ($row['stats'] == '2') {
                                    echo 'Finished';
                                } elseif ($row['stats'] == '3') {
                                    echo 'Canceled';
                                }
                                ?>
                            </label>
                        </div>
                    <?php } ?>
                    <div class="row form-group">
                    
    <label class="control-label">Project Divisions:</label>
    <ol style="text-transform:capitalize">
    <?php
    // Fetch the project divisions and their adjusted deadlines if available
    $sql = mysqli_query($conn, "SELECT project_partition.*, project_division.division, project_partition.from_date, project_partition.duration_deadline 
    FROM project_partition 
    JOIN project_division ON project_partition.pd_id = project_division.pd_id 
    WHERE project_partition.project_id = '$id' 
    ORDER BY project_partition.pd_id");
// Changed ORDER BY to pd_id
    while ($row2 = mysqli_fetch_assoc($sql)) {
        // Check if the suggested deadline exists, otherwise use the original duration
        $deadline = (!empty($row2['suggested_deadline'])) ? date("Y-m-d", strtotime($row2['suggested_deadline'])) : $row2['duration_deadline'];
    ?>
        <li>
    <?php
    $from_date = ($row2['from_date'] == '0000-00-00') ? 'N/A' : date("Y-m-d", strtotime($row2['from_date']));
    $deadline = ($row2['duration_deadline'] == '0000-00-00') ? 'N/A' : date("Y-m-d", strtotime($row2['duration_deadline']));
    echo $row2['division'] . " (From: " . $from_date . " - To: " . $deadline . ")";
    ?>
</li>
    <?php
    }
    ?>
    </ol>
</div>
                </div>
                </div>
                <div class="row form-group">
                    <div class="col-sm-12 text-left">
                        <?php include 'progress_chart.php' ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="col-md-8 col-md-offset-4">
            <?php if (isset($_GET['dattyp'])) { ?>
                <a href="index.php?page=project_list&io=1" class="btn btn-sm btn-info"> DONE </a>
                <a href="cancel_proj.php?id=<?php echo $id ?>" class="btn btn-sm btn-info"> Cancel </a>
            <?php } else { ?>
                <?php if ($_SESSION['TYPE'] == 1): ?>
                <a href="#update_proj" data-toggle="modal" class="btn btn-sm btn-info"><i class="fa fa-edit"></i> Edit </a>
                <?php endif; ?>  
                <a href="index.php?page=project_list&io=1" class="btn btn-sm btn-info"><i class="fa fa-"></i> Back </a>
            <?php } ?>
            <?php if ($_SESSION['TYPE'] == 1): ?>
            <a href="index.php?page=update_progress&id=<?php echo $_GET['id'] ?>" class="btn btn-sm btn-info"><i class="fa fa-chart"></i> Update Progress </a>
            <?php endif; ?> 
        </div>
    </div>
    <?php include '../includes/update_modals.php' ?>
    <div id="retCode1">
        <script>
            jQuery(document).ready(function() {
                jQuery("#proj_form").submit(function(e) {
                    e.preventDefault();
                    var formData = jQuery(this).serialize();

                    $.ajax({
                        type: "POST",
                        url: "../forms/update_forms.php?action=project",
                        data: formData,
                        success: function(html) {
                            $('#retCode1').html(html);
                        }
                    });
                    return false;
                });
            });
        </script>
    </div>
</div>
