<?php
// Database setup for automatic timetable generation
require 'db.php';

// Add new fields to subjects table
$alter_subjects = "
ALTER TABLE subjects 
ADD COLUMN periods_per_week INT DEFAULT 4,
ADD COLUMN subject_type ENUM('core', 'complementary') DEFAULT 'core'
";

if ($conn->query($alter_subjects)) {
    echo "✅ Added periods_per_week and subject_type to subjects table<br>";
} else {
    echo "❌ Error adding fields to subjects table: " . $conn->error . "<br>";
}

// Create teacher_subject_assignments table
$create_assignments = "
CREATE TABLE IF NOT EXISTS teacher_subject_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    subject_id INT NOT NULL,
    department VARCHAR(100) NOT NULL,
    semester VARCHAR(50) NOT NULL,
    board VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    UNIQUE KEY unique_assignment (teacher_id, subject_id, department, semester, board)
)";

if ($conn->query($create_assignments)) {
    echo "✅ Created teacher_subject_assignments table<br>";
} else {
    echo "❌ Error creating teacher_subject_assignments table: " . $conn->error . "<br>";
}

echo "<br>🎉 Database setup completed! You can now use automatic timetable generation.";
?>
