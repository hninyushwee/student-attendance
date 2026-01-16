<?php
    session_start();
    if(!isset($_SESSION["username"])){
        header("location:views/login.php");
        exit();
    }

    include_once("../controllers/StudentController.php");
    include_once "../controllers/TeacherController.php";

    $email = $_SESSION['username'];

    $teacherController = new TeacherController();
    $teacher = $teacherController->getTeacherByEmail($email);
    $teacherId = $teacher['teacher_id'];

    $classroomId = $_GET['classroomId'];

    $studentController = new StudentController();
    $students = $studentController->getAllStudentByTeacherId($teacherId);

    include_once("../layouts/navbar.php");
?>
<div id="layoutSidenav">
    <?php include_once("../layouts/sidebar.php") ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid p-5">
                <div class="row container">
                    <div class="col-md-1"></div>
                    <div class="col-md-10 h-100">
                        <div class="card">
                            <div class="px-5 py-2">
                                <h4 class="text-center mt-4 mb-4">Create Attendance</h4>
                                <form id="createAttendanceForm" action="create_attendance.php" method="post" enctype="multipart/form-data">
                                   <div class="row g-5">
                                        <div class="col-md-6">
                                            <label for="studentName" class="form-label">Student Name</label>
                                            <select name="studentId" id="studentId" class="form-select">
                                                <option value="" selected disabled>Choose Student</option>
                                                <?php foreach($students as $student): ?>
                                                    <option value="<?php echo $student['student_id'] ?>">
                                                        <?php echo $student['studentName'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <span class="text-danger classroom_error"></span>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="status" class="form-label">Status</label>
                                            <select name="status" id="status" class="form-select">
                                                <option value="" selected disabled>Choose Status</option>
                                                <option value="present">Present</option>
                                                <option value="absent">Absent</option>
                                                <option value="late">Late</option>
                                                <option value="holiday">Holiday</option>
                                            </select>
                                            <span class="text-danger classroom_error"></span>
                                        </div>
                                    </div>

                                    <input type="hidden" name="classroomId" value="<?php echo $classroomId; ?>">

                                    <div class="my-4 d-flex justify-content-center">
                                        <button type="submit" class="btn btn-dark btn-default px-3 create">Create</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="students.php" class="btn btn-dark">&laquo; Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
<?php include("../layouts/footer.php"); ?>
