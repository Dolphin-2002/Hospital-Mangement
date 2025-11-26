// Hospital Dashboard JavaScript - Real-time Features
document.addEventListener('DOMContentLoaded', function() {
    // Initialize dashboard
    initializeDashboard();
    
    // Start real-time updates
    updateDateTime();
    loadStatistics();
    
    // Set up intervals for real-time updates
    setInterval(updateDateTime, 1000); // Update every second
    
    // Get user location
    getUserLocation();
    
    // Add animations
    addAnimations();
});

// Initialize dashboard functionality
function initializeDashboard() {
    console.log('Hospital Dashboard initialized');
    
    // Set last updated time
    const lastUpdated = new Date().toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
    
    document.getElementById('last-updated').textContent = lastUpdated;
    
    // Hide loading overlay after 2 seconds
    setTimeout(() => {
        const loadingOverlay = document.getElementById('loading-overlay');
        if (loadingOverlay) {
            loadingOverlay.classList.remove('active');
        }
    }, 2000);
}

// Update date and time display
function updateDateTime() {
    const now = new Date();
    
    // Format time (12-hour format with AM/PM)
    const timeOptions = {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true
    };
    const currentTime = now.toLocaleTimeString('en-US', timeOptions);
    
    // Format date
    const dateOptions = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    };
    const currentDate = now.toLocaleDateString('en-US', dateOptions);
    
    // Update DOM elements
    const timeElement = document.getElementById('current-time');
    const dateElement = document.getElementById('current-date');
    
    if (timeElement) timeElement.textContent = currentTime;
    if (dateElement) dateElement.textContent = currentDate;
}

// Get user's location
function getUserLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;
                
                // Use reverse geocoding to get location name
                reverseGeocode(latitude, longitude);
            },
            function(error) {
                console.log('Location access denied or unavailable');
                // Keep default location (Colombo, Sri Lanka)
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 300000 // 5 minutes
            }
        );
    } else {
        console.log('Geolocation is not supported by this browser');
    }
}

// Reverse geocoding to get location name
function reverseGeocode(lat, lng) {
    // Using a simple approach - you can integrate with Google Maps API or other services
    // For now, we'll determine if it's within Sri Lanka and show appropriate city
    
    // Sri Lanka approximate bounds
    const sriLankaBounds = {
        north: 9.83,
        south: 5.91,
        east: 81.88,
        west: 79.65
    };
    
    if (lat >= sriLankaBounds.south && lat <= sriLankaBounds.north &&
        lng >= sriLankaBounds.west && lng <= sriLankaBounds.east) {
        
        // Determine approximate city based on coordinates
        let city = 'Sri Lanka';
        
        // Colombo area
        if (lat >= 6.85 && lat <= 6.95 && lng >= 79.85 && lng <= 79.95) {
            city = 'Colombo';
        }
        // Kandy area
        else if (lat >= 7.25 && lat <= 7.35 && lng >= 80.60 && lng <= 80.70) {
            city = 'Kandy';
        }
        // Galle area
        else if (lat >= 6.00 && lat <= 6.10 && lng >= 80.20 && lng <= 80.30) {
            city = 'Galle';
        }
        // Jaffna area
        else if (lat >= 9.65 && lat <= 9.75 && lng >= 80.00 && lng <= 80.10) {
            city = 'Jaffna';
        }
        
        document.getElementById('location').textContent = `${city}, Sri Lanka`;
    }
}

