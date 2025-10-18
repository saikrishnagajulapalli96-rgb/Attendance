<?php
// Get raw POST data
$data = file_get_contents("php://input");

// Decode JSON to verify
$students = json_decode($data, true);
if($students === null){
    http_response_code(400);
    echo "Invalid JSON data!";
    exit;
}

// Save as students.json in the same folder
file_put_contents('students.json', json_encode($students, JSON_PRETTY_PRINT));
echo "students.json saved successfully!";
?>
