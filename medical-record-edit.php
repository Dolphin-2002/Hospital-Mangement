<?php
require_once 'config/database.php';

// Start session
startSecureSession();

// Get record ID and patient ID from URL
$record_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$patient_id = isset($_GET['patient_id']) ? intval($_GET['patient_id']) : 0;

if (!$record_id || !$patient_id) {
    header('Location: patient-records.php');
    exit;
}

// Get medical record
$recordSql = "SELECT * FROM medical_records WHERE id = ? AND patient_id = ?";
$recordResult = executeQuery($recordSql, [$record_id, $patient_id]);
$record = $recordResult ? $recordResult->fetch() : null;

if (!$record) {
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

// Get departments for dropdown
$deptSql = "SELECT * FROM departments WHERE status = 'Active' ORDER BY name";
$deptResult = executeQuery($deptSql);
$departments = $deptResult ? $deptResult->fetchAll() : [];

// Get doctors for dropdown
$doctorSql = "SELECT * FROM doctors WHERE status = 'Active' ORDER BY first_name, last_name";
$doctorResult = executeQuery($doctorSql);
$doctors = $doctorResult ? $doctorResult->fetchAll() : [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $recordData = [
            'doctor_name' => sanitizeInput($_POST['doctor_name']),
            'department' => sanitizeInput($_POST['department']),
            'visit_date' => sanitizeInput($_POST['visit_date']),
            'visit_time' => sanitizeInput($_POST['visit_time']),
            'chief_complaint' => sanitizeInput($_POST['chief_complaint']),
            'diagnosis' => sanitizeInput($_POST['diagnosis']),
            'treatment_plan' => sanitizeInput($_POST['treatment_plan']),
            'prescribed_medications' => sanitizeInput($_POST['prescribed_medications']),
            'lab_tests_ordered' => sanitizeInput($_POST['lab_tests_ordered']),
            'follow_up_date' => sanitizeInput($_POST['follow_up_date']),
            'notes' => sanitizeInput($_POST['notes'])
        ];

        // Validate required fields
        if (empty($recordData['visit_date']) || empty($recordData['chief_complaint'])) {
            throw new Exception("Visit date and chief complaint are required");
        }

        $sql = "UPDATE medical_records SET 
                doctor_name = ?, department = ?, visit_date = ?, visit_time = ?, 
                chief_complaint = ?, diagnosis = ?, treatment_plan = ?, 
                prescribed_medications = ?, lab_tests_ordered = ?, 
                follow_up_date = ?, notes = ?, updated_at = CURRENT_TIMESTAMP 
                WHERE id = ? AND patient_id = ?";
        
        $params = array_merge(array_values($recordData), [$record_id, $patient_id]);
        $result = executeQuery($sql, $params);
        
        if ($result) {
            $success_message = "Medical record updated successfully!";
            logActivity("Medical Record Updated", null, "Medical record updated for patient: " . $patient['patient_id']);
            
            // Refresh record data
            $recordResult = executeQuery($recordSql, [$record_id, $patient_id]);
            $record = $recordResult ? $recordResult->fetch() : $record;
        } else {
            throw new Exception("Failed to update medical record");
        }
        
    } catch (Exception $e) {
        $error_message = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Medical Record - Sri Lanka Government Base Hospital</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/forms.css">
</head>
<body class="registration-page">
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
                        <p>Medical Records Management</p>
                    </div>
                </div>
            </div>
            <div class="header-right">
                <a href="medical-record-view.php?patient_id=<?php echo $patient_id; ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Records
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Patient Info Banner -->
            <div class="patient-info-banner">
                <div class="patient-details">
                    <h3><i class="fas fa-user"></i> <?php echo htmlspecialchars($patient['title'] . ' ' . $patient['first_name'] . ' ' . $patient['last_name']); ?></h3>
                    <div class="patient-meta">
                        <span><strong>Patient ID:</strong> <?php echo htmlspecialchars($patient['patient_id']); ?></span>
                        <span><strong>NIC:</strong> <?php echo htmlspecialchars($patient['nic']); ?></span>
                        <span><strong>Record Date:</strong> <?php echo date('M d, Y', strtotime($record['visit_date'])); ?></span>
                    </div>
                </div>
            </div>

            <div class="form-container">
                <div class="form-header">
                    <h2><i class="fas fa-edit"></i> Edit Medical Record</h2>
                    <p>Update medical record information</p>
                </div>

                <?php if (isset($success_message)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success_message; ?>
                </div>
                <?php endif; ?>

                <?php if (isset($error_message)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error_message; ?>
                </div>
                <?php endif; ?>

                <form method="POST" class="medical-record-form" id="medicalRecordForm">
                    <!-- Visit Information -->
                    <div class="form-section">
                        <h3><i class="fas fa-calendar-check"></i> Visit Information</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="visit_date">Visit Date *</label>
                                <input type="date" id="visit_date" name="visit_date" required 
                                       value="<?php echo htmlspecialchars($record['visit_date']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="visit_time">Visit Time</label>
                                <input type="time" id="visit_time" name="visit_time" 
                                       value="<?php echo htmlspecialchars($record['visit_time']); ?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="doctor_name">Doctor</label>
                                <div class="input-with-dropdown">
                                    <input type="text" id="doctor_name" name="doctor_name" 
                                           placeholder="Enter doctor name or select from list"
                                           list="doctor_list" autocomplete="off"
                                           value="<?php echo htmlspecialchars($record['doctor_name']); ?>">
                                    <datalist id="doctor_list">
                                        <?php foreach ($doctors as $doctor): ?>
                                            <option value="<?php echo htmlspecialchars($doctor['title'] . ' ' . $doctor['first_name'] . ' ' . $doctor['last_name']); ?>">
                                                <?php echo htmlspecialchars($doctor['title'] . ' ' . $doctor['first_name'] . ' ' . $doctor['last_name'] . ' - ' . $doctor['specialization']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </datalist>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="department">Department</label>
                                <div class="input-with-dropdown">
                                    <input type="text" id="department" name="department" 
                                           placeholder="Enter department name or select from list"
                                           list="department_list" autocomplete="off"
                                           value="<?php echo htmlspecialchars($record['department']); ?>">
                                    <datalist id="department_list">
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?php echo htmlspecialchars($dept['name']); ?>">
                                                <?php echo htmlspecialchars($dept['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </datalist>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Medical Details -->
                    <div class="form-section">
                        <h3><i class="fas fa-stethoscope"></i> Medical Details</h3>
                        
                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="chief_complaint">Chief Complaint *</label>
                                <textarea id="chief_complaint" name="chief_complaint" rows="3" required
                                          placeholder="Patient's primary reason for the visit"><?php echo htmlspecialchars($record['chief_complaint']); ?></textarea>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="diagnosis">Diagnosis</label>
                                <textarea id="diagnosis" name="diagnosis" rows="3"
                                          placeholder="Medical diagnosis and findings"><?php echo htmlspecialchars($record['diagnosis']); ?></textarea>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="treatment_plan">Treatment Plan</label>
                                <textarea id="treatment_plan" name="treatment_plan" rows="4"
                                          placeholder="Recommended treatment and care plan"><?php echo htmlspecialchars($record['treatment_plan']); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Medications & Tests -->
                    <div class="form-section">
                        <h3><i class="fas fa-pills"></i> Medications & Tests</h3>
                        
                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="prescribed_medications">Prescribed Medications</label>
                                <textarea id="prescribed_medications" name="prescribed_medications" rows="3"
                                          placeholder="List of prescribed medications with dosages"><?php echo htmlspecialchars($record['prescribed_medications']); ?></textarea>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="lab_tests_ordered">Lab Tests Ordered</label>
                                <textarea id="lab_tests_ordered" name="lab_tests_ordered" rows="3"
                                          placeholder="Laboratory tests and examinations ordered"><?php echo htmlspecialchars($record['lab_tests_ordered']); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Follow-up & Notes -->
                    <div class="form-section">
                        <h3><i class="fas fa-notes-medical"></i> Follow-up & Additional Notes</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="follow_up_date">Follow-up Date</label>
                                <input type="date" id="follow_up_date" name="follow_up_date" 
                                       value="<?php echo htmlspecialchars($record['follow_up_date']); ?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="notes">Additional Notes</label>
                                <textarea id="notes" name="notes" rows="4"
                                          placeholder="Any additional notes or observations"><?php echo htmlspecialchars($record['notes']); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <a href="medical-record-view.php?patient_id=<?php echo $patient_id; ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Medical Record
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        // Form validation
        document.getElementById('medicalRecordForm').addEventListener('submit', function(e) {
            const visitDate = document.getElementById('visit_date').value;
            const chiefComplaint = document.getElementById('chief_complaint').value.trim();
            
            if (!visitDate || !chiefComplaint) {
                e.preventDefault();
                alert('Please fill in the visit date and chief complaint.');
                return false;
            }
            
            // Validate visit date is not in the future
            const today = new Date().toISOString().split('T')[0];
            if (visitDate > today) {
                e.preventDefault();
                alert('Visit date cannot be in the future.');
                return false;
            }
        });
        
        // Confirmation before leaving with unsaved changes
        let formChanged = false;
        const form = document.getElementById('medicalRecordForm');
        const inputs = form.querySelectorAll('input, textarea, select');
        
        inputs.forEach(input => {
            input.addEventListener('change', () => {
                formChanged = true;
            });
        });
        
        window.addEventListener('beforeunload', function(e) {
            if (formChanged) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
        
        form.addEventListener('submit', () => {
            formChanged = false;
        });
        
        // Auto-populate department when doctor is selected
        document.getElementById('doctor_name').addEventListener('input', function() {
            const doctorName = this.value;
            const departmentField = document.getElementById('department');
            
            // Check if selected doctor matches any from the list
            const doctorOptions = document.querySelectorAll('#doctor_list option');
            for (let option of doctorOptions) {
                if (option.value === doctorName) {
                    // Extract department from the option text (after the " - ")
                    const optionText = option.text;
                    const dashIndex = optionText.lastIndexOf(' - ');
                    if (dashIndex !== -1) {
                        const specialization = optionText.substring(dashIndex + 3);
                        // Try to match specialization with department
                        const deptOptions = document.querySelectorAll('#department_list option');
                        for (let deptOption of deptOptions) {
                            if (deptOption.value.toLowerCase().includes(specialization.toLowerCase()) || 
                                specialization.toLowerCase().includes(deptOption.value.toLowerCase())) {
                                departmentField.value = deptOption.value;
                                formChanged = true;
                                break;
                            }
                        }
                    }
                    break;
                }
            }
        });
    </script>

    <style>
        .patient-info-banner {
            background: linear-gradient(135deg, var(--primary-green), var(--tropical-teal));
            color: var(--white);
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-medium);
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
        
        .input-with-dropdown {
            position: relative;
        }
        
        .input-with-dropdown input {
            width: 100%;
        }
        
        .input-with-dropdown input:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 2px rgba(46, 125, 90, 0.1);
        }
        
        /* Style for datalist suggestions */
        .input-with-dropdown input::-webkit-list-button {
            display: block;
        }
        
        @media (max-width: 768px) {
            .patient-meta {
                flex-direction: column;
                gap: 0.5rem;
            }
        }
    </style>
</body>
</html>
