<?php
session_start();
include '../includes/db.php';
$action = $_GET['action'] ?? '';
// Helper function to log actions to the audit_logs table
function logAction($conn, $userId, $action, $entityType = null, $entityId = null, $details = null) {
    $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, action, entity_type, entity_id, details) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issis", $userId, $action, $entityType, $entityId, $details);
    $stmt->execute();
    $stmt->close();
}


$userId = $_SESSION['user_id'] ?? 0; // Default to 0 if not set

$action = $_GET['action'] ?? '';

// Example: Update user details
// Example: Update user details
if ($action == 'user') {
    $uid = $_POST['uid'];
    $user = $_POST['user'];
    $pass = $_POST['pass'];
    $u_type = $_POST['u_type'];
    $status = $_POST['status'];

    $old_data_query = mysqli_query($conn, "SELECT * FROM users WHERE uid = '$uid'");
    $old_data = mysqli_fetch_assoc($old_data_query);

    $changes = [];
    if ($old_data['username'] != $user) {
        $changes[] = "Username changed from '{$old_data['username']}' to '$user'";
    }
    if ($old_data['password'] != $pass) {
        $changes[] = "Password changed";
    }
    if ($old_data['user_type'] != $u_type) {
        $changes[] = "User type changed from '{$old_data['user_type']}' to '$u_type'";
    }
    if ($old_data['io'] != $status) {
        $old_status = ($old_data['io'] == '1') ? 'Active' : 'Inactive';
        $new_status = ($status == '1') ? 'Active' : 'Inactive';
        $changes[] = "Status changed from '$old_status' to '$new_status'";
    }
    $details = implode(", ", $changes);

    if ($query = mysqli_query($conn, "UPDATE users SET username = '$user', password = '$pass', user_type = '$u_type', io = '$status' WHERE uid = '$uid'")) {
        logAction($conn, $userId, "Updated user details", "user", $uid, $details);
        echo '<div class="alert alert-success" id="msg2"><i class="fa fa-check"></i> Data successfully updated. </div>
        <script>$("#msg2").show("SlideDown");</script>';
    } else {
        echo "<script>alert('Updating data failed!')</script>";
    }
}

// Update user password
if ($action == 'user2') {
    $uid = $_POST['uid'];
    $query20 = mysqli_query($conn, "SELECT * FROM users WHERE uid = '$uid'");
    $row20 = mysqli_fetch_assoc($query20);
    $cpass = $_POST['current'];
    $user = $_POST['user'];
    $npass = $_POST['npass'];

    if ($cpass == $row20['password']) {
        if ($query = mysqli_query($conn, "UPDATE users SET username = '$user', password = '$npass' WHERE uid = '$uid'")) {
            logAction($conn, $userId, "Updated user password", "user", $uid, "Updated password for user '$user'");
            echo '<script>$("#msg20").show("SlideDown"); $("#msg21").hide();
            var delay = 2000;
            setTimeout(function(){ window.location.reload(); }, delay);</script>';
        } else {
            echo "<script>alert('Updating data failed!')</script>";
        }
    } else {
        echo '<script>$("#msg21").show("SlideDown");</script>';
    }
}


// Update position details
if ($action == 'position') {
    $id = $_POST['id'];
    $pos = $_POST['pos'];
    $dr = $_POST['dr'];

    // Fetch existing position details for comparison
    $old_data_query = mysqli_query($conn, "SELECT * FROM position WHERE pid = '$id'");
    $old_data = mysqli_fetch_assoc($old_data_query);

    $changes = [];

    // Check each field and record changes
    if ($old_data['position'] != $pos) {
        $changes[] = "Position name changed from '{$old_data['position']}' to '$pos'";
    }
    if ($old_data['dept'] != $dr) {
        $changes[] = "Department changed from '{$old_data['dept']}' to '$dr'";
    }

    // Concatenate the changes if any, otherwise skip logging
    $details = implode(", ", $changes);

    if (mysqli_query($conn, "UPDATE position SET dept = '$dr', position = '$pos' WHERE pid = '$id'")) {
        // Only log if there were actual changes
        if (!empty($details)) {
            logAction($conn, $userId, "Updated position details", "position", $id, $details);
        }
        
        // Show a success message
        echo '<h4 class="alert alert-success"><i class="fa fa-fw fa-check"></i> Data successfully updated.</h4>';
    } else {
        // Show an error message if update failed
        echo "<script>alert('Updating data failed!')</script>";
    }
}

