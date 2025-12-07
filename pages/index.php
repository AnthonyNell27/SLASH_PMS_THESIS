<?php 
include '../includes/auth.php';
include '../includes/header.php'; 
include '../includes/db.php'; 

// Query to fetch overdue and upcoming overdue projects, excluding '0000-00-00' dates
$notificationQuery = "
    SELECT project_id, project, deadline, 
    CASE 
        WHEN deadline < CURDATE() THEN 'Overdue' 
        WHEN deadline >= CURDATE() AND deadline <= DATE_ADD(CURDATE(), INTERVAL 3 DAY) THEN 'Upcoming Due'
    END AS status
    FROM projects 
    WHERE io = '1' 
      AND deadline != '0000-00-00'
      AND (deadline < CURDATE() 
      OR (deadline >= CURDATE() AND deadline <= DATE_ADD(CURDATE(), INTERVAL 3 DAY)))
";

$notificationResult = mysqli_query($conn, $notificationQuery);

$overdueProjects = [];
$upcomingProjects = [];

// Query to fetch overdue divisions, excluding '0000-00-00' dates
$divisionQuery = "
    SELECT pp.project_id, pd.division, pp.duration_deadline, p.project 
    FROM project_partition pp
    JOIN project_division pd ON pp.pd_id = pd.pd_id
    JOIN projects p ON pp.project_id = p.project_id
    WHERE pp.duration_deadline != '0000-00-00'
      AND pp.duration_deadline < CURDATE()
";

$divisionResult = mysqli_query($conn, $divisionQuery);

$overdueDivisions = [];

// Query to fetch upcoming division deadlines within 3 days
$upcomingDivisionQuery = "
    SELECT pp.project_id, pd.division, pp.duration_deadline, p.project 
    FROM project_partition pp
    JOIN project_division pd ON pp.pd_id = pd.pd_id
    JOIN projects p ON pp.project_id = p.project_id
    WHERE pp.duration_deadline != '0000-00-00'
      AND pp.duration_deadline >= CURDATE()
      AND pp.duration_deadline <= DATE_ADD(CURDATE(), INTERVAL 3 DAY)
";

$upcomingDivisionResult = mysqli_query($conn, $upcomingDivisionQuery);

$upcomingDivisions = [];

// Process project notifications
while ($row = mysqli_fetch_assoc($notificationResult)) {
    if ($row['status'] == 'Overdue') {
        $overdueProjects[] = $row;
    } elseif ($row['status'] == 'Upcoming Due') {
        $upcomingProjects[] = $row;
    }
}

// Process overdue division notifications
while ($row = mysqli_fetch_assoc($divisionResult)) {
    $overdueDivisions[] = $row;
}

// Process upcoming division notifications
while ($row = mysqli_fetch_assoc($upcomingDivisionResult)) {
    $upcomingDivisions[] = $row;
}

// Count the total notifications (overdue + upcoming + overdue divisions + upcoming divisions)
$totalNotifications = count($overdueProjects) + count($upcomingProjects) + count($overdueDivisions) + count($upcomingDivisions);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Management System</title>
    <!-- Include FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<style>
    #page-wrapper {
        background-color: #EFF2F1 !important;
    }

    /* Style for notification badge */
    .badge {
        background-color: red;
        color: white;
        position: absolute;
        top: 5px; /* Adjusted to move the badge up */
        right: 10px; /* Adjusted to move the badge closer to the right */
        padding: 2px 5px; /* Smaller padding */
        font-size: 12px; /* Smaller font size */
        border-radius: 50%; /* Make it circular */
    }

    /* Make notification list more expandable and detailed */
    .dropdown-menu {
        width: 400px; /* Wider dropdown for detailed notifications */
        max-height: 500px; /* Set max height to make it scrollable */
        overflow-y: auto;  /* Enable vertical scrolling */
        padding: 15px;
    }

    /* Notification card style */
    .notification-item {
        padding: 10px;
        border-bottom: 1px solid #ccc;
        display: flex;
        flex-direction: column;
    }

    .notification-item:last-child {
        border-bottom: none; /* Remove bottom border from the last item */
    }

    .notification-item i {
        margin-right: 10px;
    }

    .notification-project-name {
        font-weight: bold;
    }

    .notification-time {
        color: #888;
        font-size: 12px;
    }

    /* Add hover effect to each notification */
    .notification-item:hover {
        background-color: #f9f9f9;
        cursor: pointer;
    }

    /* Header styles for different sections */
    .notification-header {
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 10px;
        color: #555;
    }

    .no-notifications {
        text-align: center;
        color: #888;
        font-size: 14px;
    }
