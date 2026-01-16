<?php
session_start();
include_once("../controllers/AttendanceController.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $attendanceId = $_POST['attendanceId'];
   

    $attendanceController = new AttendanceController();
    $attendanceController->deleteAttendance($attendanceId);

    // Redirect back with a success message
    header("Location: classroom_attendances_detail.php?msg=delete_success&classroomid=" . $_POST['classroomId']);
}
?>