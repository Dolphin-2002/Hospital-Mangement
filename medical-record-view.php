<?php
require_once 'config/database.php';

// Start session
startSecureSession();

// Get patient ID from URL
$patient_id = isset($_GET['patient_id']) ? intval($_GET['patient_id']) : 0;

if (!$patient_id) {
    header('Location: patient-records.php');
    exit;
}

// Get patient information
$patientSql = "SELECT * FROM patients WHERE id = ?";
$patientResult = executeQuery($patientSql, [$patient_id]);
$patient = $patientResult ? $patientResult->fetch() : null;

if (!$patient) {
    header('Location: patient-records.php');
    exit;
}

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Search and filter parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$date_from = isset($_GET['date_from']) ? sanitizeInput($_GET['date_from']) : '';
$date_to = isset($_GET['date_to']) ? sanitizeInput($_GET['date_to']) : '';
$doctor_filter = isset($_GET['doctor']) ? sanitizeInput($_GET['doctor']) : '';

// Build query with filters
$whereClauses = ["patient_id = ?"];
$params = [$patient_id];

if ($search) {
    $whereClauses[] = "(chief_complaint LIKE ? OR diagnosis LIKE ? OR treatment_plan LIKE ? OR notes LIKE ?)";
    $searchParam = "%$search%";
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam, $searchParam]);
}

if ($date_from) {
    $whereClauses[] = "visit_date >= ?";
    $params[] = $date_from;
}

if ($date_to) {
    $whereClauses[] = "visit_date <= ?";
    $params[] = $date_to;
}

if ($doctor_filter) {
    $whereClauses[] = "doctor_name LIKE ?";
    $params[] = "%$doctor_filter%";
}

$whereClause = implode(' AND ', $whereClauses);

// Get total count
$countSql = "SELECT COUNT(*) FROM medical_records WHERE $whereClause";
$countResult = executeQuery($countSql, $params);
$total_records = $countResult ? $countResult->fetchColumn() : 0;
$total_pages = ceil($total_records / $per_page);

// Get medical records
$sql = "SELECT * FROM medical_records WHERE $whereClause ORDER BY visit_date DESC, created_at DESC LIMIT $per_page OFFSET $offset";
$result = executeQuery($sql, $params);
$medical_records = $result ? $result->fetchAll() : [];

