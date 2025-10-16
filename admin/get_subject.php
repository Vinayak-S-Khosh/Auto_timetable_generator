<?php
require '../php/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT id, name FROM subjects WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    echo json_encode($result->fetch_assoc());
}
