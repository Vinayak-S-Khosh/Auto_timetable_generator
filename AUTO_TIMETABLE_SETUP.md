# Automatic Timetable Generation Setup

## 🚀 Quick Setup Instructions

### 1. Database Setup
Run the setup script to add the required database fields and tables:
```
http://localhost/college_timetable/php/setup_auto_timetable.php
```

### 2. How to Use the New Features

#### For Admin:
1. **Add Subjects with Periods**: When adding subjects, you can now specify:
   - Subject Type: Core or Complementary
   - Periods per Week: How many periods this subject needs (1-16)

#### For HOD:
1. **Assign Teachers to Subjects**:
   - Go to HOD Dashboard → "Assign Teachers"
   - Select semester and board
   - Assign teachers to each subject

2. **Generate Timetable Automatically**:
   - Go to "Add Timetable" page
   - Select semester and board
   - Click "Generate Timetable Automatically" button
   - The system will create a timetable respecting all constraints
   - You can still edit the generated timetable before saving

### 3. Features

#### Automatic Generation:
- ✅ Respects teacher availability
- ✅ No teacher conflicts (same teacher, same time)
- ✅ Max 4 periods per day per teacher
- ✅ Max 16 periods per week per teacher
- ✅ Core subjects get priority over complementary
- ✅ Distributes periods evenly across the week

#### Manual Override:
- ✅ HOD can edit generated timetable
- ✅ Real-time validation during editing
- ✅ Visual warnings for conflicts

### 4. Database Changes Made

#### Modified Tables:
- `subjects`: Added `periods_per_week` and `subject_type` fields

#### New Tables:
- `teacher_subject_assignments`: Links teachers to subjects for specific semesters

### 5. Files Added/Modified

#### New Files:
- `php/setup_auto_timetable.php` - Database setup
- `php/save_teacher_assignments.php` - Save teacher assignments
- `php/generate_timetable.php` - Timetable generation algorithm
- `hod/assign_teachers.php` - Teacher assignment interface
- `css/assign_teacher.css` - Styling for teacher assignment

#### Modified Files:
- `admin/add_subject.php` - Added new fields
- `admin/edit_subject.php` - Added new fields
- `admin/get_subject.php` - Added new fields
- `modals/manage_course_modals.php` - Updated forms
- `hod/add_regular_timetable.php` - Added generate button
- `hod/dashboard.php` - Added teacher assignment link

### 6. Usage Flow

1. **Admin** adds subjects with periods per week
2. **HOD** assigns teachers to subjects
3. **HOD** generates timetable automatically
4. **HOD** reviews and edits if needed
5. **HOD** saves the final timetable
6. **Students/Teachers** view the timetable as usual

### 7. Benefits

- ⚡ **Faster**: Generate timetables in seconds instead of hours
- 🎯 **Accurate**: No manual errors or conflicts
- 🔧 **Flexible**: Can still edit generated timetables
- 📊 **Smart**: Prioritizes core subjects and distributes evenly
- ✅ **Validated**: Real-time conflict detection

## 🎉 You're all set! The automatic timetable generation system is ready to use.
