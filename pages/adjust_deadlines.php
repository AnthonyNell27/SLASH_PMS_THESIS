<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include '../includes/db.php'; // Include your database connection

// Get project ID from the request
$projectId = $_GET['projectId'] ?? null;
file_put_contents('debug_log.txt', "Project ID: $projectId\n", FILE_APPEND);

// Verify if projectId is provided
if (empty($projectId)) {
    file_put_contents('debug_log.txt', "Error: projectId not provided in request\n", FILE_APPEND);
    echo json_encode(['success' => false, 'error' => 'projectId not provided']);
    exit;
}

// Fetch the current project from the database
$projectQuery = "SELECT * FROM projects WHERE project_id = $projectId";
$projectResult = mysqli_query($conn, $projectQuery);
$project = mysqli_fetch_assoc($projectResult);

if (!$project) {
    file_put_contents('debug_log.txt', "Error: Project not found\n", FILE_APPEND);
    echo json_encode(['success' => false, 'error' => 'Project not found']);
    exit;
}

// Get the current date
$currentDate = date("Y-m-d");
file_put_contents('debug_log.txt', "Current Date: $currentDate\n", FILE_APPEND);

// Fetch all the divisions and their progress for the given project
$divisionQuery = "SELECT pd.pd_id, pd.division, pp.duration_deadline, IFNULL(prog.progress, 0) as progress, pd.difficulty_rating 
                  FROM project_division pd
                  JOIN project_partition pp ON pd.pd_id = pp.pd_id
                  LEFT JOIN project_progress prog ON pp.pp_id = prog.pp_id
                  WHERE pp.project_id = $projectId";
file_put_contents('debug_log.txt', "Executing Division Query: $divisionQuery\n", FILE_APPEND);

$divisionResult = mysqli_query($conn, $divisionQuery);

if (!$divisionResult) {
    $errorMsg = mysqli_error($conn);
    file_put_contents('debug_log.txt', "Error: Failed to execute division query - $errorMsg\n", FILE_APPEND);
    echo json_encode(['success' => false, 'error' => 'Failed to fetch divisions']);
    exit;
}

// Initialize the list of divisions
$divisions = [];
$completedDivisions = [];
while ($row = mysqli_fetch_assoc($divisionResult)) {
    if ($row['progress'] == 100) {
        // Keep track of divisions that are 100% complete
        $daysUntilDeadline = calculateDaysRemaining($row['duration_deadline'], $currentDate);
        if ($daysUntilDeadline > 0) {
            $completedDivisions[] = [
                'pd_id' => $row['pd_id'],
                'division' => $row['division'],
                'remaining_days' => $daysUntilDeadline
            ];
        }
    } else {
        $divisions[] = [
            'pd_id' => $row['pd_id'],
            'division' => $row['division'],
            'duration_deadline' => $row['duration_deadline'],
            'progress' => $row['progress'],
            'difficulty_rating' => $row['difficulty_rating']
        ];
    }
    file_put_contents('debug_log.txt', "Fetched Division: " . json_encode($row) . "\n", FILE_APPEND);
}

// Check if there are divisions available
if (empty($divisions)) {
    file_put_contents('debug_log.txt', "Error: No active divisions found for this project\n", FILE_APPEND);
    echo json_encode(['success' => false, 'error' => 'No active divisions found for this project']);
    exit;
}

file_put_contents('debug_log.txt', "Number of Divisions: " . count($divisions) . "\n", FILE_APPEND);

// Step 1: Redistribute days from completed divisions
if (!empty($completedDivisions)) {
    foreach ($completedDivisions as $completed) {
        $remainingDays = $completed['remaining_days'];

        // Sort divisions by difficulty rating (highest first) and redistribute days
        usort($divisions, function($a, $b) {
            return $b['difficulty_rating'] - $a['difficulty_rating'];
        });

        foreach ($divisions as &$division) {
            // Add one day to the most difficult divisions first until the remaining days are used up
            if ($remainingDays > 0) {
                $adjustedDeadline = new DateTime($division['duration_deadline']);
                $adjustedDeadline->modify('+1 day');
                $division['duration_deadline'] = $adjustedDeadline->format('Y-m-d');
                $remainingDays--;
                file_put_contents('debug_log.txt', "Redistributed 1 day to: {$division['division']}, New Deadline: {$adjustedDeadline->format('Y-m-d')}\n", FILE_APPEND);
            } else {
                break; // No more days to redistribute
            }
        }
    }
}

