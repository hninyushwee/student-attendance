<?php
include_once("../layouts/navbar.php");
include_once("../controllers/StudentController.php");
include_once("../controllers/ClassRoomController.php");
include_once("../controllers/AttendanceController.php");
include_once("../controllers/TeacherController.php");

if (!isset($_SESSION["username"])) {
    header("location:views/login.php");
    exit();
}

$email = $_SESSION['username'];
$teacherId = $_SESSION['id'];

$classroomId = $_GET['classroomid'];
$attendanceController = new AttendanceController();
$attendances = $attendanceController->getAllAttendancesByClassroomId($classroomId, $teacherId);
$students = (new StudentController())->getAllStudentByClassroomId($classroomId);
?>

<div id="layoutSidenav">
    <?php include_once("../layouts/sidebar.php"); ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid p-5">
                <div class="row mb-2">
                    <div class="col-md-6">
                        <a href="classroom_attendances.php" class="btn btn-dark">Classroom List</a>
                    </div>
                    <div class="col-md-6 text-end">
                        <h4 class="text-center mt-4 mb-4">Create Attendance</h4>
                    </div>
                </div>

                <div class="row container">
                    <div class="col-md-1"></div>
                    <div class="col-md-10 h-100">
                        <div class="card">
                            <div class="px-5 py-2">
                                <div class="row">
                                    <span class="text-danger error"></span> <!-- For general errors -->
                                </div>
                                <form action="" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="classroomId" id="classroomId"
                                        value="<?php echo htmlspecialchars($classroomId); ?>">

                                    <div class="row g-5">
                                        <div class="col-md-6">
                                            <label for="studentId" class="form-label">Student Name</label>
                                            <select name="studentId" id="studentId" class="form-select" >
                                                <option value="" selected disabled>Choose Student</option>
                                                <?php foreach ($students as $student): ?>
                                                    <option value="<?php echo htmlspecialchars($student['student_id']); ?>">
                                                        <?php echo htmlspecialchars($student['studentName']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <span class="text-danger student_error"></span>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="status" class="form-label">Status</label>
                                            <select name="status" id="status" class="form-select" >
                                                <option value="" selected disabled>Choose Status</option>
                                                <option value="present">Present</option>
                                                <option value="absent">Absent</option>
                                                <option value="late">Late</option>
                                                <option value="holiday">Holiday</option>
                                            </select>
                                            <span class="text-danger status_error"></span>
                                        </div>
                                    </div>

                                    <div class="row g-5 pt-3">
                                        <div class="col-md-6">
                                            <label for="date" class="form-label">Date</label>
                                            <input type="date" name="date" id="date" class="form-control" >
                                            <span class="text-danger date_error"></span>
                                        </div>
                                    </div>


                                    <div class="my-4 d-flex justify-content-center">
                                        <button type="submit"
                                            class="btn btn-dark btn-default px-3 create-attendance">Create
                                            Attendance</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-fluid p-5">
                <?php if (!empty($attendances)): ?>
                    <div class="row mb-2">
                        <?php if (isset($_GET['msg'])): ?>
                            <span class="alert alert-success">
                                <?php
                                switch ($_GET['msg']) {
                                    case "create_success":
                                        echo "New attendance is successfully created.";
                                        break;
                                    case "update_success":
                                        echo "Attendance is successfully updated.";
                                        break;
                                    case "delete_success":
                                        echo "Attendance is successfully deleted.";
                                        break;
                                    default:
                                        echo "Something went wrong.";
                                }
                                ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="row mt-4 justify-content-center align-items-center">
                        <div>
                            <table class="table table-striped table-bordered table-hover">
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
                                <tbody id="tbody">
                                    <?php
                                    $count = 1;
                                    foreach ($attendances as $attendance):
                                        ?>
                                        <tr id="<?php echo htmlspecialchars($attendance['attendance_id']); ?>"
                                            class="showTable">
                                            <td><?php echo $count++; ?></td>
                                            <td><?php echo htmlspecialchars($attendance['studentName']); ?></td>
                                            <td><?php echo htmlspecialchars($attendance['classroomName']); ?></td>
                                            <td><?php echo htmlspecialchars($attendance['date']); ?></td>
                                            <td><?php echo htmlspecialchars($attendance['status']); ?></td>
                                            <td>
                                                <a href="../students/student_details.php?id=<?php echo htmlspecialchars($attendance['student_id']); ?>"
                                                    class="btn btn-sm btn-info">
                                                    <i class='fa fa-eye'></i>
                                                </a>
                                                <a href="#" class="btn btn-sm btn-success edit-attendance"
                                                    data-bs-toggle="modal" data-bs-target="#editAttendanceModal"
                                                    data-id="<?php echo htmlspecialchars($attendance['attendance_id']); ?>"
                                                    data-student-name="<?php echo htmlspecialchars($attendance['studentName']); ?>"
                                                    data-student-id="<?php echo htmlspecialchars($attendance['student_id']); ?>"
                                                    data-status="<?php echo htmlspecialchars($attendance['status']); ?>"
                                                    data-date="<?php echo htmlspecialchars($attendance['date']); ?>">
                                                    <i class='fa fa-edit'></i>
                                                </a>
                                                <button class="btn btn-sm btn-danger btnDelete"
                                                    data-id="<?php echo htmlspecialchars($attendance['attendance_id']); ?>"
                                                    data-classroom-id="<?php echo htmlspecialchars($attendance['classroom_id']); ?>">
                                                    <i class='fa fa-trash'></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="position-relative">
                        <div class="position-absolute top-50 start-50 translate-middle-y">
                            <h3 class="text-info not-found">No Attendance Records Yet.</h3>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </main>
        <div class="mt-3">
            <a href="classroom_attendances.php" class="btn btn-dark">&laquo; Back</a>
        </div>
    </div>
</div>

<?php include("../layouts/footer.php"); ?>

<!-- Edit Attendance Modal -->
<div class="modal fade" id="editAttendanceModal" tabindex="-1" aria-labelledby="editAttendanceModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editAttendanceModalLabel">Edit Attendance</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editAttendanceForm" method="post" action="edit_attendance.php">
                    <input type="hidden" name="attendanceId" id="attendanceId">
                    <input type="hidden" name="classroomId" id="classroomIdModal"
                        value="<?php echo htmlspecialchars($classroomId); ?>">

                    <div class="mb-3">
                        <label for="studentNameModal" class="form-label">Student Name</label>
                        <input type="text" class="form-control" id="studentNameModal" name="studentName" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="statusModal" class="form-label">Status</label>
                        <select name="status" id="statusModal" class="form-select" >
                            <option value="" selected disabled>Choose Status</option>
                            <option value="present">Present</option>
                            <option value="absent">Absent</option>
                            <option value="late">Late</option>
                            <option value="holiday">Holiday</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="dateModal" class="form-label">Date</label>
                        <input type="date" class="form-control" id="dateModal" name="date" >
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for handling the edit modal -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editButtons = document.querySelectorAll('.edit-attendance');

        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                document.getElementById('attendanceId').value = this.getAttribute('data-id');
                document.getElementById('studentNameModal').value = this.getAttribute('data-student-name');
                document.getElementById('statusModal').value = this.getAttribute('data-status');
                document.getElementById('dateModal').value = this.getAttribute('data-date');
            });
        });
    });
</script>