// Update division details
if ($action == 'division') {
    $id = $_POST['id'];
    $division = $_POST['division'];
    $p_type = $_POST['p_type'];

    $old_data_query = mysqli_query($conn, "SELECT * FROM project_division WHERE pd_id = '$id'");
    $old_data = mysqli_fetch_assoc($old_data_query);

    $changes = [];
    if ($old_data['division'] != $division) $changes[] = "Division name changed from '{$old_data['division']}' to '$division'";
    if ($old_data['project_type'] != $p_type) $changes[] = "Project type changed from '{$old_data['project_type']}' to '$p_type'";

    $details = implode(", ", $changes);

    if ($query = mysqli_query($conn, "UPDATE project_division SET division = '$division', project_type = '$p_type' WHERE pd_id = '$id'")) {
        logAction($conn, $userId, "Updated division details", "division", $id, $details);
        echo '<script>$("#msg").html("Data successfully updated.");</script>';
    } else {
        echo "<script>alert('Updating data failed!')</script>";
    }
}

// Update employee picture
if ($action == 'change_pic') {
    $id = $_GET['id'];
    $rd2 = mt_rand(1000, 9999);
    $filename = basename($_FILES['file']['name']);
    $file = $rd2 . "_" . $filename;
    move_uploaded_file($_FILES['file']['tmp_name'], '../images/' . $file);

    $query = mysqli_query($conn, "UPDATE employee SET e_pic = '$file' WHERE eid = '$id'");
    if ($query) {
        logAction($conn, $userId, "Changed employee picture", "employee", $id);
        echo '<script>location.replace(document.referrer);</script>';
    }
}

// Update project picture
if ($action == 'change_pic2') {
    $id = $_GET['id'];
    $rd2 = mt_rand(1000, 9999);
    $filename = basename($_FILES['file']['name']);
    $file = $rd2 . "_" . $filename;
    move_uploaded_file($_FILES['file']['tmp_name'], '../images/' . $file);

    $query = mysqli_query($conn, "UPDATE projects SET site_pic = '$file' WHERE project_id = '$id'");
    if ($query) {
        logAction($conn, $userId, "Changed project picture", "project", $id);
        echo '<script>location.replace(document.referrer);</script>';
    }
}

