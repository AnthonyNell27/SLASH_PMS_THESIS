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
$userId = $_SESSION['UID'] ?? 0;
// Retrieve the user ID from the session
$userId = $_SESSION['user_id'] ?? 0; // Default to 0 if not set
$action = $_GET['action'] ?? '';
if ($action == 'user') {
    $eid = $_POST['eid'];
    $user = $_POST['user'];
    $pass = $_POST['pass'];
    $u_type = $_POST['u_type'];

    if ($query = mysqli_query($conn, "INSERT INTO users (eid, username, password, user_type, io) VALUES ('$eid', '$user', '$pass', '$u_type', '1')")) {
        logAction($conn, $userId, "Added new user", "user", mysqli_insert_id($conn));
        echo '<script>$("#msg").show("SlideDown");</script>';
    } else {
        echo "<script>alert('Saving data failed!.')</script>";
    }
}

// Add new position
if ($action == 'position') {
    $pos = $_POST['position'];
    $dr = $_POST['dr'];

    if ($query = mysqli_query($conn, "INSERT INTO position (position, dept) VALUES ('$pos', '$dr')")) {
        $lastId = mysqli_insert_id($conn);
        logAction($conn, $userId, "Added new position", "position", $lastId, "Added position '$pos' in department '$dr'");
        include '../includes/msg_box.php';
    } else {
        echo "<script>alert('Saving data failed!');</script>";
    }
}

if ($action == 'attendance') {
    foreach ($_GET as $var => $value) {
        $$var = $value;
    }

    if ($task == 'in') {
        $query = mysqli_query($conn, "INSERT INTO attendance (eid, time_in, date_today) VALUES ('$id', NOW(), '$d')");
        if ($query) {
            logAction($conn, $userId, "Checked in", "attendance", mysqli_insert_id($conn));
            echo '<script>window.location.reload();</script>';
        }
    } elseif ($task == 'del') {
        $query = mysqli_query($conn, "DELETE FROM attendance WHERE eid = '$id' AND date_today = '$d'");
        if ($query) {
            logAction($conn, $userId, "Deleted attendance record", "attendance", $id);
            echo '<script>window.location.reload();</script>';
        }
    } elseif ($task == 'out') {
        $query = mysqli_query($conn, "UPDATE attendance SET time_out = NOW() WHERE eid = '$id' AND date_today = '$d'");
        if ($query) {
            logAction($conn, $userId, "Checked out", "attendance", $id);
            echo '<script>window.location.reload();</script>';
        }
    }
}

// Add new division
if ($action == 'division') {
    try {
        $division = $_POST['division'];
        $p_type = $_POST['p_type'];

        if (empty($division) || empty($p_type)) {
            throw new Exception("All fields are required.");
        }

        $stmt = $conn->prepare("INSERT INTO project_division (division, project_type) VALUES (?, ?)");
        $stmt->bind_param('ss', $division, $p_type);
        $stmt->execute();
        $lastId = $stmt->insert_id;
        logAction($conn, $userId, "Added new division", "project_division", $lastId, "Added division '$division' with project type '$p_type'");

        include '../includes/msg_box.php';
        echo '<script>$("#msg").html("Division successfully added.");</script>';
    } catch (Exception $e) {
        echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
    }
}

if ($action == 'employee') {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $mname = $_POST['mname'];
    $edate = $_POST['edate'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];
    $bday = $_POST['bday'];
    $cn = $_POST['cn'];
    $position = $_POST['position'];
    $status = $_POST['status'];
    $file = "no_image.jpg";
    $ecode = '1001';

    $query = mysqli_query($conn, "INSERT INTO employee (lastname, firstname, midname, date_employment, bday, contact_no, address, pid, status, gender, ecode, e_pic, io, date_added) VALUES ('$lname', '$fname', '$mname', '$edate', '$bday', '$cn', '$address', '$position', '$status', '$gender', '$ecode', '$file', '1', NOW())");
    $lastId = mysqli_insert_id($conn);

    if ($query) {
        logAction($conn, $userId, "Added new employee", "employee", $lastId, "Added employee $fname $lname");
        echo '<script>$("#suc_msg").show("slidedown"); var delay = 1500;
        setTimeout(function(){ window.location = "index.php?page=employee_profile&id=' . $lastId . '&dattyp=new"; }, delay);</script>';
    } else {
        echo '<script>$("#err_msg").show("slidedown");</script>';
    }
}

