<?php
require_once 'config/database.php';

// Start session for any session management
startSecureSession();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Sanitize input data
        $patientData = [
            'patient_id' => generatePatientId(),
            'nic' => sanitizeInput($_POST['nic']),
            'passport_no' => sanitizeInput($_POST['passport_no']),
            'title' => sanitizeInput($_POST['title']),
            'first_name' => sanitizeInput($_POST['first_name']),
            'last_name' => sanitizeInput($_POST['last_name']),
            'date_of_birth' => sanitizeInput($_POST['date_of_birth']),
            'gender' => sanitizeInput($_POST['gender']),
            'blood_group' => sanitizeInput($_POST['blood_group']),
            'contact_number' => sanitizeInput($_POST['contact_number']),
            'email' => sanitizeInput($_POST['email']),
            'address' => sanitizeInput($_POST['address']),
            'city' => sanitizeInput($_POST['city']),
            'postal_code' => sanitizeInput($_POST['postal_code']),
            'emergency_contact_name' => sanitizeInput($_POST['emergency_contact_name']),
            'emergency_contact_number' => sanitizeInput($_POST['emergency_contact_number']),
            'emergency_contact_relationship' => sanitizeInput($_POST['emergency_contact_relationship']),
            'medical_history' => sanitizeInput($_POST['medical_history']),
            'allergies' => sanitizeInput($_POST['allergies']),
            'current_medications' => sanitizeInput($_POST['current_medications'])
        ];
        
        // Validate required fields
        $required_fields = ['first_name', 'last_name', 'date_of_birth', 'gender', 'contact_number'];
        foreach ($required_fields as $field) {
            if (empty($patientData[$field])) {
                throw new Exception("Required field missing: " . str_replace('_', ' ', $field));
            }
        }
        
        // Insert patient into database
        $sql = "INSERT INTO patients (patient_id, nic, passport_no, title, first_name, last_name, date_of_birth, gender, blood_group, contact_number, email, address, city, postal_code, emergency_contact_name, emergency_contact_number, emergency_contact_relationship, medical_history, allergies, current_medications) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = array_values($patientData);
        $result = executeQuery($sql, $params);
        
        if ($result) {
            $success_message = "Patient registered successfully! Patient ID: " . $patientData['patient_id'];
            logActivity("Patient Registration", null, "Patient registered: " . $patientData['patient_id']);
        } else {
            throw new Exception("Failed to register patient");
        }
        
    } catch (Exception $e) {
        $error_message = "Registration failed: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration - Sri Lanka Government Base Hospital</title>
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
                        <p>Patient Registration System</p>
                    </div>
                </div>
            </div>
            <div class="header-right">
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <div class="form-container">
                <div class="form-header">
                    <h2><i class="fas fa-user-plus"></i> Patient Registration</h2>
                    <p>Register a new patient in the hospital system</p>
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

                <form method="POST" class="patient-form" id="patientRegistrationForm">
                    <!-- Personal Information Section -->
                    <div class="form-section">
                        <h3><i class="fas fa-user"></i> Personal Information</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nic">NIC Number</label>
                                <input type="text" id="nic" name="nic" placeholder="Enter NIC number">
                            </div>
                            <div class="form-group">
                                <label for="passport_no">Passport Number</label>
                                <input type="text" id="passport_no" name="passport_no" placeholder="Enter passport number (if applicable)">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group small">
                                <label for="title">Title *</label>
                                <select id="title" name="title" required>
                                    <option value="">Select</option>
                                    <option value="Mr.">Mr.</option>
                                    <option value="Mrs.">Mrs.</option>
                                    <option value="Miss">Miss</option>
                                    <option value="Dr.">Dr.</option>
                                    <option value="Rev.">Rev.</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="first_name">First Name *</label>
                                <input type="text" id="first_name" name="first_name" required placeholder="Enter first name">
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name *</label>
                                <input type="text" id="last_name" name="last_name" required placeholder="Enter last name">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="date_of_birth">Date of Birth *</label>
                                <input type="date" id="date_of_birth" name="date_of_birth" required>
                            </div>
                            <div class="form-group">
                                <label for="gender">Gender *</label>
                                <select id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="blood_group">Blood Group</label>
                                <select id="blood_group" name="blood_group">
                                    <option value="">Select Blood Group</option>
                                    <option value="A+">A+</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B-">B-</option>
                                    <option value="AB+">AB+</option>
                                    <option value="AB-">AB-</option>
                                    <option value="O+">O+</option>
                                    <option value="O-">O-</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information Section -->
                    <div class="form-section">
                        <h3><i class="fas fa-phone"></i> Contact Information</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="contact_number">Contact Number *</label>
                                <input type="tel" id="contact_number" name="contact_number" required placeholder="07XXXXXXXX">
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" placeholder="example@email.com">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="address">Address</label>
                                <textarea id="address" name="address" rows="3" placeholder="Enter full address"></textarea>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" id="city" name="city" placeholder="Enter city">
                            </div>
                            <div class="form-group">
                                <label for="postal_code">Postal Code</label>
                                <input type="text" id="postal_code" name="postal_code" placeholder="Enter postal code">
                            </div>
                        </div>
                    </div>

                    <!-- Emergency Contact Section -->
                    <div class="form-section">
                        <h3><i class="fas fa-user-friends"></i> Emergency Contact</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="emergency_contact_name">Emergency Contact Name</label>
                                <input type="text" id="emergency_contact_name" name="emergency_contact_name" placeholder="Enter contact person name">
                            </div>
                            <div class="form-group">
                                <label for="emergency_contact_number">Emergency Contact Number</label>
                                <input type="tel" id="emergency_contact_number" name="emergency_contact_number" placeholder="07XXXXXXXX">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="emergency_contact_relationship">Relationship</label>
                                <select id="emergency_contact_relationship" name="emergency_contact_relationship">
                                    <option value="">Select Relationship</option>
                                    <option value="Spouse">Spouse</option>
                                    <option value="Parent">Parent</option>
                                    <option value="Child">Child</option>
                                    <option value="Sibling">Sibling</option>
                                    <option value="Guardian">Guardian</option>
                                    <option value="Friend">Friend</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Medical Information Section -->
                    <div class="form-section">
                        <h3><i class="fas fa-stethoscope"></i> Medical Information</h3>
                        
                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="medical_history">Medical History</label>
                                <textarea id="medical_history" name="medical_history" rows="3" placeholder="Enter any relevant medical history, previous surgeries, chronic conditions, etc."></textarea>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="allergies">Known Allergies</label>
                                <textarea id="allergies" name="allergies" rows="2" placeholder="Enter any known allergies (medications, food, environmental, etc.)"></textarea>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="current_medications">Current Medications</label>
                                <textarea id="current_medications" name="current_medications" rows="2" placeholder="Enter current medications and dosages"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="resetForm()">
                            <i class="fas fa-undo"></i> Reset Form
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Register Patient
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        // Form validation and submission handling
        document.getElementById('patientRegistrationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Basic validation
            const requiredFields = ['title', 'first_name', 'last_name', 'date_of_birth', 'gender', 'contact_number'];
            let isValid = true;
            
            requiredFields.forEach(field => {
                const element = document.getElementById(field);
                if (!element.value.trim()) {
                    element.classList.add('error');
                    isValid = false;
                } else {
                    element.classList.remove('error');
                }
            });
            
            if (!isValid) {
                alert('Please fill in all required fields.');
                return;
            }
            
            // Validate contact number format
            const contactNumber = document.getElementById('contact_number').value;
            const contactRegex = /^(07|02|03|04|05|09)[0-9]{8}$/;
            if (!contactRegex.test(contactNumber)) {
                alert('Please enter a valid Sri Lankan phone number (e.g., 0771234567)');
                document.getElementById('contact_number').focus();
                return;
            }
            
            // Submit form
            this.submit();
        });
        
        // Reset form function
        function resetForm() {
            if (confirm('Are you sure you want to reset the form? All entered data will be lost.')) {
                document.getElementById('patientRegistrationForm').reset();
                // Remove any error classes
                document.querySelectorAll('.error').forEach(el => el.classList.remove('error'));
            }
        }
        
        // Auto-format phone numbers
        document.getElementById('contact_number').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 10) value = value.slice(0, 10);
            e.target.value = value;
        });
        
        document.getElementById('emergency_contact_number').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 10) value = value.slice(0, 10);
            e.target.value = value;
        });
        
        // Calculate age from date of birth
        document.getElementById('date_of_birth').addEventListener('change', function(e) {
            const birthDate = new Date(e.target.value);
            const today = new Date();
            const age = Math.floor((today - birthDate) / (365.25 * 24 * 60 * 60 * 1000));
            
            if (age < 0) {
                alert('Birth date cannot be in the future');
                e.target.value = '';
                return;
            }
            
            if (age > 150) {
                alert('Please verify the birth date - age seems unusually high');
            }
        });
    </script>
</body>
</html>
