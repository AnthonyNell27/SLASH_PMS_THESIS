<?php
include '../includes/db.php';
?>

<div class="col-md-12">
    <h4>Project Progress</h4>
    <div class="col-md-5 col-md-offset-3">
        <div class="input-group">
            <span class="input-group-addon"> <i class="fa fa-search " aria-hidden="true"></i></span>
            <input type="text" class="form-control input-md" id="search" onkeydown="search_query()" onkeyup="search_query()" placeholder="Search.." />
        </div>
    </div><br>
    <hr style="border-bottom:1px solid grey"></hr>
</div>

<style>
    .control-label {
        text-transform: capitalize;
    }
</style>

<div class="col-md-12">
    <div id="prog_body">
        <?php 
        $sql = mysqli_query($conn, "SELECT *, CONCAT(lastname,', ',firstname, ' ',midname) as name FROM projects LEFT JOIN project_team ON projects.tid = project_team.tid LEFT JOIN employee ON project_team.eid = employee.eid ORDER BY deadline ASC");
        while ($proj = mysqli_fetch_assoc($sql)) {
            $id = $proj['project_id'];
        ?>
        <div class="panel panel-default">
            <div class="panel-body">
                <div class="col-sm-4">
                    <center><img src="../images/<?php echo $proj['site_pic'] ?>" width="200px" height="230px" alt=""></center><br>
                    <center><h4><b><?php echo $proj['project'] ?></b></h4></center>
                </div>
                <div class="col-sm-8"><?php include 'progress_chart.php'; ?></div><br>
                <div class="col-sm-12 col-sm-offset-11">
                    <a href="index.php?page=update_progress&id=<?php echo $id ?>" class="btn btn-sm btn-info"><i class="fa fa-edit"></i> Update</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<script>
    function search_query(){
        var name = $('#search').val();
        $.ajax({
            url: "prog_search.php?name=" + name,
            beforeSend: function(){
                $('#prog_body').html("Please Wait......");
            },
            success: function (html){
                $('#prog_body').html(html);
            }
        });
    }
</script>
