<?php
session_start();
include '../includes/db.php';

header('Content-Type: application/json');

// Log helper function
function logDebug($message) {
    file_put_contents('debug_log.txt', $message . PHP_EOL, FILE_APPEND);
}

// Fetch input parameters
$logs_per_page = isset($_GET['logs_per_page']) ? (int)$_GET['logs_per_page'] : 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$start = ($page - 1) * $logs_per_page;

logDebug("Parameters: logs_per_page=$logs_per_page, page=$page, search=$search");

// Base query with placeholders for prepared statement
$query = "
    SELECT audit_logs.timestamp, 
           COALESCE(users.username, 'Unknown') AS user, 
           audit_logs.action, 
           audit_logs.details
    FROM audit_logs 
    LEFT JOIN users ON audit_logs.user_id = users.uid
    WHERE (users.username LIKE ? OR audit_logs.action LIKE ? OR audit_logs.details LIKE ?)
    ORDER BY audit_logs.timestamp DESC
    LIMIT ?, ?
";

// Prepare and execute statement
$stmt = $conn->prepare($query);
$search_term = "%$search%";
$stmt->bind_param('sssii', $search_term, $search_term, $search_term, $start, $logs_per_page);

if (!$stmt->execute()) {
    logDebug("Query execution error: " . $stmt->error);
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch audit logs. Please try again later.']);
    exit;
}

$result = $stmt->get_result();
$logs = $result->fetch_all(MYSQLI_ASSOC);
$rows_fetched = $result->num_rows;

// Count total logs
$count_query = "
    SELECT COUNT(*) AS total 
    FROM audit_logs 
    LEFT JOIN users ON audit_logs.user_id = users.uid
    WHERE (users.username LIKE ? OR audit_logs.action LIKE ? OR audit_logs.details LIKE ?)
";
$count_stmt = $conn->prepare($count_query);
$count_stmt->bind_param('sss', $search_term, $search_term, $search_term);

if (!$count_stmt->execute()) {
    logDebug("Count query error: " . $count_stmt->error);
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch audit logs count. Please try again later.']);
    exit;
}

$total_logs = $count_stmt->get_result()->fetch_assoc()['total'];

// Response
echo json_encode([
    'logs' => $logs,
    'rows_fetched' => $rows_fetched,
    'total_logs' => $total_logs,
    'logs_per_page' => $logs_per_page,
    'current_page' => $page,
]);

$conn->close();
logDebug("fetch_audit_logs.php completed.");
?>
