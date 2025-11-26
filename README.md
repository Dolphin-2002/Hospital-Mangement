# Sri Lanka Government Base Hospital Management System

**Developed by: Dolphin Co & Solutions 2025 (Danussuthan)**

A modern, tropical-themed hospital management system designed specifically for Sri Lankan government hospitals. The system features a beautiful dashboard with real-time statistics, patient registration, and patient records management.

## 🏥 Features

### Dashboard
- **Modern Tropical Design** - Sri Lankan inspired color palette and design elements
- **Real-time Clock & Date** - Shows current time and date
- **Location Display** - Shows hospital location (Colombo, Sri Lanka by default)
- **Live Statistics** - Real-time patient counts and registrations
- **Emergency Contacts** - Quick access to emergency numbers
- **Responsive Design** - Works on desktop, tablet, and mobile devices

### Patient Registration
- **Comprehensive Form** - Personal, contact, emergency contact, and medical information
- **Smart Validation** - Client-side and server-side validation
- **Unique Patient ID Generation** - Automatic generation of hospital patient IDs
- **Medical History Tracking** - Allergies, current medications, medical history

### Patient Records Management
- **Advanced Search** - Search by Patient ID, name, NIC, or phone number
- **Detailed Patient View** - Complete patient information display
- **Pagination** - Handle large numbers of patient records
- **Status Tracking** - Active/Inactive patient status management

## 🛠️ Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Backend**: PHP 8.x
- **Database**: MySQL 8.x
- **Server**: Apache (XAMPP recommended)
- **Icons**: Font Awesome 6
- **Fonts**: Google Fonts (Poppins)

## 📋 Requirements

- PHP 8.0 or higher
- MySQL 8.0 or higher
- Apache Web Server
- Web browser with JavaScript enabled

## 🚀 Installation

### Option 1: Using XAMPP (Recommended)

1. **Download and Install XAMPP**
   - Download XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
   - Install XAMPP on your system

2. **Start Services**
   - Open XAMPP Control Panel
   - Start Apache and MySQL services

3. **Setup Project**
   ```bash
   # Navigate to XAMPP htdocs directory
   cd C:\xampp\htdocs\
   
   # The Hospital folder should already be here
   # If not, copy the Hospital folder to C:\xampp\htdocs\
   ```

4. **Database Setup**
   - Open your web browser
   - Go to `http://localhost/Hospital/setup/install.php`
   - The installation script will create the database and tables automatically
   - Default admin credentials: `username: admin`, `password: admin123`

5. **Access the Application**
   - Dashboard: `http://localhost/Hospital/`
   - Patient Registration: `http://localhost/Hospital/patient-registration.php`
   - Patient Records: `http://localhost/Hospital/patient-records.php`

### Option 2: Manual Setup

1. **Database Setup**
   ```sql
   CREATE DATABASE hospital_management;
   USE hospital_management;
   -- Run the SQL commands from setup/install.php
   ```

