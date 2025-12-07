
<style>
    .remarks-input {
        width: 150px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .remarks-container {
        display: flex;
        align-items: center;
    }

    .remarks-container input[type="text"] {
        flex: 1;
        margin-right: 5px;
    }
</style>


<div class="col-md-12">
    <h4>List of Projects</h4>
    <hr style="border-bottom:1px solid black"></hr>
</div>
<div class="col-lg-12">
    <div class="col-md-11 col-md-offset-10">
            <?php if($_SESSION['TYPE'] == 1): ?>
            <a class="col-sm-2 btn btn-md btn-info" href="#new_project" data-toggle="modal">
            <center><i class="fa fa-plus"></i> New Project</center>
            <?php endif; ?> 
        </a>
    </div>
    <br>
    <br>

    <div class="panel panel-default">
        <div class="panel-heading">
            <?php
            $btn_class1 = ($_GET['io'] == '1') ? 'class="btn btn-md btn-success"' : 'class="btn btn-md btn-default"';
            $btn_class = ($_GET['io'] == '2') ? 'class="btn btn-md btn-success"' : 'class="btn btn-md btn-default"';
            $btn_class2 = ($_GET['io'] == '3') ? 'class="btn btn-md btn-success"' : 'class="btn btn-md btn-default"';
            ?>
            <a href="index.php?page=project_list&io=1" <?php echo $btn_class1 ?>>On going</a>
            <a href="index.php?page=project_list&io=2" <?php echo $btn_class ?>>Finished</a>
            <a href="index.php?page=project_list&io=3" <?php echo $btn_class2 ?>>Canceled</a>
        </div>
        <div class="panel-body">
            <table id="position" class="table table-bordered table-condensed">
                <thead>
                    <tr id="heads">
                        <th class="col-md-2 text-center">Project ID</th>
                        <th class="col-md-2 text-center">Project Name</th>
                        <th class="col-md-2 text-center">Client</th>
                        <th class="col-md-2 text-center">Location</th>
                        <th class="col-md-1 text-center">Deadline</th>
                        <th class="col-md-1 text-center"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include '../includes/db.php';

                    $query = mysqli_query($conn, "SELECT * FROM projects where io = '" . $_GET['io'] . "'");
                    while ($row = mysqli_fetch_assoc($query)) {
                        $id = $row['project_id'];
                        
                    ?>
                        <tr>
                            <td style="text-transform:capitalize" class="text-center"><?php echo $row['project_id'] ?></td>
                            <td style="text-transform:capitalize" class="text-center"><?php echo $row['project'] ?></td>
                            <td style="text-transform:capitalize" class="text-center"><?php echo $row['client'] ?></td>
                            <td style="text-transform:capitalize" class="text-center"><?php echo $row['location'] ?></td>
                            <td style="text-transform:capitalize" class="text-center">
    <?php echo ($row['deadline'] == '0000-00-00') ? 'N/A' : date("M. d, Y", strtotime($row['deadline'])) ?>
</td>

                            </td>
                            <td style="text-transform:capitalize" class="text-center">
                                <center>
                                    <a href="index.php?page=project_detail&id=<?php echo $id ?>&stats=<?php echo $_GET['io'] ?>">
                                        <i class="fa fa-eye"></i> View
                                    </a>
                                </center>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../includes/add_modal.php' ?>

<div id="retCode1"></div>

<script>
    jQuery(document).ready(function() {
        jQuery("#proj_form").submit(function(e) {
            e.preventDefault();
            var formData = jQuery(this).serialize();

            $.ajax({
                type: "POST",
                url: "../forms/add_forms.php?action=project",
                data: formData,
                success: function(html) {
                    $('#retCode1').html(html);
                }
            });
            return false;
        });
    });

    $(function() {
        $("#position").dataTable({
            "aaSorting": [
                [2, "desc"]
            ]
        });
    });
</script>

