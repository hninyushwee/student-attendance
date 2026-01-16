<?php
    include_once("../layouts/navbar.php");
    include_once("../controllers/ClassRoomController.php");

    if(!isset($_SESSION['id'])){
        header("location:../views/login.php");
    }else{
        $teacherId = $_SESSION['id'];
    }
    $classRoomController = new ClassRoomController();
    $classes = $classRoomController->getAllClass($teacherId);
var_dump(empty($classes));
?>
<div id="layoutSidenav">
    <?php include_once("../layouts/sidebar.php") ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid p-5">
                <div class="row container">
                    <div class="col-md-1"></div>
                    <div class="col-md-10 h-100">
                        <div class="row px-2">
                        <?php if(empty($classes)) {?>
                            <span class="alert alert-warning">Firstly, You must create classroom.</span>
                        <?php }?>
                        </div>
                        <div class="card">
                            <div class="px-5 py-2">
                                <h4 class="text-center mt-4 mb-4">Create New Student</h4>
                                <div class="row error">
                                </div>
                                <form action="" method="post" enctype="multipart/form-data">
                                    <div class="row g-5">
                                        <div>
                                            <input type="text" name="teacher_id" id="teacher_id" value="<?= $teacherId?>" hidden>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="roll_no" class="form-label">Roll No.</label>
                                            <input type="text" name="roll_no" id="roll_no" class="form-control" placeholder="enter student roll no.">
                                            <span class="text-danger roll_no_error"></span>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="name" class="form-label">Name</label>
                                            <input type="text" name="name" id="name" class="form-control" placeholder="enter student name">
                                            <span class="text-danger name_error"></span>
                                        </div>

                                    </div>
                                    <div class="row g-5 pt-3">
                                        <div class="col-md-6">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" name="email" id="email" class="form-control" placeholder="enter student email">
                                            <span class="text-danger email_error"></span>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="phone" class="form-label">Phone</label>
                                            <input type="text" name="phone" id="phone" class="form-control" placeholder="enter student phone">
                                            <span class="text-danger phone_error"></span>
                                        </div>
                                    </div>
                                    <div class="row g-5 pt-3">
                                        <div class="col-md-6">
                                            <label for="gender" label="form-label">Choose Gender</label>
                                            <div class="form-check mt-2">
                                                <input type="radio" name="gender" id="gender" class="form-check-input" value="Male" checked >
                                                <label for="gender" class="form-check-label">Male</label>
                                            </div>
                                            <div class="form-check">
                                                <input type="radio" name="gender" id="gender" class="form-check-input" value="Female">
                                                <label for="gender" class="form-check-label">Female</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="classroom" class="form-label">Classroom</label>
                                            <select name="classroom" id="student-classroom" class="form-select">
                                                <option value="" selected disabled>Choose classroom</option>
                                                <?php
                                                    foreach($classes as $class){
                                                ?>
                                                    <option value="<?php echo $class['classroom_id']?>"><?php echo $class['classroomName']. " - ". $class['subjectName'] ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                            <span class="text-danger classroom_error"></span>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <label for="photo" class="form-label">Choose Photo</label>
                                        <div class="px-2.5">
                                            <input type="file" name="photo" id="photo" class="form-control">
                                        </div>
                                        <span class="text-danger image_error"></span>
                                    </div>
                                    <div class="mt-3">
                                        <label for="address" class="form-label">Address</label>
                                        <textarea name="address" id="address" class="form-control"></textarea>
                                        <span class="text-danger address_error"></span>
                                    </div>
                                    <div class="my-4 d-flex justify-content-center">
                                        <button class="btn btn-dark btn-default px-3 create">Create</button>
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
<?php
    include("../layouts/footer.php");
?>
