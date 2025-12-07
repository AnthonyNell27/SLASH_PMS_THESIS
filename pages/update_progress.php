<div class="col-md-12"><br>
<hr style="border-bottom:1px solid grey"></hr>
</div>
<style>
    .control-label {
        text-transform: capitalize;
    }

    .chartdiv {
        background: #f3f3f3;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .amcharts-chart-div a {
        display: none !important;
    }

    .table {
        table-layout: fixed;
        width: 100%;
    }

    .table th, .table td {
        word-wrap: break-word;
    }
</style>
<?php
// Initialize $array variable as an empty array
$array = [];

include '../includes/db.php';
$id = $_GET['id'];
$io = $_GET['id'];
$emp_query = mysqli_query($conn,"SELECT *,CONCAT(lastname,', ',firstname, ' ',midname) as name, projects.io as stats from projects left join project_team on projects.tid = project_team.tid left join employee on project_team.eid = employee.eid  where project_id= '$id'");
$row= mysqli_fetch_assoc($emp_query);

// Query to fetch the minimum duration_deadline that is not past
$deadlineQuery = mysqli_query($conn, "SELECT MIN(duration_deadline) as next_deadline FROM project_partition WHERE project_id = '$id' AND duration_deadline > CURDATE()");
$deadlineRow = mysqli_fetch_assoc($deadlineQuery);
$nextDeadline = isset($deadlineRow['next_deadline']) ? $deadlineRow['next_deadline'] : null; // Nearest deadline

// Check if today is the day before the nearest deadline
$isAdjustable = false;
if ($nextDeadline) {
    $isAdjustable = (strtotime($nextDeadline) - time()) / 86400 <= 1; // true if it's within 1 day to deadline
}
?>
<!-- Button to trigger Adjust Deadlines modal -->
<button id="adjust-deadlines-btn" class="btn btn-primary">Adjust Deadlines</button>

<!-- Modal to display all division deadlines -->
<div id="adjust-deadlines-modal" class="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Adjust Division Deadlines</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Form to display and edit division deadlines -->
                <form id="deadline-form">
    <div id="division-deadlines"></div>
    <button type="button" onclick="applyChanges()">Apply Changes</button>
</form>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var adjustButton = document.getElementById('adjust-deadlines-btn');
    
    adjustButton.onclick = function() {
        fetchSuggestedChanges(); // Fetch and display deadlines in the modal
    };
});