// Get unique doctors for filter dropdown
$doctorsSql = "SELECT DISTINCT doctor_name FROM medical_records WHERE patient_id = ? AND doctor_name IS NOT NULL AND doctor_name != '' ORDER BY doctor_name";
$doctorsResult = executeQuery($doctorsSql, [$patient_id]);
$doctors = $doctorsResult ? $doctorsResult->fetchAll() : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Records - Sri Lanka Government Base Hospital</title>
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
                        <img 
                            src="assets/images/sri-lanka-govt-logo.png" 
                            alt="Sri Lanka Government Logo" 
                            class="logo-image"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >
                        <div class="logo-placeholder" style="display: none;">
                            <i class="fas fa-image"></i>
                            <span>Logo</span>
                        </div>
                    </div>
                    <div class="hospital-info">
                        <h1>Sri Lanka Government Base Hospital</h1>
                        <p>Medical Records</p>
                    </div>
                </div>
            </div>
            <div class="header-right">
                <a href="patient-records.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Records
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Patient Info Banner -->
            <div class="patient-info-banner">
                <div class="patient-details">
                    <h3><i class="fas fa-user-injured"></i> <?php echo htmlspecialchars($patient['title'] . ' ' . $patient['first_name'] . ' ' . $patient['last_name']); ?></h3>
                    <div class="patient-meta">
                        <span><strong>Patient ID:</strong> <?php echo htmlspecialchars($patient['patient_id']); ?></span>
                        <span><strong>NIC:</strong> <?php echo htmlspecialchars($patient['nic']); ?></span>
                        <span><strong>DOB:</strong> <?php echo date('Y-m-d', strtotime($patient['date_of_birth'])); ?></span>
                        <span><strong>Contact:</strong> <?php echo htmlspecialchars($patient['contact_number']); ?></span>
                    </div>
                </div>
                <div class="patient-actions">
                    <a href="medical-record-add.php?patient_id=<?php echo $patient['id']; ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Medical Record
                    </a>
                </div>
            </div>

            <!-- Search and Filter Section -->
            <div class="search-section">
                <form method="GET" class="search-form">
                    <input type="hidden" name="patient_id" value="<?php echo $patient_id; ?>">
                    
                    <div class="search-row">
                        <div class="search-group">
                            <label for="search">Search Records</label>
                            <input type="text" id="search" name="search" 
                                   value="<?php echo htmlspecialchars($search); ?>"
                                   placeholder="Search in complaints, diagnosis, treatment...">
                        </div>
                        
                        <div class="search-group">
                            <label for="doctor">Doctor</label>
                            <select id="doctor" name="doctor">
                                <option value="">All Doctors</option>
                                <?php foreach ($doctors as $doctor): ?>
                                    <option value="<?php echo htmlspecialchars($doctor['doctor_name']); ?>" 
                                            <?php echo ($doctor_filter === $doctor['doctor_name']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($doctor['doctor_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="search-row">
                        <div class="search-group">
                            <label for="date_from">From Date</label>
                            <input type="date" id="date_from" name="date_from" 
                                   value="<?php echo htmlspecialchars($date_from); ?>">
                        </div>
                        
                        <div class="search-group">
                            <label for="date_to">To Date</label>
                            <input type="date" id="date_to" name="date_to" 
                                   value="<?php echo htmlspecialchars($date_to); ?>">
                        </div>
                        
                        <div class="search-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Search
                            </button>
                            <a href="medical-record-view.php?patient_id=<?php echo $patient_id; ?>" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Medical Records List -->
            <div class="records-section">
                <div class="section-header">
                    <h2><i class="fas fa-file-medical"></i> Medical Records</h2>
                    <p>Total: <?php echo $total_records; ?> record(s) found</p>
                </div>

                <?php if (empty($medical_records)): ?>
                <div class="no-records">
                    <div class="no-records-content">
                        <i class="fas fa-file-medical-alt"></i>
                        <h3>No Medical Records Found</h3>
                        <p>No medical records match your search criteria.</p>
                        <a href="medical-record-add.php?patient_id=<?php echo $patient['id']; ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add First Record
                        </a>
                    </div>
                </div>
                <?php else: ?>
                <div class="records-list">
                    <?php foreach ($medical_records as $record): ?>
                    <div class="record-card">
                        <div class="record-header">
                            <div class="record-date">
                                <i class="fas fa-calendar"></i>
                                <span class="visit-date"><?php echo date('M d, Y', strtotime($record['visit_date'])); ?></span>
                                <?php if ($record['visit_time']): ?>
                                    <span class="visit-time"><?php echo date('H:i', strtotime($record['visit_time'])); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="record-actions">
                                <button onclick="viewRecord(<?php echo $record['id']; ?>)" class="btn btn-small btn-primary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="medical-record-edit.php?id=<?php echo $record['id']; ?>&patient_id=<?php echo $patient_id; ?>" 
                                   class="btn btn-small btn-edit" title="Edit Record">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </div>
                        
                        <div class="record-content">
                            <?php if ($record['doctor_name']): ?>
                            <div class="record-field">
                                <strong><i class="fas fa-user-md"></i> Doctor:</strong> 
                                <?php echo htmlspecialchars($record['doctor_name']); ?>
                                <?php if ($record['department']): ?>
                                    - <?php echo htmlspecialchars($record['department']); ?>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                            
                            <div class="record-field">
                                <strong><i class="fas fa-stethoscope"></i> Chief Complaint:</strong>
                                <p><?php echo htmlspecialchars($record['chief_complaint']); ?></p>
                            </div>
                            
                            <?php if ($record['diagnosis']): ?>
                            <div class="record-field">
                                <strong><i class="fas fa-diagnoses"></i> Diagnosis:</strong>
                                <p><?php echo nl2br(htmlspecialchars($record['diagnosis'])); ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($record['treatment_plan']): ?>
                            <div class="record-field">
                                <strong><i class="fas fa-prescription"></i> Treatment Plan:</strong>
                                <p><?php echo nl2br(htmlspecialchars($record['treatment_plan'])); ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($record['prescribed_medications']): ?>
                            <div class="record-field">
                                <strong><i class="fas fa-pills"></i> Medications:</strong>
                                <p><?php echo nl2br(htmlspecialchars($record['prescribed_medications'])); ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($record['follow_up_date']): ?>
                            <div class="record-field">
                                <strong><i class="fas fa-calendar-check"></i> Follow-up Date:</strong>
                                <?php echo date('M d, Y', strtotime($record['follow_up_date'])); ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?patient_id=<?php echo $patient_id; ?>&page=<?php echo ($page-1); ?>&search=<?php echo urlencode($search); ?>&date_from=<?php echo $date_from; ?>&date_to=<?php echo $date_to; ?>&doctor=<?php echo urlencode($doctor_filter); ?>" 
                           class="btn btn-secondary">
                            <i class="fas fa-chevron-left"></i> Previous
                        </a>
                    <?php endif; ?>
                    
                    <span class="pagination-info">
                        Page <?php echo $page; ?> of <?php echo $total_pages; ?>
                    </span>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="?patient_id=<?php echo $patient_id; ?>&page=<?php echo ($page+1); ?>&search=<?php echo urlencode($search); ?>&date_from=<?php echo $date_from; ?>&date_to=<?php echo $date_to; ?>&doctor=<?php echo urlencode($doctor_filter); ?>" 
                           class="btn btn-secondary">
                            Next <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Record Detail Modal -->
    <div id="recordModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-file-medical-alt"></i> Medical Record Details</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body" id="recordDetails">
                <!-- Record details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button onclick="closeModal()" class="btn btn-secondary">Close</button>
            </div>
        </div>
    </div>

    <script>
        function viewRecord(recordId) {
            // Show loading
            document.getElementById('recordDetails').innerHTML = '<div class="loading"><i class="fas fa-spinner fa-spin"></i> Loading...</div>';
            document.getElementById('recordModal').style.display = 'block';
            
            // Fetch record details
            fetch(`api/get-medical-record.php?id=${recordId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayRecordDetails(data.record);
                    } else {
                        document.getElementById('recordDetails').innerHTML = '<div class="error">Failed to load record details.</div>';
                    }
                })
                .catch(error => {
                    document.getElementById('recordDetails').innerHTML = '<div class="error">Error loading record details.</div>';
                });
        }
        
        function displayRecordDetails(record) {
            const visitDate = new Date(record.visit_date).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            
            let html = `
                <div class="record-detail">
                    <div class="detail-section">
                        <h4><i class="fas fa-calendar-check"></i> Visit Information</h4>
                        <div class="detail-grid">
                            <div class="detail-item">
                                <strong>Date:</strong> ${visitDate}
                            </div>
                            ${record.visit_time ? `<div class="detail-item"><strong>Time:</strong> ${record.visit_time}</div>` : ''}
                            ${record.doctor_name ? `<div class="detail-item"><strong>Doctor:</strong> ${record.doctor_name}</div>` : ''}
                            ${record.department ? `<div class="detail-item"><strong>Department:</strong> ${record.department}</div>` : ''}
                        </div>
                    </div>
                    
                    <div class="detail-section">
                        <h4><i class="fas fa-stethoscope"></i> Medical Information</h4>
                        <div class="detail-item full-width">
                            <strong>Chief Complaint:</strong>
                            <p>${record.chief_complaint}</p>
                        </div>
                        ${record.diagnosis ? `
                        <div class="detail-item full-width">
                            <strong>Diagnosis:</strong>
                            <p>${record.diagnosis.replace(/\n/g, '<br>')}</p>
                        </div>` : ''}
                        ${record.treatment_plan ? `
                        <div class="detail-item full-width">
                            <strong>Treatment Plan:</strong>
                            <p>${record.treatment_plan.replace(/\n/g, '<br>')}</p>
                        </div>` : ''}
                    </div>
                    
                    ${record.prescribed_medications || record.lab_tests_ordered ? `
                    <div class="detail-section">
                        <h4><i class="fas fa-pills"></i> Medications & Tests</h4>
                        ${record.prescribed_medications ? `
                        <div class="detail-item full-width">
                            <strong>Prescribed Medications:</strong>
                            <p>${record.prescribed_medications.replace(/\n/g, '<br>')}</p>
                        </div>` : ''}
                        ${record.lab_tests_ordered ? `
                        <div class="detail-item full-width">
                            <strong>Lab Tests Ordered:</strong>
                            <p>${record.lab_tests_ordered.replace(/\n/g, '<br>')}</p>
                        </div>` : ''}
                    </div>` : ''}
                    
                    ${record.follow_up_date || record.notes ? `
                    <div class="detail-section">
                        <h4><i class="fas fa-notes-medical"></i> Follow-up & Notes</h4>
                        ${record.follow_up_date ? `
                        <div class="detail-item">
                            <strong>Follow-up Date:</strong> ${new Date(record.follow_up_date).toLocaleDateString()}
                        </div>` : ''}
                        ${record.notes ? `
                        <div class="detail-item full-width">
                            <strong>Additional Notes:</strong>
                            <p>${record.notes.replace(/\n/g, '<br>')}</p>
                        </div>` : ''}
                    </div>` : ''}
                </div>
            `;
            
            document.getElementById('recordDetails').innerHTML = html;
        }
        
        function closeModal() {
            document.getElementById('recordModal').style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('recordModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>

    <style>
        .patient-info-banner {
            background: linear-gradient(135deg, var(--primary-green), var(--tropical-teal));
            color: var(--white);
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-medium);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .patient-details h3 {
            margin-bottom: 0.75rem;
            font-size: 1.3rem;
        }
        
        .patient-meta {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
        }
        
        .patient-meta span {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .record-card {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-light);
            margin-bottom: 1.5rem;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .record-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-medium);
        }
        
        .record-header {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #dee2e6;
        }
        
        .record-date {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
        }
        
        .visit-time {
            color: var(--text-muted);
            font-size: 0.9rem;
        }
        
        .record-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .record-content {
            padding: 1.5rem;
        }
        
        .record-field {
            margin-bottom: 1rem;
        }
        
        .record-field:last-child {
            margin-bottom: 0;
        }
        
        .record-field strong {
            color: var(--primary-green);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.25rem;
        }
        
        .record-field p {
            margin: 0;
            color: var(--text-dark);
            line-height: 1.5;
        }
        
        .no-records {
            text-align: center;
            padding: 3rem 1rem;
        }
        
        .no-records-content i {
            font-size: 3rem;
            color: var(--text-muted);
            margin-bottom: 1rem;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background-color: var(--white);
            margin: 2% auto;
            padding: 0;
            border-radius: var(--border-radius);
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-header {
            background: linear-gradient(135deg, var(--primary-green), var(--tropical-teal));
            color: var(--white);
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .modal-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid #dee2e6;
            text-align: right;
        }
        
        .close {
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.25rem;
        }
        
        .detail-section {
            margin-bottom: 2rem;
        }
        
        .detail-section:last-child {
            margin-bottom: 0;
        }
        
        .detail-section h4 {
            color: var(--primary-green);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #dee2e6;
        }
        
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .detail-item {
            margin-bottom: 1rem;
        }
        
        .detail-item.full-width {
            grid-column: 1 / -1;
        }
        
        .detail-item strong {
            color: var(--text-dark);
            display: block;
            margin-bottom: 0.25rem;
        }
        
        .loading, .error {
            text-align: center;
            padding: 2rem;
        }
        
        .loading i {
            font-size: 2rem;
            color: var(--primary-green);
        }
        
        @media (max-width: 768px) {
            .patient-info-banner {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .patient-meta {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .record-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .modal-content {
                width: 95%;
                margin: 5% auto;
            }
        }
    </style>
</body>
</html>
