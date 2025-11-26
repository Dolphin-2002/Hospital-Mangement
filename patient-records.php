<?php
require_once 'config/database.php';

// Start session
startSecureSession();

// Handle search and pagination
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// Build search query
$searchCondition = '';
$searchParams = [];

if (!empty($search)) {
    $searchCondition = "WHERE (p.patient_id LIKE ? OR p.first_name LIKE ? OR p.last_name LIKE ? OR p.nic LIKE ? OR p.contact_number LIKE ?)";
    $searchTerm = "%{$search}%";
    $searchParams = [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm];
}

// Get total count for pagination
$countSql = "SELECT COUNT(*) as total FROM patients p {$searchCondition}";
$countResult = executeQuery($countSql, $searchParams);
$totalRecords = $countResult ? $countResult->fetch()['total'] : 0;
$totalPages = ceil($totalRecords / $limit);

// Get patients with pagination
$sql = "SELECT 
    p.id,
    p.patient_id,
    p.nic,
    p.title,
    p.first_name,
    p.last_name,
    p.date_of_birth,
    p.gender,
    p.contact_number,
    p.email,
    p.blood_group,
    p.status,
    p.created_at,
    (SELECT COUNT(*) FROM medical_records mr WHERE mr.patient_id = p.id) as record_count
FROM patients p 
{$searchCondition}
ORDER BY p.created_at DESC 
LIMIT {$limit} OFFSET {$offset}";

$result = executeQuery($sql, $searchParams);
$patients = $result ? $result->fetchAll() : [];

