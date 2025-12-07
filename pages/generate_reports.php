<?php
include '../includes/db.php';

// Get parameters from query string
$reportType = isset($_GET['reportType']) ? $_GET['reportType'] : '';
$fromDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
$toDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';
$toDateWithTime = date('Y-m-d 23:59:59', strtotime($toDate));

// Initialize the total cost variable
$totalCost = 0.00; // Ensure it is a float

if ($reportType == 'donna' || $reportType == 'jovey') {
    $eid = ($reportType == 'donna') ? 4 : 5;

    // Query to get projects managed by Donna or Jovey within the selected date range
    $stmt = mysqli_prepare($conn, "SELECT p.project_id, p.project, p.client, p.description, 
                                   p.overall_cost, p.io as stats
                                   FROM projects p
                                   LEFT JOIN project_team pt ON p.tid = pt.tid
                                   WHERE pt.eid = ? 
                                   AND p.start_date BETWEEN ? AND ?");
    mysqli_stmt_bind_param($stmt, 'iss', $eid, $fromDate, $toDateWithTime);
    
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($query)) {
        // Parse and accumulate the total cost
        $cleanCost = str_replace(',', '', $row['overall_cost']);
        $totalCost += floatval($cleanCost);

        // Calculate cumulative progress per project based on all divisions
        $progressQuery = mysqli_query($conn, "
            SELECT pp.project_id, SUM(prog.progress) as total_progress
            FROM project_progress prog
            LEFT JOIN project_partition pp ON prog.pp_id = pp.pp_id
            WHERE pp.project_id = '{$row['project_id']}'
            GROUP BY pp.project_id
        ");
        $progressRow = mysqli_fetch_assoc($progressQuery);

        // Calculate total progress by dividing by 8 divisions (capped at 100%)
        $totalProgress = isset($progressRow['total_progress']) 
            ? min(round($progressRow['total_progress'] / 8, 2), 100) 
            : 0;

        // Display the project information
        echo "<tr>";
        echo "<td class='text-center'>" . htmlspecialchars($row['project_id']) . "</td>";
        echo "<td class='text-center'>" . htmlspecialchars($row['project']) . "</td>";
        echo "<td class='text-center'>" . htmlspecialchars($row['client']) . "</td>";
        echo "<td class='text-center'>" . htmlspecialchars($row['description']) . "</td>";
        echo "<td class='text-center'>" . htmlspecialchars(number_format(floatval($cleanCost), 2)) . "</td>";
        echo "<td class='text-center'>" . htmlspecialchars(getProjectStatus($row['stats'])) . "</td>";
        echo "<td class='text-center'>" . htmlspecialchars($totalProgress . '%') . "</td>";
        echo "</tr>";
    }

    // Display the total cost at the bottom of the table
    echo "<tr style='font-weight: bold;'>";
    echo "<td colspan='3' class='text-right'>Total Cost:</td>";
    echo "<td colspan='3' class='text-center'>" . number_format($totalCost, 2) . "</td>";
    echo "</tr>";
} elseif ($reportType == '4') {
    // Query for new projects with progress updates
    $stmt = mysqli_prepare($conn, "SELECT p.project_id, p.client, p.license, p.description, p.stat, 
                                   prog.remarks, prog.date_added, prog.progress
                                   FROM projects p
                                   LEFT JOIN project_partition pp ON p.project_id = pp.project_id
                                   LEFT JOIN project_progress prog ON pp.pp_id = prog.pp_id
                                   WHERE p.start_date IS NOT NULL 
                                   AND (p.start_date BETWEEN ? AND ? 
                                        OR prog.date_added BETWEEN ? AND ?)
                                   AND prog.date_added IS NOT NULL
                                   ORDER BY prog.date_added ASC");
    mysqli_stmt_bind_param($stmt, 'ssss', $fromDate, $toDateWithTime, $fromDate, $toDateWithTime);
    
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($query)) {
        echo "<tr>";
        echo "<td class='text-center'>" . htmlspecialchars($row['client']) . "</td>";
        echo "<td class='text-center'>" . htmlspecialchars($row['description']) . "</td>";
        echo "<td class='text-center'>" . htmlspecialchars($row['license']) . "</td>";
        echo "<td class='text-center'>" . htmlspecialchars($row['progress'] . '%') . "</td>";
        echo "<td class='text-center'>" . htmlspecialchars($row['remarks']) . "</td>";
        echo "<td class='text-center'>" . htmlspecialchars(date("M. d, Y", strtotime($row['date_added']))) . "</td>";
        echo "</tr>";
    }
} else {
    // Query for CRM, RTM, and other project types
    $stmt = mysqli_prepare($conn, "SELECT p.*, p.io as stats 
                                   FROM projects p 
                                   LEFT JOIN project_team pt ON p.tid = pt.tid 
                                   WHERE p.proposed_project = ? 
                                   AND p.start_date BETWEEN ? AND ?");
    mysqli_stmt_bind_param($stmt, 'sss', $reportType, $fromDate, $toDateWithTime);
    
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($query)) {
        $emp_query = mysqli_query($conn, "SELECT CONCAT(lastname, ', ', firstname, ' ', midname) as name 
                                          FROM project_team 
                                          LEFT JOIN employee ON project_team.eid = employee.eid 
                                          WHERE project_team.tid = '{$row['tid']}'");
        $emp_row = mysqli_fetch_assoc($emp_query);
        $row['project_manager'] = isset($emp_row['name']) ? $emp_row['name'] : 'Unknown';

        $team_members = [];
        $query1 = mysqli_query($conn, "SELECT CONCAT(lastname, ', ', firstname, ' ', midname) as name 
                                       FROM team_member 
                                       LEFT JOIN employee ON team_member.eid = employee.eid 
                                       WHERE team_member.tid = '{$row['tid']}'");
        while ($row1 = mysqli_fetch_assoc($query1)) {
            $team_members[] = isset($row1['name']) ? $row1['name'] : 'Unknown';
        }
        $row['team_members'] = implode(', ', $team_members);

        echo "<tr>";
        echo "<td class='text-center'>" . htmlspecialchars(getReportTypeName($row['proposed_project'])) . "</td>";
        echo "<td class='text-center'>" . htmlspecialchars($row['project']) . "</td>";
        echo "<td class='text-center'>" . htmlspecialchars($row['client']) . "</td>";
        echo "<td class='text-center'>" . htmlspecialchars(getProjectStatus($row['stats'])) . "</td>";
        echo "<td class='text-center'>" . htmlspecialchars($row['project_manager']) . "</td>";
        echo "<td class='text-center'>" . htmlspecialchars($row['team_members']) . "</td>";
        echo "</tr>";
    }
}

function getReportTypeName($typeID) {
    switch ($typeID) {
        case '1': return 'Voice';
        case '2': return 'Non-Voice';
        case '3': return 'Voice / Non-Voice';
        default: return 'Unknown';
    }
}

function getProjectStatus($statusID) {
    switch ($statusID) {
        case '1': return 'On going';
        case '2': return 'Finished';
        case '3': return 'Canceled';
        default: return 'Unknown status';
    }
}

mysqli_close($conn);
?>
