<div class="panel panel-default">
    <div class="panel-body">
        <table id="teams" class="table table-bordered">
            <thead>
                <tr>
                    <th class="col-md-2 text-center">Project Name</th>
                    <th class="col-md-2 text-center">Project Manager</th>
                    <th class="col-md-2 text-center">MEMBER/s</th>
                    <th class="col-md-2 text-center">Assigned Projects</th>
                    <th class="col-md-1 text-center">Status</th>
                    <th width="10%" class="text-center"></th>
                </tr>
            </thead>
            <tbody>
                <?php
                include "../includes/db.php";

                // Query to get project teams, members, and assigned projects for each team
                $query = mysqli_query($conn, "
                    SELECT 
                        pt.tid, 
                        pt.team_name, 
                        pt.pio, 
                        CONCAT(e.firstname, ', ', e.lastname, ' ', e.midname) AS manager_name, 
                        GROUP_CONCAT(p.project ORDER BY p.project_id ASC SEPARATOR '||') AS assigned_projects 
                    FROM project_team pt 
                    LEFT JOIN employee e ON pt.eid = e.eid 
                    LEFT JOIN projects p ON pt.tid = p.tid
                    GROUP BY pt.tid
                ");

                while ($row = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <!-- Display Team Name -->
                        <td>
                            <?php 
                            if ($row['team_name'] !== null) {
                                echo ucwords($row['team_name']);
                            } else {
                                echo "No team name assigned";
                            }
                            ?>
                        </td>

                        <!-- Display Project Manager -->
                        <td>
                            <?php 
                            if ($row['manager_name'] !== null) {
                                echo ucwords($row['manager_name']);
                            } else {
                                echo "Name not available";
                            }
                            ?>
                        </td>

                        <!-- Display Team Members -->
                        <td>
                            <?php
                            // Query to get team members for the current team
                            $query2 = mysqli_query($conn, "
                                SELECT CONCAT(e.firstname, ', ', e.lastname, ' ', e.midname) AS member_name 
                                FROM team_member tm 
                                LEFT JOIN employee e ON tm.eid = e.eid 
                                WHERE tm.tid = '" . $row['tid'] . "'
                            ");
                            while ($row2 = mysqli_fetch_assoc($query2)) { ?>
                                - <?php 
                                if ($row2['member_name'] !== null) {
                                    echo ucwords($row2['member_name']) . "<br>";
                                } else {
                                    echo "Name not available<br>";
                                }
                                ?>
                            <?php } ?>
                        </td>

                        <!-- Display Assigned Projects -->
                        <td class="text-center">
                            <?php 
                            if ($row['assigned_projects'] !== null) {
                                // Explode the concatenated projects and display as a bullet list
                                $projects = explode('||', $row['assigned_projects']);
                                echo "<ul>";
                                foreach ($projects as $project) {
                                    echo "<li>" . ucwords($project) . "</li>";
                                }
                                echo "</ul>";
                            } else {
                                echo "No project assigned";
                            }
                            ?>
                        </td>

                        <!-- Display Status -->
                        <td>
                            <center>
                                <?php
                                if ($row['pio'] == '1') {
                                    echo '<a href="../forms/update_forms.php?action=team_stats&io=0&id='.$row['tid'].'" class="btn btn-sm btn-success">Active</a>';
                                } else {
                                    echo '<a href="../forms/update_forms.php?action=team_stats&io=1&id='.$row['tid'].'" class="btn btn-sm btn-danger">Inactive</a>';
                                }
                                ?>
                            </center>
                        </td>

                        <!-- Update Button -->
                        <td>
                            <center>
                                <a type="button" onclick="update_team(<?php echo $row['tid']; ?>)">
                                    <i class="fa fa-edit"></i> Update
                                </a>
                            </center>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>    
    </div>
</div>

<script type="text/javascript">
    $(function() {
        $("#teams").dataTable({
            "aaSorting": [[0, "asc"]]
        });
    });

    function update_team(i) {
        $.ajax({
            url: "update_team.php?id=" + i,
            success: function(html) {
                $('#team').html(html);
            }
        });
    }
</script>
