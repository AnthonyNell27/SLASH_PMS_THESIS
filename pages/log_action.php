<?php
include '../includes/db.php';

// Centralized function to log actions.
function logAction($conn, $userId, $action, $entityType = null, $entityId = null, $details = null) {
    try {
        $stmt = $conn->prepare("
            INSERT INTO audit_logs (user_id, action, entity_type, entity_id, details)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("issis", $userId, $action, $entityType, $entityId, $details);
        $stmt->execute();
        $stmt->close();
    } catch (Exception $e) {
        error_log("Error logging action: " . $e->getMessage());
    }
}
?>
