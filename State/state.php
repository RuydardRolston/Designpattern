<?php
// state.php

// Database connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "mydb";

$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get country_id from request (GET or POST)
$country_id = isset($_GET['country_id']) ? $_GET['country_id'] : null;

$sql = "SELECT id, name FROM states";
if ($country_id !== null) {
    $sql .= " WHERE country_id = ?";
}

$stmt = $conn->prepare($sql);

if ($country_id !== null) {
    $stmt->bind_param("i", $country_id);
}

$stmt->execute();
$result = $stmt->get_result();

$states = [];

while ($row = $result->fetch_assoc()) {
    $states[] = $row;
}

// Return JSON
header("Content-Type: application/json");
echo json_encode($states);

$conn->close();
?>