// Calculate age function
function calculateAge($birthDate) {
    $today = new DateTime();
    $birth = new DateTime($birthDate);
    return $birth->diff($today)->y;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Records - Sri Lanka Government Base Hospital</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/forms.css">
</head>
<body class="records-page">
    <div class="page-container">
        <!-- Header -->
        <header class="header">
            <div class="header-left">
                <div class="logo-section">
                    <div class="government-logo">
                        <!-- Replace this image src with actual Sri Lanka Government logo -->
                        <img 
                            src="assets/images/sri-lanka-govt-logo.png" 
                            alt="Sri Lanka Government Logo" 
                            class="logo-image"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >
                        <!-- Fallback placeholder when image is not available -->
                        <div class="logo-placeholder" style="display: none;">
                            <i class="fas fa-image"></i>
                            <span>Logo</span>
                        </div>
                    </div>
                    <div class="hospital-info">
                        <h1>Sri Lanka Government Base Hospital</h1>
                        <p>Patient Records Management</p>
                    </div>
                </div>
            </div>
            <div class="header-right">
                <a href="patient-registration.php" class="btn btn-primary" style="margin-right: 1rem;">
                    <i class="fas fa-user-plus"></i> New Patient
                </a>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Dashboard
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Search Section -->
            <div class="search-section">
                <form method="GET" class="search-form">
                    <div class="search-input-group">
                        <i class="fas fa-search"></i>
                        <input 
                            type="text" 
                            name="search" 
                            value="<?php echo htmlspecialchars($search); ?>"
                            placeholder="Search by Patient ID, Name, NIC, or Phone Number..."
                            class="search-input"
                        >
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Search
                    </button>
                </form>
            </div>

            <!-- Records Summary -->
            <div class="summary-cards">
                <div class="summary-card">
                    <div class="summary-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="summary-content">
                        <h3><?php echo number_format($totalRecords); ?></h3>
                        <p>Total Patients</p>
                    </div>
                </div>
                
                <div class="summary-card">
                    <div class="summary-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="summary-content">
                        <h3>
                            <?php 
                            $todayCount = executeQuery("SELECT COUNT(*) as count FROM patients WHERE DATE(created_at) = CURDATE()");
                            echo $todayCount ? $todayCount->fetch()['count'] : 0;
                            ?>
                        </h3>
                        <p>New Today</p>
                    </div>
                </div>
                
                <div class="summary-card">
                    <div class="summary-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="summary-content">
                        <h3><?php echo count($patients); ?></h3>
                        <p>Showing Results</p>
                    </div>
                </div>
            </div>

            <!-- Patient Records Table -->
            <div class="table-container">
                <?php if (empty($patients)): ?>
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h3>No patients found</h3>
                    <p>
                        <?php if (!empty($search)): ?>
                            No patients match your search criteria. Try adjusting your search terms.
                        <?php else: ?>
                            No patients registered yet. <a href="patient-registration.php">Register the first patient</a>
                        <?php endif; ?>
                    </p>
                </div>
                <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Patient ID</th>
                            <th>Name</th>
                            <th>Age/Gender</th>
                            <th>Contact</th>
                            <th>Blood Group</th>
                            <th>Records</th>
                            <th>Status</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($patients as $patient): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($patient['patient_id']); ?></strong>
                                <?php if (!empty($patient['nic'])): ?>
                                    <br><small style="color: #666;">NIC: <?php echo htmlspecialchars($patient['nic']); ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="patient-name">
                                    <strong>
                                        <?php echo htmlspecialchars($patient['title'] . ' ' . $patient['first_name'] . ' ' . $patient['last_name']); ?>
                                    </strong>
                                </div>
                            </td>
                            <td>
                                <span class="age-gender">
                                    <?php echo calculateAge($patient['date_of_birth']); ?> years
                                    <br>
                                    <small><?php echo htmlspecialchars($patient['gender']); ?></small>
                                </span>
                            </td>
                            <td>
                                <div class="contact-info">
                                    <i class="fas fa-phone"></i> <?php echo htmlspecialchars($patient['contact_number']); ?>
                                    <?php if (!empty($patient['email'])): ?>
                                        <br><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($patient['email']); ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <?php if (!empty($patient['blood_group'])): ?>
                                    <span class="blood-group"><?php echo htmlspecialchars($patient['blood_group']); ?></span>
                                <?php else: ?>
                                    <span style="color: #999;">Not specified</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="record-count">
                                    <i class="fas fa-file-medical"></i>
                                    <?php echo number_format($patient['record_count']); ?> records
                                </span>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo strtolower($patient['status']); ?>">
                                    <?php echo htmlspecialchars($patient['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php echo date('M j, Y', strtotime($patient['created_at'])); ?>
                                <br>
                                <small style="color: #666;"><?php echo date('H:i', strtotime($patient['created_at'])); ?></small>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button 
                                        class="btn btn-small btn-view" 
                                        onclick="viewPatient(<?php echo $patient['id']; ?>)"
                                        title="View Details"
                                    >
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button 
                                        class="btn btn-small btn-edit" 
                                        onclick="editPatient(<?php echo $patient['id']; ?>)"
                                        title="Edit Patient"
                                    >
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button 
                                        class="btn btn-small btn-primary" 
                                        onclick="addMedicalRecord(<?php echo $patient['id']; ?>)"
                                        title="Add Medical Record"
                                    >
                                        <i class="fas fa-plus"></i>
                                    </button>
                                    <button 
                                        class="btn btn-small btn-view" 
                                        onclick="viewMedicalRecords(<?php echo $patient['id']; ?>)"
                                        title="View Medical Records"
                                    >
                                        <i class="fas fa-file-medical-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <div class="pagination-container">
                    <div class="pagination-info">
                        Showing <?php echo ($offset + 1); ?> to <?php echo min($offset + $limit, $totalRecords); ?> 
                        of <?php echo number_format($totalRecords); ?> patients
                    </div>
                    
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="?page=1<?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="btn btn-small">
                                <i class="fas fa-angle-double-left"></i>
                            </a>
                            <a href="?page=<?php echo ($page - 1); ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="btn btn-small">
                                <i class="fas fa-angle-left"></i>
                            </a>
                        <?php endif; ?>
                        
                        <?php
                        $startPage = max(1, $page - 2);
                        $endPage = min($totalPages, $page + 2);
                        
                        for ($i = $startPage; $i <= $endPage; $i++):
                        ?>
                            <a 
                                href="?page=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
                                class="btn btn-small <?php echo ($i == $page) ? 'btn-primary' : ''; ?>"
                            >
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                            <a href="?page=<?php echo ($page + 1); ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="btn btn-small">
                                <i class="fas fa-angle-right"></i>
                            </a>
                            <a href="?page=<?php echo $totalPages; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="btn btn-small">
                                <i class="fas fa-angle-double-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Patient Details Modal -->
    <div id="patientModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Patient Details</h2>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- Patient details will be loaded here -->
            </div>
        </div>
    </div>

    <script>
        // View patient details
        function viewPatient(patientId) {
            showModal();
            document.getElementById('modalTitle').textContent = 'Loading...';
            document.getElementById('modalBody').innerHTML = '<div class="loading-spinner"><i class="fas fa-spinner fa-spin"></i> Loading patient details...</div>';
            
            // Simulate loading patient details (in real app, this would be an AJAX call)
            setTimeout(() => {
                // This would be replaced with actual AJAX call to get patient details
                loadPatientDetails(patientId);
            }, 500);
        }
        
        // Edit patient
        function editPatient(patientId) {
            // Redirect to edit page (would need to create patient-edit.php)
            window.location.href = `patient-edit.php?id=${patientId}`;
        }
        
        // Add medical record
        function addMedicalRecord(patientId) {
            // Redirect to add medical record page
            window.location.href = `medical-record-add.php?patient_id=${patientId}`;
        }
        
        // View medical records
        function viewMedicalRecords(patientId) {
            // Redirect to view medical records page
            window.location.href = `medical-record-view.php?patient_id=${patientId}`;
        }
        
        // Load patient details (simulated)
        function loadPatientDetails(patientId) {
            document.getElementById('modalTitle').textContent = 'Patient Details';
            document.getElementById('modalBody').innerHTML = `
                <div class="patient-details">
                    <p><strong>Patient ID:</strong> HOS-2025-${String(patientId).padStart(6, '0')}</p>
                    <p><strong>Full Name:</strong> [Patient Name]</p>
                    <p><strong>Date of Birth:</strong> [DOB]</p>
                    <p><strong>Contact:</strong> [Phone Number]</p>
                    <p><strong>Address:</strong> [Full Address]</p>
                    <div class="modal-actions">
                        <button class="btn btn-primary" onclick="editPatient(${patientId})">
                            <i class="fas fa-edit"></i> Edit Patient
                        </button>
                        <button class="btn btn-secondary" onclick="addMedicalRecord(${patientId})">
                            <i class="fas fa-plus"></i> Add Medical Record
                        </button>
                    </div>
                </div>
            `;
        }
        
        // Modal functions
        function showModal() {
            document.getElementById('patientModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
        
        function closeModal() {
            document.getElementById('patientModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('patientModal');
            if (event.target === modal) {
                closeModal();
            }
        }
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Escape key to close modal
            if (e.key === 'Escape') {
                closeModal();
            }
            
            // Ctrl + F to focus search
            if (e.ctrlKey && e.key === 'f') {
                e.preventDefault();
                document.querySelector('.search-input').focus();
            }
        });
        
        // Auto-submit search after typing (debounced)
        let searchTimeout;
        document.querySelector('.search-input').addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                if (e.target.value.length > 2 || e.target.value.length === 0) {
                    this.form.submit();
                }
            }, 500);
        });
    </script>

    <style>
        /* Additional styles for this page */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .summary-card {
            background: var(--white);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-light);
            display: flex;
            align-items: center;
            gap: 1rem;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .summary-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-green), var(--tropical-teal));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--white);
        }
        
        .summary-content h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-green);
            margin-bottom: 0.25rem;
        }
        
        .summary-content p {
            color: var(--medium-gray);
            font-size: 0.875rem;
            margin: 0;
        }
        
        .no-results {
            text-align: center;
            padding: 3rem;
            color: var(--medium-gray);
        }
        
        .no-results i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        .no-results h3 {
            margin-bottom: 0.5rem;
        }
        
        .contact-info {
            font-size: 0.875rem;
        }
        
        .contact-info i {
            width: 12px;
            color: var(--medium-gray);
        }
        
        .blood-group {
            background: var(--accent-orange);
            color: var(--white);
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .record-count {
            font-size: 0.875rem;
            color: var(--medium-gray);
        }
        
        .record-count i {
            color: var(--primary-green);
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }
        
        .modal-content {
            background-color: var(--white);
            margin: 5% auto;
            padding: 0;
            border-radius: var(--border-radius);
            width: 90%;
            max-width: 600px;
            box-shadow: var(--shadow-heavy);
            animation: slideIn 0.3s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .modal-header {
            background: linear-gradient(135deg, var(--primary-green), var(--tropical-teal));
            color: var(--white);
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h2 {
            margin: 0;
            font-size: 1.25rem;
        }
        
        .close {
            font-size: 1.5rem;
            cursor: pointer;
            opacity: 0.8;
        }
        
        .close:hover {
            opacity: 1;
        }
        
        .modal-body {
            padding: 2rem;
        }
        
        .patient-details p {
            margin-bottom: 0.75rem;
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--light-gray);
        }
        
        .modal-actions {
            margin-top: 2rem;
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        
        .loading-spinner {
            text-align: center;
            padding: 2rem;
            color: var(--medium-gray);
        }
        
        @media (max-width: 768px) {
            .summary-cards {
                grid-template-columns: 1fr;
            }
            
            .header-right {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .modal-content {
                width: 95%;
                margin: 10% auto;
            }
            
            .modal-actions {
                flex-direction: column;
            }
        }
    </style>
</body>
</html>
