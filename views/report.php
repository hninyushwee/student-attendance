<?php

include_once("../layouts/navbar.php");
include_once("../controllers/ClassroomController.php");
include_once("../controllers/AttendanceController.php");

if(!isset($_SESSION['id'])){
    header("location:login.php");
}else{
    $teacherId = $_SESSION['id'];
}

$classroomController = new ClassroomController();
$attendanceController = new AttendanceController();
$classes = $classroomController->getAllClass($teacherId);

if(isset($_GET['class_id'])){
    $class_id = $_GET['class_id'] ;
}else if(!empty($classes[0][0])){
    $class_id = $classes[0][0];
}else{
    $class_id = "";
}
$month = $_GET['month'] ?? date("Y-m") ;

$results = $attendanceController->getAttendanceByMonthly($class_id);
$new_month = date("m",strtotime($month));
$year = date("Y",strtotime($month));
$monthLastDay = cal_days_in_month(CAL_GREGORIAN,$new_month,$year);
?>
<div id="layoutSidenav">
    <?php include_once("../layouts/sidebar.php") ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h2 class="mt-4 text-center mb-4">Monthly Attendance Reports</h2>
                <div class="card shadow p-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div>
                                    <label for="classroom" class="form-label">Classroom</label>
                                    <select name="classroom" id="report-classroom" class="form-select">
                                        <?php foreach($classes as $class) {
                                        ?>
                                            <option value="<?= $class['classroom_id'];?>" <?php if($class['classroom_id'] == $class_id) echo "selected" ?>><?= $class['classroomName'] ?> - <?= $class['subjectName'] ?></option>
                                        <?php
                                        }?>
                                    </select>
                                </div>
                                <div>
                                    <label for="month" class="form-label">Month</label>
                                    <input type="month" id="month" class="form-control" value="<?php echo $month ?>">
                                </div>
                            </div>
                            <div class="col-md-6 px-5 py-2 mt-2">
                                <fieldset>
                                    <legend class="h6"><strong>Legend:</strong></legend>
                                    <div class="ps-4">
                                        <div><span class="text-success fw-bold">P</span> <span class="ms-1">= Present</span></div>
                                        <div><span class="text-warning fw-bold">L</span> <span class="ms-1">= Late</span></div>
                                        <div><span class="text-danger fw-bold">A</span> <span class="ms-1">= Absent</span></div>
                                        <div><span class="text-primary fw-bold">H</span> <span class="ms-1">= Holiday</span></div>
                                    </div>
                                </fieldset>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Download repot -->
                <div class="row">
                    <div class="col-md-10">

                    </div>
                    <div class="col-md-2 mt-4">
                        <a href="export.php?class_id=<?= $class_id?>&month=<?= $month ?>" class="btn btn-success">Download Report</a>
                    </div>
                </div>
                <div class="card shadow mt-4">
                    <div class="p-2 bg-secondary text-light fw-bolder text-center"><?php echo date("F", strtotime($month)) ?></div>
                    <div class="table-responsive position-relative">
                        <table class="table table-bordered" id="report-table">
                            <thead>
                                <tr class="bg-secondary bg-opacity-75">
                                    <th class="bg-transparent text-center text-white">Students</th>
                                    <?php
                                        for($i=1; $i <= $monthLastDay; $i++){
                                    ?>
                                    <th class="bg-light text-center"><?php echo $i; ?></th>
                                    <?php
                                        }
                                    ?>
                                    <th class="bg-secondary text-white text-center position-sticky">TP</th>
                                    <th class="bg-secondary text-white text-center position-sticky">TL</th>
                                    <th class="bg-secondary text-white text-center position-sticky">TA</th>
                                    <th class="bg-secondary text-white text-center position-sticky">TH</th>
                                    <th class="bg-secondary text-white text-center position-sticky end-0">Roll Call (%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($results)){
                                    foreach ($results as $row) {
                                        // Initialize attendance counters
                                        $tp = $tl = $ta = $th = 0;

                                        // Calculate attendance counts for each day
                                        foreach (range(1, $monthLastDay) as $i) {
                                            $day = str_pad($i, 2, '0', STR_PAD_LEFT);
                                            $status = $row['attendance'][$month . "-" . $day] ?? '';
                                            switch ($status) {
                                                case 'present':
                                                    $tp++;
                                                    break;
                                                case 'late':
                                                    $tl++;
                                                    break;
                                                case 'absent':
                                                    $ta++;
                                                    break;
                                                case 'holiday':
                                                    $th++;
                                                    break;
                                            }
                                        }

                                        // Calculate roll call percentage
                                        $totalDays = $tp + $tl + $ta;
                                        $rollCall = $totalDays > 0 ? (($tp + $tl) / $totalDays) * 100 : 0;

                                        // Determine row class based on roll call percentage
                                        $rowClass = '';
                                        if ($rollCall == 100) {
                                            $rowClass = 'table-success'; // Green for 100%
                                        } elseif ($rollCall < 70) {
                                            $rowClass = 'table-danger'; // Red for below 70%
                                        } else{
                                            $rowClass = 'table-warning'; // Red for below 70%
                                        }
                                ?>
                                <tr class="<?php echo $rowClass; ?>">
                                    <td class="bg-light"><?php echo $row['studentName'] ?></td>
                                    <?php foreach (range(1, $monthLastDay) as $i) {
                                        $day = str_pad($i, 2, '0', STR_PAD_LEFT);
                                        $status = $row['attendance'][$month . "-" . $day] ?? '';
                                        echo "<td class='text-center px-2 py-1 text-dark-emphasis'>";
                                        switch ($status) {
                                            case 'present':
                                                echo "<span class='text-success fw-bold'>P</span>";
                                                break;
                                            case 'late':
                                                echo "<span class='text-warning fw-bold'>L</span>";
                                                break;
                                            case 'absent':
                                                echo "<span class='text-danger fw-bold'>A</span>";
                                                break;
                                            case 'holiday':
                                                echo "<span class='text-secondary fw-bold'>H</span>";
                                                break;
                                        }
                                        echo "</td>";
                                    } ?>
                                    <th class="bg-light position-sticky"><?php echo $tp; ?></th>
                                    <th class="bg-light position-sticky"><?php echo $tl; ?></th>
                                    <th class="bg-light position-sticky"><?php echo $ta; ?></th>
                                    <th class="bg-light position-sticky"><?php echo $th; ?></th>
                                    <th class="bg-light position-sticky end-0">
                                        <?php echo number_format($rollCall, 2) . '%'; ?>
                                    </th>
                                </tr>
                                <?php }

                                }else{
                                ?>
                                    <tr>
                                        <td colspan="<?= $monthLastDay + 5 ?>" class="py-4 text-center text-danger h4 not-found">Any Student is not yet</td>
                                    </tr>
                                <?php
                                } ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
<?php
    include("../layouts/footer.php");
?>
