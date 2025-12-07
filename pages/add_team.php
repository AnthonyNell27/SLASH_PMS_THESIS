<?php include '../includes/db.php'; ?>
<?php
session_start(); // Ensure the session is started

// Get the current logged-in user's ID from the session
$userId = $_SESSION['UID'] ?? 0; // Assuming 'UID' stores the logged-in user's ID

// Fetch the logged-in user's details to populate the Project Manager dropdown
$fquery = mysqli_query($conn, "
    SELECT eid, CONCAT(lastname, ', ', firstname, ' ', midname) AS name, date_added, ecode 
    FROM employee 
    WHERE eid = '$userId'
");
?>
<div class="panel panel-default">
    <div class="panel-body">
        <form method="POST" id="teams" class="form-horizontal">
            <div class="row">
                <div class="col-md-4">

                <div class="form-group">
    <div class="col-sm-2"><label for="">Project Name:</label></div>
    <div class="col-sm-10">
        <input type="text" name="team_name" id="team_name" class="form-control" placeholder="Enter Team Name" required>
    </div>
</div>


                    <div class="form-group">
                        <div class="col-sm-2"><label for="">Project Manager:</label></div>
                        <div class="col-sm-10">
                            <select name="fid" id="fid" class="form-control chosen-select" data-placeholder="Select Employee">
                                <option></option>
                                <?php
                                // Populate the dropdown with only the logged-in user's information
                                while ($frow = mysqli_fetch_assoc($fquery)) {
                                    $ecod = date("Y", strtotime($frow['date_added'])) . $frow['ecode'];
                                    echo '<option value="' . $frow['eid'] . '">' . ucwords($frow['name']) . ' | ' . $ecod . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
    <div class="col-sm-2"><label for="">Member:</label></div>
    <div class="col-sm-10">
        <select name="mid" id="mid" class="form-control chosen-select" data-placeholder="Select Employee">
            <option></option>
            <?php
            // Query to fetch members with fewer than 5 team assignments
            $mquery = mysqli_query($conn, "
    SELECT 
        e.eid, 
        CONCAT(e.lastname, ', ', e.firstname, ' ', e.midname) AS name, 
        p.position AS position, 
        e.date_added, 
        e.ecode 
    FROM employee e
    NATURAL JOIN position p
    LEFT JOIN team_member tm ON e.eid = tm.eid
    WHERE p.position NOT LIKE 'Project Manager%'
    AND p.position NOT LIKE 'Administrator%'
    GROUP BY e.eid
    HAVING COUNT(tm.tid) < 5
");

while ($mrow = mysqli_fetch_assoc($mquery)) {
    $ecodd = date("Y", strtotime($mrow['date_added'])) . $mrow['ecode'];
    echo '<option value="' . $mrow['eid'] . '">' . ucwords($mrow['name']) . ' | ' . ucwords($mrow['position']) . ' | ' . $ecodd . '</option>';
}
            ?>
        </select>
    </div>
</div>
                    <div class="col-sm-12"><a onclick="mem_list()" style="float:right" class="btn btn-sm btn-info"><i class="fa fa-plus"></i></a></div>
                </div>
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th class="col-sm-2 text-center">Name</th>
                                <th width="1% !important"></th>
                            </tr>
                        </thead>
                        <tbody id="mem">
                        </tbody>
                    </table>
                    <center>
                        <button class="btn-sm btn-info">Save</button>
                        <button type="button" onclick="window.location.reload()" class="btn-sm btn-info">Cancel</button>
                    </center>
                </div>
            </div>
        </form>
    </div>
</div>
<div id="rcode"></div>
<script>
    function mem_list(){
        var id = $('#mid').val();
        $.ajax({
            url:"member.php?id="+id,
            success:function (data){
                $('#mem').append(data);
            }
        });
    }
    function rem_mem(i){
        $('#m'+i).remove();
    }

    jQuery(document).ready(function(){
        jQuery("#teams").submit(function(e){
            e.preventDefault();
            var formData = jQuery(this).serialize();

            $.ajax({
                type: "POST",
                url: "../forms/add_forms.php?action=team",
                data: formData,
                success: function(html){
                    $('#rcode').html('<center><div class="alert alert-success"><h4 id="msg"><i class="fa fa-fw fa-check"></i>  Data Successfully Added.</h4><div></center>');
                    var delay = 2000;
                    setTimeout(function(){ window.location.reload(); }, delay);  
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