function fetchSuggestedChanges() {
    const projectId = <?php echo $id; ?>; // Pass the project ID from PHP

    // Make an AJAX request to fetch all division deadlines
    fetch(`adjust_deadlines.php?projectId=${projectId}`, {
        method: 'GET',
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayDivisionDeadlines(data.suggestions); // Display deadlines in the modal
            $('#adjust-deadlines-modal').modal('show'); // Show the modal
        } else {
            alert("Error: " + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert("Failed to fetch division deadlines.");
    });
}

function displayDivisionDeadlines(suggestions) {
    var divisionDeadlinesDiv = document.getElementById('division-deadlines');
    divisionDeadlinesDiv.innerHTML = ''; // Clear any previous entries

    const projectId = <?php echo $id; ?>;
    
    // Map of division IDs to suggested deadlines for easy lookup
    const suggestionsMap = {};
    suggestions.forEach(suggestion => {
        suggestionsMap[suggestion.pd_id] = suggestion.suggested_deadline;
    });

    // Fetch all divisions
    fetch(`fetch_all_divisions.php?projectId=${projectId}`, {
        method: 'GET',
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            data.divisions.forEach(division => {
                const deadline = suggestionsMap[division.pd_id] || division.duration_deadline;
                var divisionElement = document.createElement('div');
                divisionElement.classList.add('form-group');
                divisionElement.innerHTML = `
                    <label>${division.division}:</label>
                    <input type="date" class="form-control" name="deadline[${division.pd_id}]" value="${deadline}">
                `;
                divisionDeadlinesDiv.appendChild(divisionElement);
            });
        } else {
            alert("Error fetching divisions: " + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert("Failed to fetch all divisions.");
    });
}

function applyChanges() {
    var formData = new FormData(document.getElementById('deadline-form'));

    console.log('Applying changes with data:', Array.from(formData)); // Debugging line

    // Make an AJAX request to apply the changes
    fetch('apply_deadline_changes.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`Network response was not ok: ${response.statusText}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            alert("Deadlines adjusted successfully!");
            location.reload(); // Reload the page to reflect the new deadlines
        } else {
            alert("Error: " + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert("Failed to apply deadline changes.");
    });
}


</script>



</div>

<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-body">
    <div class="col-md-4">
    <center><img src="../images/<?php echo $row['site_pic'] ?>" width="200px" height="230px"></center>
    <br>
    <div class="row">
        <div class="col-sm-4 text-right"><label class="control-label" style="font-size:15px !important">Project Name:</label></div>
        <div class="col-sm-8 text-left"><label class="control-label" style="font-size:18px !important"><?php echo $row['project'] ?></label></div>
    </div>
    <div class="row">
    <div class="col-sm-4 text-right">
        <label class="control-label">Start Date:</label>
    </div>
    <div class="col-sm-8 text-left">
        <label class="control-label">
            <?php echo ($row['start_date'] == '0000-00-00') ? 'N/A' : date("F d, Y", strtotime($row['start_date'])) ?>
        </label>
    </div>
</div>
<div class="row">
    <div class="col-sm-4 text-right">
        <label class="control-label">Deadline:</label>
    </div>
    <div class="col-sm-8 text-left">
        <label class="control-label">
            <?php echo ($row['deadline'] == '0000-00-00') ? 'N/A' : date("F d, Y", strtotime($row['deadline'])) ?>
        </label>
    </div>
</div>

    <div class="row">
        <div class="col-sm-4 text-right"><label class="control-label">Location:</label></div>
        <div class="col-sm-8 text-left"><label class="control-label"><?php echo $row['location'] ?></label></div>
    </div>

    <div class="row">
        <div class="col-sm-4 text-right"><label class="control-label">Project Cost:</label></div>
        <div class="col-sm-8 text-left"><label class="control-label"><?php echo  $row['overall_cost'] . ' Php.' ?></label></div>
    </div>
    
    <div class="row">
        <div class="col-sm-4 text-right"><label class="control-label">Project Manager:</label></div>
        <div class="col-sm-8 text-left"><label class="control-label"><?php echo $row['name'] ?></label></div>
    </div>
    <div class="row">
        <div class="col-sm-4 text-right"><label class="control-label">Project type:</label></div>
        <div class="col-sm-8 text-left"><label class="control-label">
        <?php 
        if($row['proposed_project'] == '1'){
            echo 'Voice';
        }if($row['proposed_project'] == '2'){
            echo 'Non-Voice';
        }if($row['proposed_project'] == '3'){
            echo 'Voice / Non-Voice';
        }

         ?></label></div>
        
    </div>
    
        <div class="row">
        <div class="col-sm-4 text-right"><label class="control-label">Project Status:</label></div>
        <div class="col-sm-8 text-left"><label class="control-label"><?php  if($row['stats'] == '1'){ echo 'On going';}elseif($row['stats'] == '2'){ echo 'Finished'; }elseif($row['stats'] == '3'){ echo 'Canceled'; } ?></label></div>
    </div>
    
<br>
<br>
<br>
<center>
    <h4><b>-- New Progress</b></h4>
</center>

<form action="../forms/add_forms.php?action=progress" method="POST" enctype="multipart/form-data">
    <div class="row">
        <div class="col-sm-4 text-right">
            <label for="div" class="control-label">Division:</label>
        </div>
        <div class="col-sm-8">
            <select name="div" id="div" class="form-control" required>
                <option value="" selected="" disabled="">SELECT DIVISION</option>
                <?php 
                $div= mysqli_query($conn,"SELECT * FROM project_partition natural join project_division where project_id = '$id' ");
                while($div_row = mysqli_fetch_assoc($div)) {
                    $test = mysqli_query($conn,"SELECT sum(progress) as prog FROM project_progress where pp_id = '".$div_row['pp_id']."' ");
                    $test_row= mysqli_fetch_assoc($test);
                    $prog = mysqli_num_rows($test) > 0 ? $test_row['prog'] : 0;

                    if ($prog < 100) { ?>
                        <option value="<?php echo $div_row['pp_id'] ?>"><?php echo ucwords($div_row['division']) ?></option>
                <?php }} ?>
            </select>
        </div>
    </div>
    <br>
    <div class="row">
        <input type="hidden" name="id" value="<?php echo $id ?>">
        <div class="col-sm-4 text-right">
            <label for="prog" class="control-label">Progress:</label>
        </div>
        <div class="col-sm-7">
            <input type="number" class="form-control text-right" max="100" min="0" name="prog" id="prog" readonly required />
        </div>
        <div class="col-sm-1 text-left">
            <label for="prog" class="control-label">%</label>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-sm-4 text-right">
            <label for="remarks" class="control-label">Remarks:</label>
        </div>
        <div class="col-sm-8">
            <textarea class="form-control" name="remarks" required></textarea>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-sm-4"></div>
        <div class="col-sm-8 col-sm-offset-4">
            <button id="btn_save" class="btn btn-sm btn-info">
                <i class="fa fa-save"></i> Save
            </button>
            <button type="reset" class="btn btn-sm btn-info">
                <i class="fa fa-reset"></i> Cancel
            </button>
            <a href="index.php?page=project_list&io=1" class="btn btn-sm btn-info">
                <i class="fa fa-"></i> Back
            </a>
        </div>
    </div>
</form>

    </div>
    <br>
    <br>
    <br>
    <div class="col-md-8">
        <div class="row">
        
        
        
        <div class="col-sm-12" id="progress2">
            <center><h5><b>-- Project Progress --</b></h5></center>

<?php


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "slash_pms_db";



$con = new mysqli($servername, $username, $password, $dbname);
if ($con->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}



// Initialize $count variable
$count = 0;

// Fetch progress data
$prog = $conn->query("SELECT * FROM project_partition NATURAL JOIN project_division WHERE project_id = '$id'");

while ($progress = $prog->fetch_assoc()) {
    $name = $progress['division'];
    $pid = $progress['pp_id'];
    $prog3 = $conn->query("SELECT SUM(progress) as total_prog FROM project_progress WHERE pp_id = '$pid'");
    $row_prog = $prog3->fetch_assoc();
    $total_prog = isset($row_prog['total_prog']) ? $row_prog['total_prog'] : 0;
    $total_prog = min($total_prog, 100); // Cap progress at 100%

    // Assign colors based on progress thresholds
    if ($total_prog >= 1 && $total_prog <= 50) {
        $color = '#FC7A57'; // Light Red-Orange for 1–50%
    } elseif ($total_prog >= 51 && $total_prog <= 75) {
        $color = '#FCD757'; // Yellow for 51–75%
    } elseif ($total_prog >= 76 && $total_prog <= 99) {
        $color = '#FBE474'; // Orange for 76–99%
    } elseif ($total_prog == 100) {
        $color = 'rgba(153, 255, 153, 0.7)'; // Light Green for 100%
    } else {
        $color = 'rgba(120, 151, 239, 0.53)'; // Default color
    }

    $array[$id][] = '{"progress":"' . $total_prog . '","name":"' . ucfirst($name) . '","color":"' . $color . '"}';
}

// If no progress data found, set progress to 0
if (empty($array[$id])) {
    $array[$id][] = '{"progress":"0","name":"0"}';
}



    $prog2 = $conn->query("SELECT SUM(progress) as total FROM project_progress natural join project_partition where project_id = '$id' ");
    $progress2 = $prog2 ->fetch_assoc();
    if ($prog->num_rows > 0) {
        $total = min($progress2['total'] / max($prog->num_rows, 1), 100);
    $tots = number_format($total, 0);
} else {
    // Initialize $tots if there are no rows
    $tots = 0;
}
              $colors='rgba(0, 241, 5, 0.39)';  
            
        $data2 = ',{"progress":'.'"'. $tots.'"'.','.'"name":"Total"'.','.'"color":"'. $colors.'"}';




        $data = ''; // Initialize $data variable

        if (isset($array[$id])) { // Check if the key exists in $array
            $data = implode(',', $array[$id]); // Implode only if key exists
        }
        
        $conn->close();

?>
            <div class="chartdiv" id="chartdiv<?php echo $id ?>" style="width:100% ; height:40%;"></div>

<script>
 jQuery(document).ready(function(){
chart.exportConfig = {
    menuItems: [{
        icon: '../am_chart/images/export.png',
        format: 'png',
        onclick: function(a) {
            var output = a.output({
                format: 'png',
                output: 'datastring'
            }, function(data) {
                console.log(data)
            });
        }
    }]
}
}); 

var chart = AmCharts.makeChart("chartdiv<?php echo $id ?>", {
    "type": "serial",
    "theme": "none",
    "pathToImages":"http://localhost/new_admin/am_chart/images/export.png",
    "dataProvider": [<?php echo $data.$data2 ?>],
    "title":"Project Progress",
"valueAxes": [{
    "axisAlpha": 0,
    "position": "left",
    "title": "Progress (%)",
    "maximum": 100  // Ensure the graph never exceeds 100%
}],

    "startDuration": 1,
    "graphs": [{
        "balloonText": "<b style='text-transform:capitalize'>[[name]]: [[value]]%</b>",
        "colorField": "color",
        "fillAlphas": 0.9,
        "lineAlpha": 0.2,
        "type": "column",
        "valueField": "progress",
        "labelText":"[[progress]]%",
        "labelPosition":"inside",
    }],
    "chartCursor": {
        "categoryBalloonEnabled": false,
        "cursorAlpha": 0,
        "zoomable": false
    },
    "categoryField": "name",
    "categoryAxis": {
    "text-transform":"capitalize",
        "gridPosition": "start",
        "labelRotation": 50,
        "title":"Divisions"
    },

});


</script>

        </div>
        
        
    </div>
    

<br>


<table class="table table-bordered">
    <thead>
        <tr>
            
            <th class="col-sm-2 text-center">Division</th>
            <th class="col-sm-2 text-center">Progress</th>
            <th class="col-sm-1 text-center">Date Updated</th>
            <th class="col-sm-2 text-center">Remarks</th>
        </tr>
    </thead>
    <tbody>
        <?php
        include '../includes/db.php';
        $query = mysqli_query($conn,"SELECT * FROM project_partition natural join project_progress left join project_division on project_partition.pd_id = project_division.pd_id where project_id = '$id' order by date_added DESC ");
        if(mysqli_num_rows($query) > 0){
            while($row2 = mysqli_fetch_assoc($query)){
        ?>
        <tr>
            
            <td><?php echo ucwords($row2['division']) ?></td>
            <td><?php echo $row2['progress'].'%'; ?></td>
            <td><?php echo date("F d,Y",strtotime($row2['date_added'])) ?></td>
            <td><?php echo $row2['remarks']; ?></td>
        </tr>
        <?php include '../includes/update_modals.php' ?>
        <?php }}else{ ?>
        <tr>
            
        </tr>
        <?php } ?>
    </tbody>
</table>

</div>
</div>
</div>
</div>


 <script>
    
    
    function validate_prog() {
    var divisionId = $('#div').val();
    var newProgress = parseFloat($('#prog').val());

    if (!divisionId || isNaN(newProgress)) {
        $('#validation').html('<span style="color: red;">Please select a division and enter valid progress.</span>');
        return;
    }

    $.ajax({
        url: "validate_progress.php",
        type: "GET",
        data: {
            id: divisionId,
            prog: newProgress
        },
        success: function(response) {
            var result = JSON.parse(response);
            if (result.valid) {
                $('#validation').html('<span style="color: green;">Valid progress.</span>');
                $('#btn_save').prop('disabled', false);
            } else {
                $('#validation').html('<span style="color: red;">' + result.message + '</span>');
                $('#btn_save').prop('disabled', true);
            }
        }
    });
}
// JavaScript to trigger OpenAI adjustment via AJAX
function triggerOpenAIAdjustment() {
    const projectId = <?php echo $id; ?>;  // Dynamically pass the project ID from PHP

    // Make an AJAX request to the adjust_deadlines.php backend
    fetch(`adjust_deadlines.php?projectId=${projectId}`, {
        method: 'GET',
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert("Deadlines adjusted successfully!");
            location.reload(); // Reload the page to reflect the new deadlines
        } else {
            alert("Error: " + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert("An error occurred while adjusting deadlines.");
    });
}

</script>


<script>
document.addEventListener("DOMContentLoaded", function () {
    const divisionSelect = document.getElementById("div");
    const progressContainer = document.createElement("div");
    const progressField = document.getElementById("prog");
    const remarksField = document.querySelector("textarea[name='remarks']");

    divisionSelect.parentElement.appendChild(progressContainer);

    divisionSelect.addEventListener("change", function () {
    const selectedDivisionId = divisionSelect.value;

    // Clear any existing checkboxes
    progressContainer.innerHTML = "";

    if (selectedDivisionId) {
        // Fetch saved stages for the selected division
        fetch(`get_saved_stages.php?divisionId=${selectedDivisionId}`)
            .then((response) => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then((data) => {
                if (data.success) {
                    const savedStages = data.savedStages;

                    // Handle all divisions with 5 stages (20% each)
                    for (let i = 1; i <= 5; i++) {
                        const checkbox = document.createElement("input");
                        checkbox.type = "checkbox";
                        checkbox.value = 20; // Each stage is worth 20%
                        checkbox.id = `stage-${i}`;
                        checkbox.name = `stage-${i}`;
                        checkbox.dataset.stage = i; // Add stage metadata

                        // Disable checkbox if the stage is completed
                        if (savedStages.includes(`Stage ${i}`)) {
                            checkbox.checked = true; // Mark as checked
                            checkbox.disabled = true; // Disable the checkbox
                        } else {
                            checkbox.addEventListener("change", updateProgress);
                        }

                        const label = document.createElement("label");
                        label.htmlFor = `stage-${i}`;
                        label.innerText = `Stage ${i} (20%)`;

                        const div = document.createElement("div");
                        div.appendChild(checkbox);
                        div.appendChild(label);

                        progressContainer.appendChild(div);
                    }
                } else {
                    alert("Error fetching saved stages: " + data.error);
                }
            })
            .catch((error) => {
                console.error("Error:", error);
                alert("Failed to fetch saved stages.");
            });
    }
});

function updateProgress() {
    const checkboxes = progressContainer.querySelectorAll("input[type='checkbox']:checked:not([disabled])");
    let totalProgress = 0;

    checkboxes.forEach((checkbox) => {
        totalProgress += parseInt(checkbox.value);
    });

    progressField.value = totalProgress;
    remarksField.value = `Completed stages: ${checkboxes.length}`;
    }
});



</script>
