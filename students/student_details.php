<?php
    include_once("../layouts/navbar.php");
    include_once("../controllers/StudentController.php");
    if(!isset($_SESSION['id'])){
        header("location:../views/login.php");
    }
    $id = $_GET['id'];
    $attendanceController = new StudentController();
    $student = $attendanceController->getStudentById($id);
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
                            <div class="px-5 py-4">
                                <h4 class="text-center">Student Information</h4>
                                <div class="row py-3 gx-5 justify-self-center align-items-center">
                                    <div class="col-md-4">
                                        <img src="../images/<?php echo $student['photo']?>" alt="image" class="rounded img-fluid">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <p>Roll No</p>
                                                <p>Name</p>
                                                <p>Email</p>
                                                <p>Phone</p>
                                                <p>Gender</p>
                                                <p>Classroom</p>
                                                <p>Address</p>
                                            </div>
                                            <div class="col-md-9">
                                                <p>: &nbsp; &nbsp; <?php echo $student['rollNo'] ?></p>
                                                <p>: &nbsp; &nbsp; <?php echo $student['studentName'] ?></p>
                                                <p>: &nbsp; &nbsp; <?php echo $student['email'] ?></p>
                                                <p>: &nbsp; &nbsp; <?php echo $student['phone'] ?></p>
                                                <p>: &nbsp; &nbsp; <?php echo $student['gender'] ?></p>
                                                <p>: &nbsp; &nbsp; <?php echo $student['classroomName'] ?></p>
                                                <p>: &nbsp; &nbsp; <?php echo $student['address'] ?></p>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-wrap justify-content-end">
                                            <a href="edit_student.php?id=<?php echo $student['student_id']?>" class="btn btn-outline-success mr-5"><i class='fa fa-edit'></i></a>
                                            <div class="p-2">
                                            </div>
                                            <button class="btn btn-outline-danger btnDelete"><i class='fa fa-trash'></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="students.php" class="btn btn-dark">&laquo; Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
<?php
    include("../layouts/footer.php");
?>