// Step 2: Identify all divisions that are 3 days or less away from their deadline
$urgentDivisions = [];
foreach ($divisions as &$division) {
    $daysUntilDeadline = calculateDaysRemaining($division['duration_deadline'], $currentDate);
    file_put_contents('debug_log.txt', "Division: {$division['division']}, Days Until Deadline: $daysUntilDeadline\n", FILE_APPEND);

    if ($daysUntilDeadline <= 3) {
        $division['days_until_deadline'] = $daysUntilDeadline;
        $urgentDivisions[] = &$division;
        file_put_contents('debug_log.txt', "Urgent Division: {$division['division']}, Days Until Deadline: $daysUntilDeadline\n", FILE_APPEND);
    }
}

// If no urgent divisions, exit
if (empty($urgentDivisions)) {
    file_put_contents('debug_log.txt', "No divisions are 3 days or less from the deadline\n", FILE_APPEND);
    echo json_encode(['success' => false, 'error' => 'No division is 3 days or less away from the deadline']);
    exit;
}

// Step 3: Find divisions to borrow days from
// Exclude urgent divisions from potential donors
$donorDivisions = array_filter($divisions, function($division) use ($urgentDivisions) {
    // Exclude divisions in urgentDivisions
    foreach ($urgentDivisions as $urgentDivision) {
        if ($division['pd_id'] == $urgentDivision['pd_id']) {
            return false;
        }
    }
    return true;
});

// Sort donor divisions by lowest difficulty rating
usort($donorDivisions, function($a, $b) {
    return $a['difficulty_rating'] - $b['difficulty_rating'];
});

// Prepare suggested changes
$suggestedChanges = [];

// For each urgent division, find days to add
foreach ($urgentDivisions as &$urgentDivision) {
    $daysNeeded = 4 - $urgentDivision['days_until_deadline']; // we need to have at least 4 days until deadline
    $daysAdded = 0;

    foreach ($donorDivisions as &$donorDivision) {
        if ($daysNeeded <= 0) {
            break;
        }

        // Calculate how many days we can give from this donor division
        $donorDaysUntilDeadline = calculateDaysRemaining($donorDivision['duration_deadline'], $currentDate);

        // Ensure that we don't reduce donor division to be urgent
        if ($donorDaysUntilDeadline > 4) {
            $maxDaysToGive = $donorDaysUntilDeadline - 4;
            $daysToGive = min($maxDaysToGive, $daysNeeded);

            // Adjust deadlines
            $donorDeadline = new DateTime($donorDivision['duration_deadline']);
            $donorDeadline->modify("-$daysToGive day");
            $donorDivision['duration_deadline'] = $donorDeadline->format('Y-m-d');

            $urgentDeadline = new DateTime($urgentDivision['duration_deadline']);
            $urgentDeadline->modify("+$daysToGive day");
            $urgentDivision['duration_deadline'] = $urgentDeadline->format('Y-m-d');

            $daysNeeded -= $daysToGive;
            $daysAdded += $daysToGive;

            // Record the changes
            $suggestedChanges[] = [
                'pd_id' => $donorDivision['pd_id'],
                'division' => $donorDivision['division'],
                'suggested_deadline' => $donorDivision['duration_deadline']
            ];

            $suggestedChanges[] = [
                'pd_id' => $urgentDivision['pd_id'],
                'division' => $urgentDivision['division'],
                'suggested_deadline' => $urgentDivision['duration_deadline']
            ];

            file_put_contents('debug_log.txt', "Transferred $daysToGive day(s) from {$donorDivision['division']} to {$urgentDivision['division']}\n", FILE_APPEND);
        }
    }

    if ($daysNeeded > 0) {
        file_put_contents('debug_log.txt', "Unable to fully adjust deadline for division {$urgentDivision['division']}\n", FILE_APPEND);
        echo json_encode(['success' => false, 'error' => 'Not enough days available to adjust deadlines']);
        exit;
    }
}

// Return the suggested changes to the frontend for user confirmation
file_put_contents('debug_log.txt', "Suggested Changes for All Divisions: " . json_encode($suggestedChanges) . "\n", FILE_APPEND);
echo json_encode(['success' => true, 'suggestions' => $suggestedChanges]);

// Helper function to calculate the remaining days between two dates
function calculateDaysRemaining($date1, $date2) {
    $date1 = new DateTime($date1);
    $date2 = new DateTime($date2);
    $difference = $date1->diff($date2);
    return (int)$difference->format('%a');
}

// Function to update division deadlines in the database
function updateDivisionDeadline($projectId, $divisionId, $newDeadline) {
    global $conn;
    $updateQuery = "UPDATE project_partition SET duration_deadline = '$newDeadline' 
                    WHERE project_id = $projectId AND pd_id = $divisionId";
    file_put_contents('debug_log.txt', "Executing Query: $updateQuery\n", FILE_APPEND);
    return mysqli_query($conn, $updateQuery);
}
?>