2. **Configure Database Connection**
   - Edit `config/database.php`
   - Update database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USERNAME', 'root');
   define('DB_PASSWORD', '');
   define('DB_NAME', 'hospital_management');
   ```

3. **Set Permissions**
   - Ensure web server has read/write access to the project directory

## 🏗️ Project Structure

```
Hospital/
├── assets/
│   ├── css/
│   │   ├── style.css          # Main dashboard styles
│   │   └── forms.css          # Form-specific styles
│   └── js/
│       └── dashboard.js       # Dashboard functionality
├── api/
│   └── dashboard-stats.php    # Real-time statistics API
├── config/
│   └── database.php           # Database configuration and utilities
├── setup/
│   └── install.php            # Database installation script
├── index.php                  # Main dashboard
├── patient-registration.php   # Patient registration form
├── patient-records.php        # Patient records management
└── README.md                  # This file
```

## 🎨 Design Features

### Color Palette
- **Primary Green**: #228B22 (Sri Lankan flag green)
- **Tropical Teal**: #14b8a6
- **Accent Orange**: #FF8C00 (Buddhist flag colors)
- **Accent Gold**: #FFD700 (Buddhist flag colors)
- **Deep Blue**: #1e3a8a

### Typography
- **Font Family**: Poppins (Google Fonts)
- **Weights**: 300, 400, 500, 600, 700

### Layout
- **Responsive Grid System**: CSS Grid and Flexbox
- **Mobile-First Design**: Optimized for all screen sizes
- **Card-Based Layout**: Modern card design with shadows and animations

## 🔧 Configuration

### Database Configuration
Edit `config/database.php` to modify:
- Database host, username, password
- Application timezone (default: Asia/Colombo)
- Error reporting settings

### Customization
- **Colors**: Modify CSS custom properties in `assets/css/style.css`
- **Hospital Information**: Update hospital name and details in header sections
- **Emergency Contacts**: Modify emergency contact information in the dashboard

## 📱 Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Mobile browsers (iOS Safari, Chrome Mobile)

## 🔐 Security Features

- **Input Sanitization**: All user inputs are sanitized
- **Prepared Statements**: SQL injection prevention
- **Session Management**: Secure session handling
- **CSRF Protection**: Basic CSRF protection measures

## 📊 Database Schema

### Main Tables
- **patients**: Patient personal and medical information
- **medical_records**: Patient medical visit records
- **appointments**: Appointment scheduling
- **departments**: Hospital departments
- **doctors**: Doctor information
- **users**: System users and staff
- **activity_logs**: System activity tracking

## 🚀 Usage

### Dashboard
1. Access the main dashboard at `http://localhost/Hospital/`
2. View real-time statistics and hospital information
3. Click "Patient Registration" to register new patients
4. Click "Patient Record View" to manage existing patient records

### Patient Registration
1. Fill in the comprehensive patient registration form
2. All required fields are marked with asterisks (*)
3. The system automatically generates a unique patient ID
4. Medical history, allergies, and current medications can be recorded

### Patient Records Management
1. Search for patients using various criteria
2. View patient details, edit information, or add medical records
3. Use pagination to navigate through large numbers of records
4. Filter and sort patient records as needed

## 🔧 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check XAMPP MySQL service is running
   - Verify database credentials in `config/database.php`
   - Ensure database exists (run setup/install.php)

2. **Page Not Loading**
   - Check XAMPP Apache service is running
   - Verify project is in correct directory (htdocs)
   - Check for PHP syntax errors in error logs

3. **Statistics Not Updating**
   - Check browser console for JavaScript errors
   - Verify API endpoint is accessible: `http://localhost/Hospital/api/dashboard-stats.php`
   - Ensure database connection is working

## 🔮 Future Enhancements

- **User Authentication System**: Login/logout functionality
- **Appointment Scheduling**: Calendar-based appointment system
- **Medical Records Management**: Detailed medical history tracking
- **Reporting System**: Generate reports and analytics
- **Inventory Management**: Medical supplies and equipment tracking
- **Billing System**: Patient billing and payment processing
- **Multi-language Support**: Sinhala and Tamil language options

## 👥 Contributing

This system is designed for Sri Lankan government hospitals. For contributions or customizations:

1. Follow the existing code structure and naming conventions
2. Maintain the tropical Sri Lankan design theme
3. Ensure all new features are responsive and accessible
4. Add appropriate error handling and validation
5. Update documentation for new features

## 📄 License

This project is developed by **Dolphin Co & Solutions 2025 (Danussuthan)** for Sri Lankan government hospitals and is intended for public healthcare use.

## 🆘 Support

For technical support or questions:
- Check the troubleshooting section above
- Review browser console for error messages
- Verify XAMPP services are running properly
- Ensure all required PHP extensions are installed

## 📞 Emergency Contacts (Default)

- **Emergency Services**: 1990
- **Police Emergency**: 119
- **Fire & Rescue**: 110

---

**Hospital Management System v1.0**  
*Developed by Dolphin Co & Solutions 2025 (Danussuthan)*  
*Designed for Sri Lanka Government Base Hospitals*  
*Built with ❤️ for Sri Lankan healthcare*