// Add new project
if ($action == 'project') {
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
    $file = "no_image.jpg";

    $query = mysqli_query($conn, "INSERT INTO projects (project, channel, client, description, license, location, overall_cost, start_date, deadline, site_pic, tid, date_added, io, proposed_project) VALUES ('$pname', '$chnnel', '$cname','$descrip', '$lics', '$location', '$cost', '$sdate', '$deadline', '$file', '$tid', now(), '1', '$p_type')");
    $lastId = mysqli_insert_id($conn);

    if ($query && isset($_POST['divs'])) {
        foreach ($_POST['divs'] as $i => $div_id) {
            $from_date = $_POST['from_date'][$div_id] ?? NULL;
            $deadline = $_POST['duration_deadline'][$div_id] ?? NULL;
            mysqli_query($conn, "INSERT INTO project_partition (project_id, pd_id, from_date, duration_deadline) VALUES ('$lastId', '$div_id', '$from_date', '$deadline')");
        }
        logAction($conn, $userId, "Added new project", "project", $lastId, "Added project '$pname'");
        echo '<script>$("#suc_msg2").show("slidedown"); var delay = 1500;
        setTimeout(function(){ window.location = "index.php?page=project_detail&id=' . $lastId . '&dattyp=new"; }, delay);</script>';
    } else {
        echo '<div class="alert alert-danger">Failed to add project.</div>';
    }
}


// Add new team
if ($action == 'team') {
    $fid = $_POST['fid'];
    $team_name = $_POST['team_name'];

    // Fetch the team leader's name
    $leader_query = mysqli_query($conn, "SELECT CONCAT(firstname, ' ', lastname) AS name FROM employee WHERE eid = '$fid'");
    $leader = mysqli_fetch_assoc($leader_query);
    $leader_name = $leader['name'];

    // Insert the team leader into the project_team table
    $q1 = mysqli_query($conn, "INSERT INTO project_team (eid, date_added, pio, team_name) VALUES ('$fid', NOW(), '1', '$team_name')");
    $lastId = mysqli_insert_id($conn);

    // Initialize an array to store team member names
    $team_member_names = [];

    // If team members are provided, insert them into team_member and fetch their names
    if (isset($_POST['mid']) && $q1) {
        foreach ($_POST['mid'] as $mid) {
            mysqli_query($conn, "INSERT INTO team_member (tid, eid) VALUES ('$lastId', '$mid')");

            // Fetch each member's name
            $member_query = mysqli_query($conn, "SELECT CONCAT(firstname, ' ', lastname) AS name FROM employee WHERE eid = '$mid'");
            $member = mysqli_fetch_assoc($member_query);
            $team_member_names[] = $member['name'];
        }

        // Join team member names with commas for log entry
        $team_members = implode(', ', $team_member_names);

        // Log the action with team leader and team members' names
        $details = "Created new team with leader '$leader_name' and members: $team_members";
        logAction($conn, $userId, "Added new team", "team", $lastId, $details);

        echo "true";
    }
}


// add_forms.php
if ($action == 'progress') {
    $div = $_POST['div'];
    $prog = $_POST['prog'];
    $remarks = $_POST['remarks'];

    // Fetch the division and project names using project_partition and project_division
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
    if ($div && $prog && $remarks) {
        $query = mysqli_query($conn, "INSERT INTO project_progress (pp_id, progress, date_added, remarks) VALUES ('$div', '$prog', NOW(), '$remarks')");
        $lastId = mysqli_insert_id($conn);

        if ($query) {
            $details = "Added progress for division '$division_name' in project '$project_name' with progress set to '{$prog}%' and remarks: '{$remarks}'";
            logAction($conn, $userId, "Added project progress", "project_progress", $lastId, $details);
            echo "<script>location.replace(document.referrer);</script>";
        } else {
            echo "<script>alert('Saving data failed!');</script>";
        }
    } else {
        echo "<script>alert('Required data missing!');</script>";
    }
}









?>
