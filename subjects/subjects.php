<?php
    include_once("../layouts/navbar.php");
    include_once("../controllers/SubjectController.php");
    if(!isset($_SESSION['id'])){
        header("location:../views/login.php");
    }else{
        $teacherId = $_SESSION['id'];
    }
    $subjectController = new SubjectController();
    $results = $subjectController->getAllSubject($teacherId);
    $totals = $subjectController->countSubject($teacherId);

    $limit =10;
    $page = $_GET['page'] ?? 1;
    $start = ($page-1) * $limit;
    $count = $totals[0]['count'];
    $total_pages = ceil($count/$limit);
    $subjects = array_slice($results,$start,$limit);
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
    // For edit
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $sub = $subjectController->getSubjectById($id);
        if(isset($_POST['update'])){
            if(!empty($_POST['subject_name'])){
                $subject_name = $_POST['subject_name'];
                $result = $subjectController->updateSubject($id,$subject_name);
                if($result){
                    header("location:subjects.php?msg=update_success");
                }
            }else{
                $error = "Please enter subject name.";
            }
        }
    }
?>
<div id="layoutSidenav">
    <?php include_once("../layouts/sidebar.php") ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid p-5">
                <div class="px-5">
                    <?php
                    if(!empty($subjects) && is_array($subjects)){
                    ?>
                        <h2 class="text-center pb-3">Subject Details</h2>
                        <div class="row mb-2">
                            <?php if(isset($_GET['msg'])) {
                                $msg = $_GET['msg'];
                                if($msg == "create_success"){
                            ?>
                                <span class="alert alert-success">New subject is successfully created.</span>
                            <?php
                                }else if($msg == "update_success"){
                            ?>
                                <span class="alert alert-success">Subject is successfully updated.</span>
                            <?php
                                }else if($msg == "delete_success"){
                            ?>
                                <span class="alert alert-success">Subject is successfully deleted.</span>
                            <?php
                                }else{
                            ?>
                                <span class="alert alert-success">Something went wrong.</span>
                            <?php
                            }}?>
                        </div>
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <a href="create_subject.php" class="btn btn-dark">Create Subject</a>
                            </div>
                            <div class="col-md-6">
                                <div class="row gy-2">
                                    <div class="col-md-9">
                                        <input type="text" name="subject_name" class="form-control" id="subject-search" placeholder="Search subject">
                                    </div>
                                    <div class="col-md-3">
                                        <button class="btn btn-info subject-search">Search</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4 justify-content-center align-items-center">
                            <div>
                                <table class="table table-striped table-bordered table-hover" id="subject-table">
                                    <thead class="">
                                        <tr>
                                            <th>No</th>
                                            <th class="col-6">Subject Name</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="tbody" aria-label="<?= $teacherId ?>" id="<?= $page ?>">
                                        <?php
                                            $no = 1;
                                            foreach($subjects as $subject){
                                        ?>
                                        <tr id="<?php echo $subject['subject_id'];?>" class="showTable" >
                                            <td><?php echo $no++; ?></td>
                                            <td class="col-6">
                                                <?php if(!isset($_GET['id']) || $subject['subject_id'] != $_GET['id']) {
                                                        echo $subject['subjectName'];
                                                        }else{
                                                ?>
                                                    <form method='post' class="col-9">
                                                        <div class="d-flex">
                                                            <input type="text" name="subject_name" id="" value="<?= $sub['subjectName']?>" class="form-control">
                                                            <div class="p-2">
                                                            </div>
                                                            <button class="btn btn-sm btn-dark" name="update">Update</button>
                                                        </div>
                                                        <?php
                                                            if(isset($error)){
                                                        ?>
                                                            <span class="text-danger"><?php echo $error ?></span>
                                                        <?php
                                                            }
                                                        ?>
                                                    </form>
                                                <?php } ?>
                                            </td>
                                            <td class="text-center">
                                                <a href="subjects.php?id=<?php echo $subject['subject_id']?>" class="btn btn-sm btn-outline-success"><i class='fa fa-edit'></i></a>
                                              <button class="btn btn-sm btn-outline-danger subject-delete"><i class='fa fa-trash'></i></button>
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
                                    <a class="page-link" href="subjects.php?page=<?php echo $prev;?>" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                                <?php
                                    for($i=1; $i <= $total_pages; $i++) {
                                ?>
                                    <li class="page-item <?php if($page==$i) echo 'active';?>"><a class="page-link" href="subjects.php?page=<?php echo $i;?>"><?php echo $i ?></a></li>
                                <?php
                                    }
                                ?>
                                <li class="page-item">
                                    <a class="page-link" href="subjects.php?page=<?php echo $next;?>" aria-label="Next">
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
                            <h3 class="text-info not-found">Any Subject Is Not Yet. </h3>
                            <div class="d-flex justify-content-center mt-3">
                                <a href="create_subject.php" class="btn btn-dark">Create Subject</a>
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
