<?php
include_once("../controllers/AttendanceController.php");

// Initialize response data
$data = [];

// Retrieve POST data
$classroomId = $_POST['classroomId'];
$studentId = $_POST['studentId'];
$date = $_POST['date'];
$status = $_POST['status'];

// Create an instance of the AttendanceController
$attendanceController = new AttendanceController();

// Check if all required fields are provided
if (!empty($classroomId) && !empty($studentId) && !empty($date) && !empty($status)) {
    // Call the attendance controller to record attendance
    $attendanceRecorded = $attendanceController->create($studentId, $classroomId, $date, $status);

    if ($attendanceRecorded) {
        $data['status'] = "attendance_success";
    } else {
        $data['status'] = "attendance_error"; // Handle error accordingly
    }
} else {
    $data['status'] = "input_error"; // Handle missing input
}

// Send JSON response
header('Content-Type: application/json');
echo json_encode($data);
?>