// Load and update statistics from API
function loadStatistics() {
    // Update last updated time
    document.getElementById('last-updated').textContent = new Date().toLocaleString('en-US', {
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
    
    // Log successful update
    console.log('Dashboard updated successfully');
}

// Animate counter numbers
function animateCounter(elementId, targetValue) {
    const element = document.getElementById(elementId);
    if (!element) return;
    
    const currentValue = parseInt(element.textContent) || 0;
    const increment = Math.ceil((targetValue - currentValue) / 20);
    
    let current = currentValue;
    const timer = setInterval(() => {
        current += increment;
        
        if (increment > 0 && current >= targetValue) {
            current = targetValue;
            clearInterval(timer);
        } else if (increment < 0 && current <= targetValue) {
            current = targetValue;
            clearInterval(timer);
        }
        
        element.textContent = current.toLocaleString();
    }, 50);
}

// Navigation functions for buttons
function openPatientRegistration() {
    showLoading();
    
    setTimeout(() => {
        // In a real application, this would redirect to the registration page
        window.location.href = 'patient-registration.php';
    }, 1000);
}

function openPatientRecords() {
    showLoading();
    
    setTimeout(() => {
        // In a real application, this would redirect to the records page
        window.location.href = 'patient-records.php';
    }, 1000);
}

// Show loading overlay
function showLoading() {
    const loadingOverlay = document.getElementById('loading-overlay');
    if (loadingOverlay) {
        loadingOverlay.classList.add('active');
    }
}

// Hide loading overlay
function hideLoading() {
    const loadingOverlay = document.getElementById('loading-overlay');
    if (loadingOverlay) {
        loadingOverlay.classList.remove('active');
    }
}

// Add entrance animations
function addAnimations() {
    // Add fade-in animation to cards
    const cards = document.querySelectorAll('.dashboard-card');
    cards.forEach((card, index) => {
        setTimeout(() => {
            card.classList.add('fade-in');
        }, index * 200);
    });
    
    // Add slide-in animation to header elements
    const headerElements = document.querySelectorAll('.logo-section, .datetime-info');
    headerElements.forEach((element, index) => {
        setTimeout(() => {
            element.classList.add('slide-in');
        }, index * 300);
    });
}

// Utility function to format numbers
function formatNumber(num) {
    return new Intl.NumberFormat('en-US').format(num);
}

// Add click effects to buttons
document.addEventListener('click', function(e) {
    if (e.target.matches('.btn') || e.target.closest('.btn')) {
        const button = e.target.matches('.btn') ? e.target : e.target.closest('.btn');
        
        // Add ripple effect
        const ripple = document.createElement('span');
        ripple.classList.add('ripple');
        
        const rect = button.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        
        button.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    }
});

// Error handling for failed operations
function handleError(error) {
    console.error('Dashboard Error:', error);
    
    // Show user-friendly error message
    const errorMessage = document.createElement('div');
    errorMessage.className = 'error-message';
    errorMessage.innerHTML = `
        <div class="error-content">
            <i class="fas fa-exclamation-triangle"></i>
            <span>An error occurred. Please try again.</span>
            <button onclick="this.parentElement.parentElement.remove()">×</button>
        </div>
    `;
    
    document.body.appendChild(errorMessage);
    
    setTimeout(() => {
        errorMessage.remove();
    }, 5000);
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Alt + R for Patient Registration
    if (e.altKey && e.key === 'r') {
        e.preventDefault();
        openPatientRegistration();
    }
    
    // Alt + V for Patient Records View
    if (e.altKey && e.key === 'v') {
        e.preventDefault();
        openPatientRecords();
    }
    
    // F5 to refresh statistics
    if (e.key === 'F5') {
        e.preventDefault();
        loadStatistics();
    }
});

// Window resize handler for responsive adjustments
window.addEventListener('resize', function() {
    // Adjust layout for mobile devices
    const isMobile = window.innerWidth <= 768;
    const dashboard = document.querySelector('.dashboard-grid');
    
    if (isMobile) {
        dashboard.style.gridTemplateColumns = '1fr';
    } else {
        dashboard.style.gridTemplateColumns = 'repeat(auto-fit, minmax(350px, 1fr))';
    }
});

// Network status monitoring
window.addEventListener('online', function() {
    console.log('Network connection restored');
    loadStatistics(); // Refresh data when back online
});

window.addEventListener('offline', function() {
    console.log('Network connection lost');
    // Could show offline indicator
});

// Performance monitoring
const observer = new PerformanceObserver((list) => {
    for (const entry of list.getEntries()) {
        if (entry.entryType === 'navigation') {
            console.log(`Page load time: ${entry.loadEventEnd - entry.loadEventStart}ms`);
        }
    }
});

observer.observe({entryTypes: ['navigation']});

// Export functions for global access
window.hospitalDashboard = {
    openPatientRegistration,
    openPatientRecords,
    loadStatistics,
    showLoading,
    hideLoading
};
