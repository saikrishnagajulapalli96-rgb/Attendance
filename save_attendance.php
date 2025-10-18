<?php
header("Content-Type: text/plain");
header("Access-Control-Allow-Origin: *");

$file = "attendance.json";

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(400);
    echo "Invalid data received";
    exit;
}

// Load existing file or create empty
if (file_exists($file)) {
    $attendance = json_decode(file_get_contents($file), true);
    if (!is_array($attendance)) $attendance = [];
} else {
    $attendance = [];
}

// Add new record
$attendance[] = $data;

// Save back to file
if (file_put_contents($file, json_encode($attendance, JSON_PRETTY_PRINT))) {
    echo "Attendance saved for Roll No " . $data["rollno"] . " (" . $data["status"] . ")";
} else {
    http_response_code(500);
    echo "Error saving data!";
}
?>
