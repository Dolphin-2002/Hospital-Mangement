<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sri Lanka Government Base Hospital - Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-page">
    <div class="dashboard-container">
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
                        <p>ශ්‍රී ලංකා රජයේ මූලික රෝහල</p>
                    </div>
                </div>
            </div>
            <div class="header-right">
                <div class="datetime-info">
                    <div class="time-display">
                        <i class="fas fa-clock"></i>
                        <span id="current-time"></span>
                    </div>
                    <div class="date-display">
                        <i class="fas fa-calendar-day"></i>
                        <span id="current-date"></span>
                    </div>
                    <div class="location-display">
                        <i class="fas fa-map-marker-alt"></i>
                        <span id="location">Colombo, Sri Lanka</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Dashboard Content -->
        <main class="main-content">
            <div class="welcome-section">
                <h2>Welcome to Hospital Management System</h2>
                <p>Manage patient records and registrations efficiently</p>
            </div>

            <div class="dashboard-grid">
                <!-- Patient Registration Card -->
                <div class="dashboard-card patient-registration">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h3>Patient Registration</h3>
                    </div>
                    <div class="card-body">
                        <p>Register new patients into the hospital system</p>
                        <ul class="features-list">
                            <li><i class="fas fa-check"></i> Personal Information</li>
                            <li><i class="fas fa-check"></i> Medical History</li>
                            <li><i class="fas fa-check"></i> Emergency Contacts</li>
                        </ul>
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-primary" onclick="openPatientRegistration()">
                            <i class="fas fa-plus"></i> Register New Patient
                        </button>
                    </div>
                </div>

                <!-- Patient Record View Card -->
                <div class="dashboard-card patient-records">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <h3>Patient Record View</h3>
                    </div>
                    <div class="card-body">
                        <p>View and manage existing patient records</p>
                        <ul class="features-list">
                            <li><i class="fas fa-check"></i> Search Patients</li>
                            <li><i class="fas fa-check"></i> Medical Records</li>
                            <li><i class="fas fa-check"></i> Treatment History</li>
                        </ul>
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-secondary" onclick="openPatientRecords()">
                            <i class="fas fa-search"></i> View Records
                        </button>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="footer">
            <div class="footer-content">
                <p>&copy; Dolphin Co & Solutions 2025 (Danussuthan)</p>
                <div class="footer-links">
                    <span>System Version 1.0</span>
                    <span>|</span>
                    <span>Last Updated: <span id="last-updated"></span></span>
                </div>
            </div>
        </footer>
    </div>

    <!-- Loading Overlay -->
    <div id="loading-overlay" class="loading-overlay">
        <div class="spinner"></div>
        <p>Loading...</p>
    </div>

    <!-- Background Image Preloader -->
    <div class="preload-backgrounds" aria-hidden="true"></div>

    <script src="assets/js/dashboard.js"></script>
</body>
</html>