</style>
<body style="background-color:rgba(241, 241, 241, 0.9) !important">
    <div id="wrapper">
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <div class="navbar-header" style="display: flex; align-items: center;">
                <a href="index.php?page=home">
                    <img src="https://www.slash.ph/wp-content/uploads/2016/05/test.png" alt="Logo" style="height: 50px; margin-right: 10px;">
                </a>
                <a class="navbar-brand" href="index.php?page=home"><b>Project Management System</b></a>
            </div>
            <ul class="nav navbar-right top-nav">
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="fa fa-bell"></i> 
                        <?php if ($totalNotifications > 0): ?>
                            <span class="badge"><?php echo $totalNotifications; ?></span>
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu">
                        <?php if (count($overdueProjects) > 0): ?>
                            <div class="notification-header">Overdue Projects</div>
                            <?php foreach ($overdueProjects as $project): ?>
                                <div class="notification-item">
                                    <a href="index.php?page=project_detail&id=<?php echo htmlspecialchars($project['project_id']); ?>&action=view details">
                                        <i class="fa fa-exclamation-circle text-danger"></i>
                                        <span class="notification-project-name"><?php echo htmlspecialchars($project['project']); ?></span>
                                        <div class="notification-time">Due on: <?php echo date("F d, Y", strtotime($project['deadline'])); ?></div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <?php if (count($upcomingProjects) > 0): ?>
                            <div class="notification-header">Upcoming Due Projects</div>
                            <?php foreach ($upcomingProjects as $project): ?>
                                <div class="notification-item">
                                    <a href="index.php?page=project_detail&id=<?php echo htmlspecialchars($project['project_id']); ?>&action=view details">
                                        <i class="fa fa-clock text-warning"></i>
                                        <span class="notification-project-name"><?php echo htmlspecialchars($project['project']); ?></span>
                                        <div class="notification-time">Due on: <?php echo date("F d, Y", strtotime($project['deadline'])); ?></div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <?php if (count($overdueDivisions) > 0): ?>
                            <div class="notification-header">Overdue Divisions</div>
                            <?php foreach ($overdueDivisions as $division): ?>
                                <div class="notification-item">
                                    <a href="index.php?page=project_detail&id=<?php echo htmlspecialchars($division['project_id']); ?>&action=view details">
                                        <i class="fa fa-exclamation-circle text-danger"></i>
                                        <span class="notification-project-name"><?php echo htmlspecialchars($division['division']); ?> (<?php echo htmlspecialchars($division['project']); ?>)</span>
                                        <div class="notification-time">Due on: <?php echo date("F d, Y", strtotime($division['duration_deadline'])); ?></div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <?php if (count($upcomingDivisions) > 0): ?>
                            <div class="notification-header">Upcoming Division Deadlines</div>
                            <?php foreach ($upcomingDivisions as $division): ?>
                                <div class="notification-item">
                                    <a href="index.php?page=project_detail&id=<?php echo htmlspecialchars($division['project_id']); ?>&action=view details">
                                        <i class="fa fa-clock text-warning"></i>
                                        <span class="notification-project-name"><?php echo htmlspecialchars($division['division']); ?> (<?php echo htmlspecialchars($division['project']); ?>)</span>
                                        <div class="notification-time">Due on: <?php echo date("F d, Y", strtotime($division['duration_deadline'])); ?></div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <?php if ($totalNotifications == 0): ?>
                            <div class="no-notifications">No new notifications</div>
                        <?php endif; ?>
                    </ul>
                </li>
            
        

                <!-- User Dropdown -->
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-user"></i> 
                    <?php echo $_SESSION['NAME']?>
                    <b class="caret"></b></a>
                    <ul class="dropdown-menu">
                        <li>
                            <a href="#manage_account" data-toggle="modal" ><i class="fa fa-fw fa-pencil"></i>Account</a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="../includes/logout.php"><i class="fa fa-fw fa-power-off"></i> Log Out</a>
                        </li>
                    </ul>
                </li>
            </ul>
            <div class="collapse navbar-collapse navbar-ex1-collapse">
                <?php include '../includes/sidebar.php'; ?>
            </div>
        </nav>

        <div id="page-wrapper">
            <div class="container-fluid">
                <?php
                    error_reporting(E_ALL ^ E_NOTICE);
                    
                    $page = isset($_GET['page']) && !empty($_GET['page']) ? $_GET['page'] : 'home';
                    
                    $pages = array(
                        'home', 'position', 'employee', 'employee_profile', 
                        'division', 'project_list', 'project_detail', 
                        'progress', 'update_progress', 'user_list', 
                        'attendance', 'project_team', 'reports', 'Audit_logs'
                    );
                    
                    if (!empty($page)) {
                        if (in_array($page, $pages)) {
                            if ($page == 'Audit_logs') { // Fix syntax: 'if' requires parentheses.
                                $page = 'audit_logs'; // Correctly set to lowercase version.
                                $page .= '.php'; // Add file extension.
                            } else {
                                $page .= '.php'; // Add file extension directly.
                            }
                    
                            include($page);
                        } else {
                            echo 'Page not found. Return <a href="index.php?page=home">home</a>';
                        }
                    }
                ?>

            </div>
        </div>
    </div>

    <!-- Manage Account Modal -->
    <div id="manage_account" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog"> 
            <div class="modal-content modal-md">  
                <div class="modal-header">  
                    <h4 class="modal-title" id='head'>
                        <i class=""></i> Manage Account
                    </h4> 
                    <div id="retCode10"></div>
                </div> 
                <div class="modal-body">
                    <div class="form-horizontal">
                        <?php
                        include '../includes/db.php';
                        $query2 = mysqli_query($conn, "SELECT *, CONCAT(lastname, ', ', firstname, ' ', midname) as name, users.io as status FROM users NATURAL JOIN employee WHERE uid = '".$_SESSION['UID']."' ");
                        $row2 = mysqli_fetch_assoc($query2);  
                        ?>
                        <div id="retCode1">
                            <div class="alert alert-success" id="msg20"><i class="fa fa-check"></i> Data successfully updated. </div>
                        </div>
                        <div id="retCode1">
                            <div class="alert alert-danger" id="msg21"><i class="fa fa-check"></i> Password is Incorrect. </div>
                        </div>
                        <form id="update_user_form2" method="POST">
                            <div class="form-group">
                                <input type="hidden" value="<?php echo $row2['uid'] ?>" name="uid">
                            </div>
                            <br><br>
                            <div class="form-group">
                                <div class="col-sm-4 text-right"><label for="us">Username:</label></div>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control input-sm" id="us" value="<?php echo $row2['username'] ?>" name="user">
                                </div>
                            </div>
                            <br><br>
                            <div class="form-group">
                                <div class="col-sm-4 text-right"><label for="npass">New Password:</label></div>
                                <div class="col-sm-8">
                                    <input type="password" class="form-control input-sm" id="npass" name="npass">
                                </div>
                            </div>
                            <br><br>
                            <div class="form-group">
                                <div class="col-sm-4 text-right"><label for="cpass">Current Password:</label></div>
                                <div class="col-sm-8">
                                    <input type="password" class="form-control input-sm" id="cpass" name="current">
                                </div>
                            </div>
                            <br>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-md btn-info" id="btn_sub"><i class="fa fa-save"></i> Save</button>
                                <button data-dismiss="modal" class="btn btn-md btn-info"><i class="glyphicon glyphicon-close"></i>Close</button>
                            </form>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#msg20').hide();
            $('#msg21').hide();
        });
        jQuery("#update_user_form2").submit(function(e) {
            e.preventDefault();
            var formData = jQuery(this).serialize();
            $.ajax({
                type: "POST",
                url: "../forms/update_forms.php?action=user2",
                data: formData,
                success: function(html) {
                    $('#retCode10').append(html);
                }
            });
            return false;
        });
        function rep_portfolio() {
            var eid = $('#reid').val();
            window.open('printable_portfolio.php?id=' + eid);
            $('#Project Manager_portfolio_report').modal('close');
        }
        function rep_proj_list() {
            var stats = $('#stats').val();
            window.open('printable_project_report.php?status=' + stats);
            $('#proj_list_report').modal('close');
        }
        function rep_proj_prog() {
            var pp = $('#pp').val();
            window.open('printable_progress_report.php?id=' + pp);
            $('#proj_list_report').modal('close');
        }
        function rep_att() {
            var sm = $('#sm').val();
            window.open('printable_attendance.php?d=' + sm);
            $('#proj_list_report').modal('close');
        }
    </script>
</body>
</html>
