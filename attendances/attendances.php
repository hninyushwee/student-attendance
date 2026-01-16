<?php
    // Include layout files
    include_once("../layouts/navbar.php");
    // Include necessary controllers
    include_once("../controllers/StudentController.php");
    include_once("../controllers/ClassRoomController.php");
    include_once("../controllers/AttendanceController.php");
    include_once("../controllers/TeacherController.php");

    // Get teacher data based on logged-in user's email

    // Start session only if not already started
    if(!isset($_SESSION['username'])){
        header("location:../views/login.php");
    }else{
        $teacherId = $_SESSION['id'];
        $email = $_SESSION['username'];
    }

    // Fetch all relevant student and attendance data
    $attendanceController = new StudentController();
    $students = $attendanceController->getAllStudentByTeacherId($teacherId);

    $attendanceController = new AttendanceController();
    $attendances = $attendanceController->getAllAttendancesByTeacherId($teacherId);
    $totals = $attendanceController->countAttendance();
    $classrooms = $attendanceController->getClassroomsByTeacherId($teacherId);

    // Handle classroom filtering
    if (isset($_GET['classroom'])) {
        $selectedClassroom = $_GET['classroom'];
        $attendances = $attendanceController->getAttendanceByClassroom($teacherId, $selectedClassroom);
    }


?>

<div id="layoutSidenav">
    <?php include_once("../layouts/sidebar.php"); ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid p-5">
                <?php if (!empty($students)) { ?>
                <!-- Classroom Filter Form -->
                <form action="attendances.php" method="GET" class="row mb-4 align-items-center">
                    <!-- Classroom Dropdown -->
                    <div class="col-md-4">
                        <select name="classroom" class="form-control classroom_search" id="classroom_search">
                            <option value="">Select Classroom</option>
                            <?php foreach ($classrooms as $classroom) { ?>
                                <option value="<?php echo $classroom['classroomName']; ?>"
                                    <?php echo (isset($selectedClassroom) && $selectedClassroom == $classroom['classroomName']) ? 'selected' : ''; ?>>
                                    <?php echo $classroom['classroomName'] . " (" . $classroom['subjectName'] . ")"; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <!-- Control Buttons -->
                    <div class="col-md-6 d-flex justify-content-end">
                        <a href="attendances.php" class="btn btn-dark me-2">All Attendance</a>
                        <a href="classroom_attendances.php" class="btn btn-dark">Classroom List</a>
                    </div>
                </form>

                <!-- Attendance Table -->
                <div class="row mt-4 justify-content-center align-items-center">
                    <div>
                        <table id="example" class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Student Name</th>
                                    <th>Classroom Name</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="tbody" aria-label="<?= $teacherId ?>" id="<?= $page ?>">
                                <?php $count = 1;
                                foreach ($attendances as $attendance) { ?>
                                    <tr id="<?php echo $attendance['attendance_id']; ?>" class="showTable">
                                        <td><?php echo $count++; ?></td>
                                        <td><?php echo $attendance['studentName']; ?></td>
                                        <td><?php echo $attendance['classroomName']; ?></td>
                                        <td><?php echo $attendance['date']; ?></td>
                                        <td><?php echo $attendance['status']; ?></td>
                                        <td>
                                            <a href="../students/student_details.php?id=<?php echo $attendance['student_id']; ?>" class="btn btn-sm btn-info">
                                                <i class='fa fa-eye'></i>
                                            </a>
                                            <a href="edit_attendance.php?id=<?php echo $attendance['attendance_id']; ?>" class="btn btn-sm btn-success">
                                                <i class='fa fa-edit'></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger btnDelete">
                                                <i class='fa fa-trash'></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php } else { ?>
                    <!-- No Attendance Records Found -->
                    <div>
                        <div class="position-absolute top-50 start-50 translate-middle-y">
                            <h3 class="text-info not-found">No Attendance Records Found.</h3>
                            <div class="d-flex justify-content-center mt-3">
                                <a href="create_attendances_form.php" class="btn btn-dark">Create Attendance</a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </main>
        <!-- Footer -->
        <?php include("../layouts/footer.php"); ?>
