<?php
    include_once("../layouts/navbar.php");
    include_once("../controllers/StudentController.php");
    include_once("../controllers/ClassRoomController.php");
    include_once("../controllers/AttendanceController.php");
    include_once("../controllers/TeacherController.php");

    if (!isset($_SESSION["username"])) {
        header("location:views/login.php");
    }

    $teacherId = $_SESSION['id'];

    $attendanceController = new StudentController();
    $students = $attendanceController->getAllStudentByTeacherId($teacherId);

    $attendanceController = new AttendanceController();
    $classrooms = $attendanceController->getClassroomsByTeacherId($teacherId);
?>

<div id="layoutSidenav">
    <?php include_once("../layouts/sidebar.php") ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid p-5">
                <!-- Card View -->
                <div class="row mt-4 justify-content-center align-items-center">
                    <div class="col-md-12">
                        <div class="row">
                            <?php foreach ($classrooms as $classroom) { ?>
                                <div class="col-md-4 mb-3">
                                    <div class="card h-100 shadow">
                                        <!-- Image for each classroom -->
                                        <img src="../images/classroomBanner.jpg" class="card-img-top" alt="Classroom Image">

                                        <div class="card-body">
                                            <!-- Badge for classroom type -->
                                            <span class="badge bg-black text-white"><?php echo $classroom['subjectName']; ?></span>

                                            <!-- Classroom name and details -->
                                            <h5 class="card-title mt-2"><?php echo $classroom['classroomName']; ?></h5>
                                            <p class="card-text">No. of Students: <?php echo $classroom['count']; ?></p>
                                        </div>

                                        <div class="card-footer bg-transparent border-0 text-right">
                                            <!-- Button to view attendance details -->
                                            <a href="classroom_attendances_detail.php?classroomid=<?php echo $classroom['classroom_id']; ?>&subjectid=<?php echo $classroom['subject_id']; ?>"
                                                class="btn btn-link text-primary">
                                                <i class="fa fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>

                <!-- If no classrooms found -->
                <?php if (empty($classrooms)) { ?>
                    <div class="position-relative">
                        <div class="position-absolute top-50 start-50 translate-middle-y">
                            <h3 class="text-info not-found">No Classrooms Found Yet.</h3>
                            <div class="d-flex justify-content-center mt-3">
                                <a href="../classrooms/create_classroom.php" class="btn btn-dark">Create Classroom</a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </main>

        <!-- Footer -->
        <?php include("../layouts/footer.php"); ?>
    </div>
</div>
