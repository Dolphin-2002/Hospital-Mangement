<?php
// Database Configuration for Hospital Management System
// Sri Lanka Government Base Hospital

// Database connection parameters
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', ''); // Default XAMPP password is empty
define('DB_NAME', 'hospital_management');
define('DB_CHARSET', 'utf8mb4');

// Application configuration
define('APP_NAME', 'Sri Lanka Government Base Hospital');
define('APP_VERSION', '1.0.0');
define('TIMEZONE', 'Asia/Colombo');

// Set timezone
date_default_timezone_set(TIMEZONE);

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

class DatabaseConnection {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $this->connection = new PDO($dsn, DB_USERNAME, DB_PASSWORD, $options);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new DatabaseConnection();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
}

// Function to get database connection
function getDBConnection() {
    return DatabaseConnection::getInstance()->getConnection();
}

// Function to execute queries safely
function executeQuery($sql, $params = []) {
    try {
        $db = getDBConnection();
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log("Database query error: " . $e->getMessage());
        return false;
    }
}

// Function to get statistics for dashboard
function getDashboardStats() {
    try {
        $db = getDBConnection();
        
        // Get total patients
        $totalPatientsStmt = $db->query("SELECT COUNT(*) as count FROM patients");
        $totalPatients = $totalPatientsStmt->fetch()['count'];
        
        // Get new registrations today
        $today = date('Y-m-d');
        $newRegistrationsStmt = $db->prepare("SELECT COUNT(*) as count FROM patients WHERE DATE(created_at) = ?");
        $newRegistrationsStmt->execute([$today]);
        $newRegistrations = $newRegistrationsStmt->fetch()['count'];
        
        // Get active records (patients with recent activity)
        $activeRecordsStmt = $db->prepare("SELECT COUNT(DISTINCT patient_id) as count FROM medical_records WHERE DATE(created_at) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)");
        $activeRecordsStmt->execute();
        $activeRecords = $activeRecordsStmt->fetch()['count'];
        
        return [
            'total_patients' => $totalPatients,
            'new_registrations' => $newRegistrations,
            'active_records' => $activeRecords
        ];
    } catch (Exception $e) {
        error_log("Error fetching dashboard stats: " . $e->getMessage());
        return [
            'total_patients' => 0,
            'new_registrations' => 0,
            'active_records' => 0
        ];
    }
}

// Function to log activities
function logActivity($activity, $user_id = null, $details = null) {
    try {
        $sql = "INSERT INTO activity_logs (activity, user_id, details, created_at) VALUES (?, ?, ?, NOW())";
        $params = [$activity, $user_id, $details];
        return executeQuery($sql, $params);
    } catch (Exception $e) {
        error_log("Error logging activity: " . $e->getMessage());
        return false;
    }
}

// Utility functions
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function generatePatientId() {
    // Generate unique patient ID with format: HOS-YYYY-NNNNNN
    $year = date('Y');
    $random = str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);
    return "HOS-{$year}-{$random}";
}

function formatSriLankanDate($date) {
    return date('Y-m-d H:i:s', strtotime($date));
}

// Session management
function startSecureSession() {
    if (session_status() == PHP_SESSION_NONE) {
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        ini_set('session.cookie_secure', 1);
        session_start();
    }
}

// Response helper functions
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function errorResponse($message, $status = 400) {
    jsonResponse(['error' => $message], $status);
}

function successResponse($data, $message = 'Success') {
    jsonResponse(['success' => true, 'message' => $message, 'data' => $data]);
}

?>
