<div class="col-md-12">
    <h4>List of Project Divisions</h4>
    <hr style="border-bottom:1px solid black"></hr>
</div>

<div class="col-lg-8">
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title"><strong>List of Divisions</strong></h3>
        </div>
        <div class="panel-body">
            <table id="position" class="table table-bordered table-condensed">
                <thead>
                    <tr id="heads">
                        <th class="col-md-1 text-center">Divisions ID</th>
                        <th class="col-md-2 text-center">Divisions</th>
                        <th class="col-md-1 text-center">Project Type</th>
                        <th class="col-md-1 text-center"></th>
                    </tr>
                </thead>
                <tbody>
                <?php
include '../includes/db.php';
$division_type = isset($_GET['division_type']) ? $_GET['division_type'] : '';
$query = "SELECT * FROM project_division";

if ($division_type != '') {
    $query .= " WHERE division_type = '$division_type'";
}

$query .= " ORDER BY pd_id ASC"; // Updated to order by pd_id in ascending order
$result = mysqli_query($conn, $query);
$i = 1;
while($row = mysqli_fetch_assoc($result)) {
    $id = $row['pd_id'];
?>
<tr>
    <td class="text-center"><?php echo $i++; ?></td>
    <td class="text-center"><?php echo $row['division']; ?><input type="hidden" id="div<?php echo $id; ?>" value="<?php echo $row['division']; ?>"></td>
    <td class="text-center">
        <?php 
        if($row['project_type'] == '1'){
            echo 'Voice / Non-Voice / Voice / Non-Voice';
        } elseif($row['project_type'] == '3'){
            echo 'Non-Voice';
        } elseif($row['project_type'] == '0'){
            echo 'All';
        } elseif($row['project_type'] == '4'){
            echo 'Voice / Non-Voice'; 
        }
        ?>
        <input type="hidden" id="typ<?php echo $id; ?>" value="<?php echo $row['project_type']; ?>">
    </td>
    
    <td class="text-center"><center><a onclick="update_div(<?php echo $id; ?>)"><i class="fa fa-pencil"></i> edit</a></center></td>
</tr>
<?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="col-md-4">
    <a class="col-sm-12 btn btn-md btn-info" id="add_div" onclick="add_form()"><center><i class="fa fa-plus"></i> Add</center></a>
    <br>
    <div id="add_form">
        <h4 id="frm-title">New Division</h4>
        <hr style="border-bottom:1px solid grey"></hr>

        <form method="POST" id="pos_form">
            <div class="form-horizontal">
                <div class="form-group">
                    <div class="col-sm-4"><label class="control-label" for="pos">Division:</label></div>
                    <div class="col-sm-7">
                        <input type="text" class="form-control input-sm" style="text-transform:capitalize" autocomplete="off" name="division" id="pos" required/>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-sm-4"><label class="control-label" for="pos">Project Type:</label></div>
                    <div class="col-sm-7">
                        <select class="form-control input-sm" name="p_type" id="p_type" required>
                            <option value="1">Voice</option>
                            <option value="3">Non-Voice</option>
                            <option value="4">Voice / Non-Voice</option>
                        </select>
                    </div>
                </div>
               
            <input type="hidden" name="id" id="id">
            <hr style="border-bottom:1px solid grey"></hr>

            <div class="form-horizontal">
                <div class="form-group">
                    <div class="col-sm-12">
                        <center>
                            <button class="col-sm-4 btn btn-info btn-sm" id="save_pos">Save</button>
                            <div class="col-sm-4"></div> 
                            <a class="col-sm-4 btn btn-info btn-sm" onclick="can_pos()">Cancel</a> 
                        </center>
                    </div>
                </div>
            </div>
            <hr style="border-bottom:1px solid grey"></hr>
        </form>
    </div>
</div>

<div id="retCode1"></div>
<script>
    jQuery(document).ready(function(){
        jQuery("#pos_form").submit(function(e){
            e.preventDefault();
            var formData = jQuery(this).serialize();
            var id = $('#id').val();
            var action = id == '' ? '../forms/add_forms.php?action=division' : '../forms/update_forms.php?action=division';
            $.ajax({
                type: "POST",
                url: action,
                data: formData,
                success: function(html){
                    $('#retCode1').html(html);
                    var delay = 1500;
                    setTimeout(function(){ window.location = 'index.php?page=division'; }, delay);  
                }
            });
            return false;
        });
    });

    function filterDivisions() {
        var type = document.getElementById('division_type_filter').value;
        window.location.href = 'divisions.php?division_type=' + type;
    }

    $(document).ready(function(){
        $('#add_form').hide();
    });

    function add_form(){
        $('#add_div').hide();
        $('#add_form').show('SlideDown');
    }

    function can_pos(){
        $('#add_form').hide('slideUp');
        $('#add_div').show('SlideDown');
        $('#pos').val('');
        $('#id').val('');
        $('#p_typ').val('');
        $('#p_typ').html('');
    }

    function update_div(i){
        var div = $('#div'+i).val();
        var typ = $('#typ'+i).val();
        $('#pos').val(div);
        $('#p_typ').val(typ);
        if(typ == '1'){
            $('#p_typ').html('Voice / Non-Voice / Voice / Non-Voice');
        }else if(typ == '3'){
            $('#p_typ').html('Non-Voice');
        }else if(typ == '4'){
            $('#p_typ').html('Voice / Non-Voice');
        }
        $('#id').val(i);
        $('#frm-title').html('Update Division.');
        $('#add_div').hide();
        $('#add_form').show('SlideDown');
    }
</script>

<script type="text/javascript">
    $(function() {
        $("#position").dataTable({
            "aaSorting": [[0, 'asc']],
            "columnDefs": [{ "targets": [1], "orderable": false }]
        });

        var table = $('#position').DataTable(); 
        var data = table.rows().data();
        var firstRowData = data[0];
        table.row(0).remove().draw();
        table.row.add(firstRowData).draw();
    });
</script>