// Update employee details
if ($action == 'employee') {
    $id = $_POST['id'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $mname = $_POST['mname'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];
    $bday = $_POST['bday'];
    $cn = $_POST['cn'];
    $edate = $_POST['edate'];
    $position = $_POST['position'];
    $status = $_POST['status'];
    $ps = $_POST['ps'];

    $old_data_query = mysqli_query($conn, "SELECT * FROM employee WHERE eid = '$id'");
    $old_data = mysqli_fetch_assoc($old_data_query);

    $changes = [];
    if ($old_data['lastname'] != $lname) {
        $changes[] = "Lastname changed from '{$old_data['lastname']}' to '$lname'";
    }
    if ($old_data['firstname'] != $fname) {
        $changes[] = "Firstname changed from '{$old_data['firstname']}' to '$fname'";
    }
    if ($old_data['midname'] != $mname) {
        $changes[] = "Middlename changed from '{$old_data['midname']}' to '$mname'";
    }
    if ($old_data['bday'] != $bday) {
        $changes[] = "Birthday changed from '{$old_data['bday']}' to '$bday'";
    }
    if ($old_data['contact_no'] != $cn) {
        $changes[] = "Contact number changed from '{$old_data['contact_no']}' to '$cn'";
    }
    if ($old_data['address'] != $address) {
        $changes[] = "Address changed from '{$old_data['address']}' to '$address'";
    }
    if ($old_data['date_employment'] != $edate) {
        $changes[] = "Employment date changed from '{$old_data['date_employment']}' to '$edate'";
    }

    // Convert numeric status to "Active" or "Inactive" before logging
    $old_status_text = ($old_data['status'] == '1') ? 'Active' : 'Inactive';
    $new_status_text = ($status == '1') ? 'Active' : 'Inactive';
    if ($old_data['status'] != $status) {
        $changes[] = "Status changed from '$old_status_text' to '$new_status_text'";
    }

    // Position field change
    if ($old_data['pid'] != $position) {
        $changes[] = "Position changed from '{$old_data['pid']}' to '$position'";
    }

    // Convert numeric IO field to "Active" or "Inactive" before logging
    $old_io_text = ($old_data['io'] == '1') ? 'Active' : 'Inactive';
    $new_io_text = ($ps == '1') ? 'Active' : 'Inactive';
    if ($old_data['io'] != $ps) {
        $changes[] = "Employee status changed from '$old_io_text' to '$new_io_text'";
    }

    // Prepare the details for logging
    $details = implode(", ", $changes);

    if ($query = mysqli_query($conn, "UPDATE employee SET lastname = '$lname', firstname = '$fname', midname = '$mname', bday = '$bday', contact_no = '$cn', address = '$address', date_employment = '$edate', pid = '$position', status = '$status', gender = '$gender', io = '$ps' WHERE eid = '$id'")) {
        logAction($conn, $userId, "Updated employee details", "employee", $id, $details);
        echo '<script>$("#suc_msg1").show("slidedown"); var delay = 1500;
        setTimeout(function(){ window.location = "index.php?page=employee_profile&id=' . $id . '"; }, delay);</script>';
    } else {
        echo '<script>$("#err_msg1").show("slidedown");</script>';
    }
}


// Update project details
// Update project details with detailed logging
if ($action == 'project') {
    $id = $_POST['id'];
    $pname = $_POST['pname'];
    $chnnel = $_POST['chnnel'];
    $cname = $_POST['cname'];
    $descrip = $_POST['desc'];
    $lics = $_POST['licen'];
    $location = $_POST['location'];
    $cost = $_POST['cost'];
    $deadline = $_POST['deadline'];
    $sdate = $_POST['sdate'];
    $tid = $_POST['tid'];
    $p_type = $_POST['p_type'];
    $stats = $_POST['stats'];

    // Fetch existing project details for comparison
    $old_data_query = mysqli_query($conn, "SELECT * FROM projects WHERE project_id = '$id'");
    $old_data = mysqli_fetch_assoc($old_data_query);

    $status_map = [
        '1' => 'Ongoing',
        '2' => 'Finished',
        '3' => 'Canceled'
    ];

    // Track changes
    $changes = [];
    if ($old_data['project'] != $pname) $changes[] = "Project name changed from '{$old_data['project']}' to '$pname'";
    if ($old_data['channel'] != $chnnel) $changes[] = "Channel changed from '{$old_data['channel']}' to '$chnnel'";
    if ($old_data['client'] != $cname) $changes[] = "Client changed from '{$old_data['client']}' to '$cname'";
    if ($old_data['description'] != $descrip) $changes[] = "Description changed";
    if ($old_data['license'] != $lics) $changes[] = "License changed from '{$old_data['license']}' to '$lics'";
    if ($old_data['location'] != $location) $changes[] = "Location changed from '{$old_data['location']}' to '$location'";
    if ($old_data['overall_cost'] != $cost) $changes[] = "Cost changed from '{$old_data['overall_cost']}' to '$cost'";
    if ($old_data['deadline'] != $deadline) $changes[] = "Deadline changed from '{$old_data['deadline']}' to '$deadline'";
    if ($old_data['start_date'] != $sdate) $changes[] = "Start date changed from '{$old_data['start_date']}' to '$sdate'";
    if ($old_data['tid'] != $tid) $changes[] = "Team ID changed from '{$old_data['tid']}' to '$tid'";
    if ($old_data['proposed_project'] != $p_type) $changes[] = "Project type changed from '{$old_data['proposed_project']}' to '$p_type'";
    if ($old_data['io'] != $stats) {
        $old_status = $status_map[$old_data['io']] ?? $old_data['io'];
        $new_status = $status_map[$stats] ?? $stats;
        $changes[] = "Status changed from '$old_status' to '$new_status'";
    }

    // Concatenate change details
    $details = implode(", ", $changes);

    // Update project details
    if ($query = mysqli_query($conn, "UPDATE projects SET project = '$pname', channel = '$chnnel', client = '$cname', description = '$descrip', license = '$lics', location = '$location', overall_cost = '$cost', deadline = '$deadline', start_date = '$sdate', tid = '$tid', io = '$stats', proposed_project = '$p_type' WHERE project_id = '$id'")) {
        
        // Log the action with detailed changes for project fields
        if (!empty($details)) {
            logAction($conn, $userId, "Updated project details", "project", $id, $details);
        }

        // Handle and log partition deadlines, if provided
// Handle and log partition deadlines, if provided
if (isset($_POST['deadlines']) && is_array($_POST['deadlines'])) {
    foreach ($_POST['deadlines'] as $pp_id => $new_deadline) {
        // Fetch the current deadline and division/project details
        $partition_query = mysqli_query($conn, "
            SELECT 
                pp.duration_deadline AS current_deadline, 
                pd.division AS division_name, 
                p.project AS project_name
            FROM project_partition pp
            JOIN project_division pd ON pp.pd_id = pd.pd_id
            JOIN projects p ON pp.project_id = p.project_id
            WHERE pp.pp_id = '$pp_id'
        ");
        $partition_data = mysqli_fetch_assoc($partition_query);

        $current_deadline = $partition_data['current_deadline'] ?? null;
        $division_name = $partition_data['division_name'] ?? 'Unknown Division';
        $project_name = $partition_data['project_name'] ?? 'Unknown Project';

        // Check if the new deadline is empty or matches the current one
        if (empty($new_deadline) || $new_deadline === $current_deadline) {
            continue; // Skip unchanged or blank deadlines
        }

        // Update only if the new deadline is different and valid
        if ($current_deadline !== $new_deadline) {
            mysqli_query($conn, "UPDATE project_partition SET duration_deadline = '$new_deadline' WHERE pp_id = '$pp_id'");

            // Log the change
            if ($current_deadline !== '0000-00-00') { // Avoid logging for default values
                $partition_change_detail = "Updated deadline for division '{$division_name}' in project '{$project_name}' from '{$current_deadline}' to '{$new_deadline}'";
                logAction($conn, $userId, "Updated division deadline", "project_partition", $pp_id, $partition_change_detail);
            } else {
                $partition_change_detail = "Set new deadline for division '{$division_name}' in project '{$project_name}' to '{$new_deadline}'";
                logAction($conn, $userId, "Set division deadline", "project_partition", $pp_id, $partition_change_detail);
            }
        }
    }
}

        echo '<script>$("#suc_msg2").show("slidedown"); var delay = 1500;
        setTimeout(function(){ window.location = "index.php?page=project_detail&id=' . $id . '&stats=' . $stats . ' "; }, delay);</script>';
    } else {
        echo '<div class="alert alert-danger">Failed to update project.</div>';
    }
}


if ($action == 'progress') {
    // Use null coalescing operator to avoid undefined key warnings
    $id = $_POST['id'] ?? null; // Progress ID
    $div = $_POST['div'] ?? null; // Division ID
    $prog = $_POST['prog'] ?? null; // Progress Percentage
    $remarks = $_POST['remarks'] ?? null; // Remarks

    // Check if required fields are provided
    if (empty($id) || empty($div) || empty($prog)) {
        echo "<script>alert('Missing required fields: ID, Division, or Progress.');</script>";
        return;
    }

    // Fetch existing progress details, division name, and project name for logging
    $old_progress_query = mysqli_query($conn, "
        SELECT 
            project_progress.progress, 
            project_progress.remarks, 
            pd.division, 
            p.project AS project_name
        FROM 
            project_progress 
        LEFT JOIN 
            project_partition pp 
        ON 
            project_progress.pp_id = pp.pp_id 
        LEFT JOIN 
            project_division pd 
        ON 
            pp.pd_id = pd.pd_id
        LEFT JOIN
            projects p
        ON
            pp.project_id = p.project_id
        WHERE 
            project_progress.prog_id = '$id'
    ");

    $old_progress = mysqli_fetch_assoc($old_progress_query);

    $old_progress_value = $old_progress['progress'] ?? null;
    $old_remarks = $old_progress['remarks'] ?? null;
    $old_division_name = $old_progress['division'] ?? 'Unknown Division';
    $old_project_name = $old_progress['project_name'] ?? 'Unknown Project';

    // Fetch division and project names for the new division (in case of a change)
    $new_division_query = mysqli_query($conn, "
        SELECT 
            pd.division, 
            p.project AS project_name
        FROM 
            project_partition pp 
        JOIN 
            project_division pd 
        ON 
            pp.pd_id = pd.pd_id
        JOIN
            projects p
        ON
            pp.project_id = p.project_id
        WHERE 
            pp.pp_id = '$div'
    ");
    $new_division_data = mysqli_fetch_assoc($new_division_query);
    $new_division_name = $new_division_data['division'] ?? 'Unknown Division';
    $new_project_name = $new_division_data['project_name'] ?? 'Unknown Project';

    // Prepare details for logging
    $details = [];
    if ($old_progress_value != $prog) {
        $details[] = "Progress changed from '{$old_progress_value}%' to '{$prog}%'";
    }
    if ($old_remarks != $remarks) {
        $details[] = "Remarks changed from '{$old_remarks}' to '{$remarks}'";
    }
    if ($old_division_name != $new_division_name) {
        $details[] = "Division changed from '{$old_division_name}' to '{$new_division_name}'";
    }
    if ($old_project_name != $new_project_name) {
        $details[] = "Project changed from '{$old_project_name}' to '{$new_project_name}'";
    }
    $log_details = "Updated progress for division '{$new_division_name}' in project '{$new_project_name}': " . implode(", ", $details);

    // Update the progress
    if ($query = mysqli_query($conn, "UPDATE project_progress SET pp_id = '$div', progress = '$prog', remarks = '$remarks' WHERE prog_id = '$id'")) {
        logAction($conn, $userId, "Updated project progress", "project_progress", $id, $log_details);
        echo "<script>location.replace(document.referrer);</script>";
    } else {
        echo "<script>alert('Updating progress failed!');</script>";
    }
}

// Adding new progress record
if ($action == 'add_progress') {
    $div = $_POST['div'] ?? null; // Division ID
    $prog = $_POST['prog'] ?? null; // Progress Percentage
    $remarks = $_POST['remarks'] ?? null; // Remarks

    // Check if required fields are provided
    if (empty($div) || empty($prog)) {
        echo "<script>alert('Missing required fields: Division or Progress.');</script>";
        return;
    }

    // Fetch division and project names
    $division_query = mysqli_query($conn, "
        SELECT pd.division, p.project AS project_name
        FROM project_partition pp
        JOIN project_division pd ON pp.pd_id = pd.pd_id
        JOIN projects p ON pp.project_id = p.project_id
        WHERE pp.pp_id = '$div'
    ");
    $division_row = mysqli_fetch_assoc($division_query);
    $division_name = $division_row['division'] ?? "Division ID '$div' (name not found)";
    $project_name = $division_row['project_name'] ?? "Project (not found)";

    // Insert new progress record
    $query = mysqli_query($conn, "INSERT INTO project_progress (pp_id, progress, date_added, remarks) VALUES ('$div', '$prog', NOW(), '$remarks')");
    $lastId = mysqli_insert_id($conn);

    if ($query) {
        $details = "Added progress for division '$division_name' in project '$project_name' with progress set to '{$prog}%' and remarks: '{$remarks}'";
        logAction($conn, $userId, "Added project progress", "project_progress", $lastId, $details);
        echo "<script>location.replace(document.referrer);</script>";
    } else {
        echo "<script>alert('Saving data failed!');</script>";
    }
}




// Update team details
if ($action == 'team') {
    $id = $_POST['id'];
    $fid = $_POST['fid'];
    $team_name = $_POST['team_name'];

    $q1 = mysqli_query($conn, "UPDATE project_team SET eid = $fid, team_name = '$team_name' WHERE tid = '$id'");
    if (isset($_POST['mid'])) {
        $mid = $_POST['mid'];
        foreach ($mid as $member_id) {
            mysqli_query($conn, "INSERT INTO team_member (tid, eid) VALUES ('$id', '$member_id')");
        }
    }
    if ($q1) {
        logAction($conn, $userId, "Updated project team", "team", $id);
        echo "true";
    }
}

// Update team status
// Update team status
if ($action == 'team_stats') {
    $io = $_GET['io'];
    $id = $_GET['id'];

    // Convert numeric IO value to text for logs
    $status_text = ($io == '1') ? 'Active' : 'Inactive';

    if ($update = mysqli_query($conn, "UPDATE project_team SET pio = '$io' WHERE tid = '$id'")) {
        logAction($conn, $userId, "Updated team status", "team", $id, "Team status updated to '$status_text'");
        echo '<script>location.replace(document.referrer);</script>';
    }
}


// Update attendance
if ($action == 'attendance') {
    $id = $_GET['id'];
    $d = $_GET['d'];
    $task = $_GET['task'];

    if ($task == 'out') {
        $query2 = mysqli_query($conn, "UPDATE attendance SET time_out = NOW() WHERE eid = '$id' AND date_today = '$d'");
    }
    if ($task == 'odel') {
        $query2 = mysqli_query($conn, "UPDATE attendance SET time_out = '' WHERE eid = '$id' AND date_today = '$d'");
    }

    if ($query2) {
        logAction($conn, $userId, "Updated attendance record", "attendance", $id);
        echo '<script>window.location.reload();</script>';
    } else {
        echo "<script>alert('Employee hasn't time in yet.')</script>";
        echo '<script>window.location.reload();</script>';
    }
}
?>
