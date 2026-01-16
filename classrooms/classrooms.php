<?php
    include_once("../layouts/navbar.php");
    include_once("../controllers/ClassRoomController.php");
    include_once("../controllers/SubjectController.php");
    if(!isset($_SESSION['id'])){
        header("location:../views/login.php");
    }else{
        $teacherId = $_SESSION['id'];
    }
    $classRoomController = new SubjectController();
    $subjects = $classRoomController->getAllSubject($teacherId);
    $classRoomController = new ClassRoomController();
    $results = $classRoomController->getAllClass($teacherId);
    $totals = $classRoomController->countClassroom($teacherId);

    $limit =10;
    $page = $_GET['page'] ?? 1;
    $start = ($page-1) * $limit;
    $count = $totals[0]['count'];
    $total_pages = ceil($count/$limit);
    $classrooms = array_slice($results,$start,$limit);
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
                <div class="px-5">
                    <?php
                    if(!empty($classrooms && is_array($classrooms))){
                    ?>
                        <h2 class="text-center pb-3">Classroom Details</h2>
                        <div class="row mb-2">

                            <?php if(isset($_GET['msg'])) {
                                $msg = $_GET['msg'];
                                if($msg == "create_success"){
                            ?>
                                <span class="alert alert-success">New classroom is successfully created.</span>
                            <?php
                                }else if($msg == "update_success"){
                            ?>
                                <span class="alert alert-success">Classroom is successfully updated.</span>
                            <?php
                                }else if($msg == "delete_success"){
                            ?>
                                <span class="alert alert-success">Classroom is successfully deleted.</span>
                            <?php
                                }else{
                            ?>
                                <span class="alert alert-success">Something went wrong.</span>
                            <?php
                            }}?>
                        </div>
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <a href="create_classroom.php" class="btn btn-dark">Create Classroom</a>
                            </div>
                            <div class="col-md-6">
                                <div class="row gy-2">
                                    <div class="col-md-6">
                                        <select name="subject" id="" class="form-select subject">
                                            <option value="" selected>All Subjects</option>
                                            <?php
                                                if(!empty($subjects) && is_array($subjects))
                                                    foreach($subjects as $subject){
                                                    ?>
                                                        <option value="<?= $subject['subject_id']?>"><?php echo $subject['subjectName'] ?></option>
                                                    <?php
                                                        }
                                                    ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row gx-2 gy-2">
                                            <div class="col-md-8">
                                                <input type="text" name="classroom_name" class="form-control" id="classroom-search" placeholder="Search Classroom">
                                            </div>
                                            <div class="col-md-4">
                                                <button class="btn btn-info classroom-search">Search</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4 justify-content-center align-items-center">
                            <div>
                                <table class="table table-striped table-bordered table-hover" id="classroom-table">
                                    <thead class="">
                                        <tr>
                                            <th>No</th>
                                            <th>Classroom Name</th>
                                            <th>Subject</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="tbody" aria-label="<?= $teacherId ?>" id="<?= $page ?>">
                                        <?php
                                            $no = 1;
                                            foreach($classrooms as $classroom){
                                        ?>
                                        <tr id="<?php echo $classroom['classroom_id'];?>" class="showTable" >
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo $classroom['classroomName'] ?></td>
                                            <td><?php echo $classroom['subjectName'] ?></td>
                                            <td class="text-center">
                                                <a href="edit_classroom.php?id=<?php echo $classroom['classroom_id']?>" class="btn btn-sm btn-outline-success"><i class='fa fa-edit'></i></a>
                                                <button class="btn btn-sm btn-outline-danger classroom-delete"><i class='fa fa-trash'></i></button>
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
                                    <a class="page-link" href="classrooms.php?page=<?php echo $prev;?>" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                                <?php
                                    for($i=1; $i <= $total_pages; $i++) {
                                ?>
                                    <li class="page-item <?php if($page==$i) echo 'active';?>"><a class="page-link" href="classrooms.php?page=<?php echo $i;?>"><?php echo $i ?></a></li>
                                <?php
                                    }
                                ?>
                                <li class="page-item">
                                    <a class="page-link" href="classrooms.php?page=<?php echo $next;?>" aria-label="Next">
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
                            <h3 class="text-info not-found">Any Classroom Is Not Yet. </h3>
                            <div class="d-flex justify-content-center mt-3">
                                <a href="create_classroom.php" class="btn btn-dark">Create Classroom</a>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </main>
<?php
    include("../layouts/footer.php");
?>
