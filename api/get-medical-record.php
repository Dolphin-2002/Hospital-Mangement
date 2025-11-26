<?php
header('Content-Type: application/json');
require_once '../config/database.php';

// Start session
startSecureSession();

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Record ID is required']);
    exit;
}

$record_id = intval($_GET['id']);

try {
    // Get medical record details
    $sql = "SELECT * FROM medical_records WHERE id = ?";
    $result = executeQuery($sql, [$record_id]);
    
    if ($result && $record = $result->fetch()) {
        echo json_encode([
            'success' => true,
            'record' => $record
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Medical record not found'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
