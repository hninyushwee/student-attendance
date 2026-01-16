<?php
    include_once("../layouts/navbar.php");
    include_once("../controllers/StudentController.php");
    include_once("../controllers/ClassRoomController.php");
    if(!isset($_SESSION['id'])){
        header("location:../views/login.php");
    }else{
        $teacherId = $_SESSION['id'];
    }
    $classRoomController = new ClassRoomController();
    $classes = $classRoomController->getAllClass($teacherId);
    $attendanceController = new StudentController();
    $totals = $attendanceController->countStudent($teacherId);
    $results = $attendanceController->getAllStudent($teacherId);

    $limit = 10;
    $page = isset($_GET['page'])? $_GET['page'] : 1;
    $start = ($page-1) * $limit;
    $count = $totals[0]['count'];
    $total_pages = ceil($count/$limit);
    $students = array_slice($results,$start,$limit);
    if($page < $total_pages){
        $next = $page+1;
    }else{
        $next = $total_pages;
    }
    if($page > $total_pages){
        $prev = $page - 1;
    }else{
        $prev = 1;
    }
?>
<div id="layoutSidenav">
    <?php include_once("../layouts/sidebar.php") ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid p-5">
                <?php
                    if(!empty($students)){
                ?>
                <h2 class="text-center pb-3">Student's Information</h2>
                    <div class="row mb-2">
                        <?php if(isset($_GET['msg'])) {
                            $msg = $_GET['msg'];
                            if($msg == "create_success"){
                        ?>
                            <span class="alert alert-success">New Student is successfully created.</span>
                        <?php
                            }else if($msg == "update_success"){
                        ?>
                            <span class="alert alert-success">Student is successfully updated.</span>
                        <?php
                            }else if($msg == "delete_success"){
                        ?>
                            <span class="alert alert-success">Student is successfully deleted.</span>
                        <?php
                            }else{
                        ?>
                            <span class="alert alert-success">Something went wrong.</span>
                        <?php
                        }}?>
                    </div>
                    <div class="row gy-2">
                        <div class="col-md-4">
                            <a href="create_students_form.php" class="btn btn-dark">Create Student</a>
                        </div>
                        <div class="col-md-8">
                            <div class="row gy-2">
                                <div class="col-md-3">
                                    <select name="classroom" id="" class="form-select classroom">
                                        <option value="" selected>All Classroom</option>
                                        <?php
                                                foreach($classes as $class){
                                                ?>
                                                    <option value="<?php echo $class['classroom_id']?>"><?php echo $class['classroomName'] ." - ". $class['subjectName'] ?></option>
                                                <?php
                                                    }
                                                ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="gender" id="gender" class="form-select gender">
                                        <option value="">All gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <div class="row gx-2 gy-2">
                                        <div class="col-md-8">
                                            <input type="text" name="name" class="form-control search" placeholder="Search Student's Name">
                                        </div>
                                        <div class="col-md-4">
                                            <button class="btn btn-info btnSearch">Search</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4 justify-content-center align-items-center">
                        <div>
                            <table class="table table-striped table-bordered table-hover" id="student-table">
                                <thead class="">
                                    <tr>
                                        <th>No</th>
                                        <th class="col-1">Photo</th>
                                        <th>Roll No</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Gender</th>
                                        <th>Class Room</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="tbody" aria-label="<?= $teacherId ?>" id="<?= $page ?>">
                                    <?php
                                        $no = 1;
                                        foreach($students as $student){
                                    ?>
                                    <tr id="<?php echo $student['student_id'];?>" class="showTable" >
                                        <td><?php echo $no++; ?></td>
                                        <td class="col-1">
                                            <img src="../images/<?php echo $student['photo']?>" alt="image" class="img-fluid rounded mx-auto d-block">
                                        </td>
                                        <td><?php echo $student['rollNo'] ?></td>
                                        <td><?php echo $student['studentName'] ?></td>
                                        <td><?php echo $student['email'] ?></td>
                                        <td><?php echo $student['phone'] ?></td>
                                        <td><?php echo $student['gender'] ?></td>
                                        <td><?php echo $student['classroomName']. " - ". $student['subjectName'] ?></td>
                                        <td>
                                            <a href="student_details.php?id=<?php echo $student['student_id']?>" class="btn btn-sm btn-info">
                                                <i class='fa fa-eye'></i>
                                            </a>
                                            <a href="edit_student.php?id=<?php echo $student['student_id']?>" class="btn btn-sm btn-success"><i class='fa fa-edit'></i></a>
                                            <button class="btn btn-sm btn-danger btnDelete"><i class='fa fa-trash'></i></button>
                                        </td>
                                    </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <nav aria-label="Page navigation example" id="pagination">
                        <ul class="pagination justify-content-end">
                            <li class="page-item">
                                <a class="page-link" href="students.php?page=<?php echo $prev;?>" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                            <?php
                                for($i=1; $i <= $total_pages; $i++) {
                            ?>
                                <li class="page-item <?php if($page==$i) echo 'active';?>"><a class="page-link" href="students.php?page=<?php echo $i;?>"><?php echo $i ?></a></li>
                            <?php
                                }
                            ?>
                            <li class="page-item">
                                <a class="page-link" href="students.php?page=<?php echo $next;?>" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                <?php
                    }else{
                ?>
                <div>
                    <div class="position-absolute top-50 start-50 translate-middle-y">
                        <h3 class="text-info not-found">Any Student Is Not Yet. </h3>
                        <div class="d-flex justify-content-center mt-3">
                            <a href="create_students_form.php" class="btn btn-dark">Create Student</a>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </main>
<?php
    include("../layouts/footer.php");
?>

