# Medical Records Management System

## Overview
The Medical Records Management System is a comprehensive module within the Sri Lanka Government Base Hospital management system that allows healthcare professionals to maintain detailed medical records for each patient.

## Features

### 1. Medical Record Creation (`medical-record-add.php`)
- **Purpose**: Create new medical records for patients
- **Key Features**:
  - Patient information banner with key details
  - Comprehensive form with multiple sections:
    - Visit Information (date, time, doctor, department)
    - Medical Details (complaints, diagnosis, treatment plan)
    - Medications & Tests (prescriptions, lab orders)
    - Follow-up & Notes (future appointments, additional notes)
  - Doctor and department selection from active lists
  - Form validation for required fields
  - Auto-population of current date/time
- **Access**: Via patient records page → Add Medical Record button

### 2. Medical Records Viewing (`medical-record-view.php`)
- **Purpose**: View and search through all medical records for a specific patient
- **Key Features**:
  - Patient information banner with quick access to add new records
  - Advanced search and filtering:
    - Text search across complaints, diagnosis, treatment, and notes
    - Filter by doctor
    - Date range filtering
  - Paginated record display (10 records per page)
  - Interactive record cards with:
    - Visit date and time
    - Doctor and department information
    - Chief complaint and diagnosis
    - Treatment plan and medications
    - Follow-up dates
  - Modal popup for detailed record view
  - Quick edit access for each record
- **Access**: Via patient records page → View Medical Records button

### 3. Medical Record Editing (`medical-record-edit.php`)
- **Purpose**: Update existing medical records
- **Key Features**:
  - Pre-populated form with existing record data
  - Same comprehensive form structure as creation
  - Maintains existing doctor/department selections even if not in active lists
  - Form change detection with unsaved changes warning
  - Validation to prevent future visit dates
- **Access**: Via medical records view page → Edit button on any record

### 4. Medical Record API (`api/get-medical-record.php`)
- **Purpose**: Fetch individual medical record details for modal display
- **Features**:
  - JSON API endpoint for AJAX requests
  - Secure session validation
  - Error handling for missing records
  - Formatted response for frontend consumption

## Database Schema

### medical_records Table
```sql
- id (Primary Key)
- patient_id (Foreign Key to patients table)
- doctor_name (VARCHAR)
- department (VARCHAR)
- visit_date (DATE) *Required
- visit_time (TIME)
- chief_complaint (TEXT) *Required
- diagnosis (TEXT)
- treatment_plan (TEXT)
- prescribed_medications (TEXT)
- lab_tests_ordered (TEXT)
- follow_up_date (DATE)
- notes (TEXT)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

## User Interface Design

### Design Elements
- **Tropical Sri Lankan Theme**: Consistent with the hospital's overall design
- **Government Logo**: Placeholder support with fallback display
- **Background Images**: Support for page-specific background images
- **Responsive Layout**: Works on desktop, tablet, and mobile devices
- **Glass-morphism Effects**: Modern card-based design with subtle transparency
- **Color Scheme**: 
  - Primary Green: #2E7D5A (Sri Lankan flag inspired)
  - Tropical Teal: #17a2b8
  - Professional whites and grays for content areas

### Navigation Flow
```
Patient Records → View Medical Records → Individual Record Details
                ↓
                Add Medical Record
                ↓
                Edit Medical Record
```

## Security Features

1. **Session Management**: Secure session validation on all pages
2. **Input Sanitization**: All user inputs are sanitized before database operations
3. **SQL Injection Prevention**: Prepared statements for all database queries
4. **XSS Prevention**: HTML special character encoding for all output
5. **Access Control**: Patient ID validation to ensure users can only access authorized records

## Validation Rules

### Client-Side Validation
- Visit date is required and cannot be in the future
- Chief complaint is required
- Time format validation for visit time
- Form change detection to warn about unsaved changes

### Server-Side Validation
- Visit date and chief complaint are mandatory
- Data type validation for all inputs
- Patient and record ownership verification
- Database constraint validation

## Integration Points

### With Patient Management
- Links from patient records page
- Patient information display on all medical record pages
- Automatic patient ID association

### With Hospital Staff Management
- Doctor selection from active doctors list
- Department selection from active departments list
- Historical doctor/department preservation

### With Activity Logging
- All medical record operations are logged
- User activity tracking for audit purposes

## File Structure
```
Hospital/
├── medical-record-add.php      # Create new medical records
├── medical-record-view.php     # View and search medical records
├── medical-record-edit.php     # Edit existing medical records
├── api/
│   └── get-medical-record.php  # API for record details
├── assets/css/
│   ├── style.css               # Main styling
│   └── forms.css               # Form-specific styling
└── config/
    └── database.php            # Database utilities
```

## Usage Instructions

### For Healthcare Professionals

1. **Adding a Medical Record**:
   - Navigate to Patient Records
   - Find the patient using search
   - Click "View Medical Records"
   - Click "Add Medical Record"
   - Fill in visit information, medical details, and notes
   - Click "Save Medical Record"

2. **Viewing Medical History**:
   - Access patient's medical records page
   - Use search filters to find specific records
   - Click on record cards to view summary
   - Click "View Details" button for full record view

3. **Updating Records**:
   - Find the record to update
   - Click the "Edit" button
   - Modify the necessary information
   - Click "Update Medical Record"

### Search and Filter Tips
- Use the text search to find records containing specific symptoms or diagnoses
- Filter by doctor to see records from specific healthcare providers
- Use date ranges to focus on records from specific time periods
- Combine filters for more precise results

## Maintenance Notes

### Regular Tasks
- Monitor database performance with growing medical records
- Review and archive old records as per hospital policy
- Update doctor and department lists as staff changes occur
- Backup medical records data regularly

### Performance Considerations
- Pagination limits records to 10 per page for optimal performance
- Database indexes on patient_id, visit_date, and doctor_name
- AJAX loading for record details to improve page responsiveness

## Future Enhancements

### Planned Features
1. **Medical Record Templates**: Pre-defined templates for common visit types
2. **Digital Signatures**: Electronic signature support for doctors
3. **File Attachments**: Support for medical images and documents
4. **Print Functionality**: Generate PDF reports of medical records
5. **Medical Alerts**: Automatic alerts for follow-up dates and critical conditions

### Integration Opportunities
1. **Laboratory System**: Direct integration with lab results
2. **Pharmacy System**: Electronic prescription management
3. **Appointment System**: Link medical records with scheduled appointments
4. **Billing System**: Connect treatments with billing records

## Troubleshooting

### Common Issues
1. **Missing Records**: Check patient ID parameter in URL
2. **Save Errors**: Verify required fields (visit date, chief complaint)
3. **Display Issues**: Clear browser cache and check CSS files
4. **Modal Not Opening**: Check JavaScript console for errors

### Error Messages
- "Visit date and chief complaint are required" - Fill in mandatory fields
- "Visit date cannot be in the future" - Use current or past date
- "Medical record not found" - Record may have been deleted or ID is incorrect
- "Failed to add/update medical record" - Database connection or constraint error

## Support
For technical support or feature requests, contact the development team at Dolphin Co & Solutions 2025 (Danussuthan).

---
*This documentation covers the Medical Records Management module of the Sri Lanka Government Base Hospital Management System.*
