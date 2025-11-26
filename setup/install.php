<?php
// Database Setup Script for Hospital Management System
// This script creates the necessary database and tables

require_once '../config/database.php';

try {
    // Connect to MySQL server (without specifying database)
    $dsn = "mysql:host=" . DB_HOST . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USERNAME, DB_PASSWORD, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
    echo "Connected to MySQL server successfully.<br>";
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database '" . DB_NAME . "' created or already exists.<br>";
    
    // Select the database
    $pdo->exec("USE " . DB_NAME);
    
    // Create tables
    
    // 1. Patients table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS patients (
            id INT AUTO_INCREMENT PRIMARY KEY,
            patient_id VARCHAR(20) UNIQUE NOT NULL,
            nic VARCHAR(20) UNIQUE,
            passport_no VARCHAR(20),
            title VARCHAR(10),
            first_name VARCHAR(100) NOT NULL,
            last_name VARCHAR(100) NOT NULL,
            date_of_birth DATE NOT NULL,
            gender ENUM('Male', 'Female', 'Other') NOT NULL,
            blood_group VARCHAR(5),
            contact_number VARCHAR(15),
            email VARCHAR(100),
            address TEXT,
            city VARCHAR(50),
            postal_code VARCHAR(10),
            emergency_contact_name VARCHAR(100),
            emergency_contact_number VARCHAR(15),
            emergency_contact_relationship VARCHAR(50),
            medical_history TEXT,
            allergies TEXT,
            current_medications TEXT,
            status ENUM('Active', 'Inactive') DEFAULT 'Active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_patient_id (patient_id),
            INDEX idx_nic (nic),
            INDEX idx_name (first_name, last_name),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "Patients table created successfully.<br>";
    
    // 2. Medical Records table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS medical_records (
            id INT AUTO_INCREMENT PRIMARY KEY,
            patient_id INT NOT NULL,
            doctor_name VARCHAR(100),
            department VARCHAR(100),
            visit_date DATE NOT NULL,
            visit_time TIME,
            chief_complaint TEXT,
            diagnosis TEXT,
            treatment_plan TEXT,
            prescribed_medications TEXT,
            lab_tests_ordered TEXT,
            follow_up_date DATE,
            notes TEXT,
            vital_signs JSON,
            status ENUM('Active', 'Completed', 'Cancelled') DEFAULT 'Active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
            INDEX idx_patient_id (patient_id),
            INDEX idx_visit_date (visit_date),
            INDEX idx_department (department)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "Medical Records table created successfully.<br>";
    
    // 3. Appointments table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS appointments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            patient_id INT NOT NULL,
            doctor_name VARCHAR(100),
            department VARCHAR(100),
            appointment_date DATE NOT NULL,
            appointment_time TIME NOT NULL,
            appointment_type VARCHAR(50),
            reason TEXT,
            status ENUM('Scheduled', 'Completed', 'Cancelled', 'No-Show') DEFAULT 'Scheduled',
            notes TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
            INDEX idx_patient_id (patient_id),
            INDEX idx_appointment_date (appointment_date),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "Appointments table created successfully.<br>";
    
    // 4. Departments table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS departments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            head_of_department VARCHAR(100),
            contact_number VARCHAR(15),
            location VARCHAR(100),
            status ENUM('Active', 'Inactive') DEFAULT 'Active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_name (name),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "Departments table created successfully.<br>";
    
    // 5. Doctors table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS doctors (
            id INT AUTO_INCREMENT PRIMARY KEY,
            doctor_id VARCHAR(20) UNIQUE NOT NULL,
            title VARCHAR(10),
            first_name VARCHAR(100) NOT NULL,
            last_name VARCHAR(100) NOT NULL,
            specialization VARCHAR(100),
            department_id INT,
            contact_number VARCHAR(15),
            email VARCHAR(100),
            qualification TEXT,
            experience_years INT,
            consultation_fee DECIMAL(10,2),
            status ENUM('Active', 'Inactive') DEFAULT 'Active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (department_id) REFERENCES departments(id),
            INDEX idx_doctor_id (doctor_id),
            INDEX idx_name (first_name, last_name),
            INDEX idx_department (department_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "Doctors table created successfully.<br>";
    
    // 6. Users table (for system users/staff)
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            first_name VARCHAR(100) NOT NULL,
            last_name VARCHAR(100) NOT NULL,
            role ENUM('Admin', 'Doctor', 'Nurse', 'Receptionist', 'Staff') NOT NULL,
            department_id INT,
            contact_number VARCHAR(15),
            status ENUM('Active', 'Inactive') DEFAULT 'Active',
            last_login TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (department_id) REFERENCES departments(id),
            INDEX idx_username (username),
            INDEX idx_email (email),
            INDEX idx_role (role)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "Users table created successfully.<br>";
    
    // 7. Activity Logs table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS activity_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            activity VARCHAR(255) NOT NULL,
            details TEXT,
            ip_address VARCHAR(45),
            user_agent TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
            INDEX idx_user_id (user_id),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "Activity Logs table created successfully.<br>";
    
    // Insert sample departments
    $departments = [
        ['General Medicine', 'General medical consultation and treatment', 'Dr. Nimal Silva', '0112345001', 'Ground Floor - Block A'],
        ['Cardiology', 'Heart and cardiovascular diseases', 'Dr. Kamala Perera', '0112345002', 'First Floor - Block B'],
        ['Pediatrics', 'Medical care for infants, children and adolescents', 'Dr. Sunil Fernando', '0112345003', 'Ground Floor - Block C'],
        ['Orthopedics', 'Musculoskeletal system disorders', 'Dr. Ajith Ratnayake', '0112345004', 'Second Floor - Block A'],
        ['Emergency', '24/7 Emergency medical services', 'Dr. Priya Jayawardene', '0112345005', 'Ground Floor - Emergency Wing'],
        ['Gynecology', 'Women\'s reproductive health', 'Dr. Dilani Wijesinghe', '0112345006', 'First Floor - Block C']
    ];
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO departments (name, description, head_of_department, contact_number, location) VALUES (?, ?, ?, ?, ?)");
    foreach ($departments as $dept) {
        $stmt->execute($dept);
    }
    echo "Sample departments inserted successfully.<br>";
    
    // Insert sample admin user
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->prepare("INSERT IGNORE INTO users (username, email, password_hash, first_name, last_name, role) VALUES (?, ?, ?, ?, ?, ?)")
        ->execute(['admin', 'admin@hospital.gov.lk', $adminPassword, 'System', 'Administrator', 'Admin']);
    echo "Admin user created successfully (username: admin, password: admin123).<br>";
    
    // Insert sample doctors
    $doctors = [
        ['DOC-001', 'Dr.', 'Nimal', 'Silva', 'General Medicine', 1, '0771234001', 'nimal.silva@hospital.gov.lk', 'MBBS, MD', 15, 2500.00],
        ['DOC-002', 'Dr.', 'Kamala', 'Perera', 'Cardiology', 2, '0771234002', 'kamala.perera@hospital.gov.lk', 'MBBS, MD (Cardiology)', 12, 4000.00],
        ['DOC-003', 'Dr.', 'Sunil', 'Fernando', 'Pediatrics', 3, '0771234003', 'sunil.fernando@hospital.gov.lk', 'MBBS, DCH, MD (Pediatrics)', 18, 3000.00]
    ];
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO doctors (doctor_id, title, first_name, last_name, specialization, department_id, contact_number, email, qualification, experience_years, consultation_fee) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($doctors as $doctor) {
        $stmt->execute($doctor);
    }
    echo "Sample doctors inserted successfully.<br>";
    
    echo "<br><strong>Database setup completed successfully!</strong><br>";
    echo "<hr>";
    echo "<h3>Setup Summary:</h3>";
    echo "<ul>";
    echo "<li>Database: " . DB_NAME . "</li>";
    echo "<li>Tables created: 7 tables</li>";
    echo "<li>Sample data: Departments and Doctors added</li>";
    echo "<li>Admin user: username = 'admin', password = 'admin123'</li>";
    echo "</ul>";
    echo "<br>";
    echo "<p><a href='../index.php' style='background: #228B22; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Dashboard</a></p>";
    
} catch (PDOException $e) {
    echo "Database setup failed: " . $e->getMessage() . "<br>";
} catch (Exception $e) {
    echo "Setup failed: " . $e->getMessage() . "<br>";
}
?>
