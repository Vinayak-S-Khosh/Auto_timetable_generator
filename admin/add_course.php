<?php
require '../php/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $course_name = trim($_POST["course_name"]);

    if ($course_name === "") {
        echo "empty";
        exit;
    }

    // Check if the course already exists by checking if any subjects exist under this department
    $check_query = "SELECT 1 FROM subjects WHERE department = ? LIMIT 1";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("s", $course_name);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "exists";
    } else {
        // No need to insert a dummy subject anymore.
        // The course will show up once a semester or subject is added.
        echo "success";
    }
    log_activity($_SESSION['user_id'], "Added course: $course_name");
    $stmt->close();
}
