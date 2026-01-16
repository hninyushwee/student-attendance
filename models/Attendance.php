<?php
include_once "../includes/Database.php";

class Attendance {
    public $con;

    public function __construct() {
        $this->con = Database::connect();
        $this->con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function getAllAttendances() {
        if ($this->con) {
            $sql = "SELECT attendances.*, classrooms.classroomName, classrooms.classroom_id, students.studentName
                    FROM attendances
                    JOIN classrooms ON attendances.classroom_id = classrooms.classroom_id
                    JOIN students ON students.student_id = attendances.student_id
                    WHERE attendances.deleted_at IS NULL
                    ORDER BY student_id DESC";
            $statement = $this->con->prepare($sql);
            $result = $statement->execute();
            if ($result) {
                return $statement->fetchAll(PDO::FETCH_ASSOC); // Fetch as associative array
            } else {
                return null;
            }
        } else {
            return null;
        }
    }

    public function getAllAttendancesByTeacherId($teacherId) {
        if ($this->con) {
            // Prepare the SQL query to fetch attendances based on the teacherId
            $sql = "SELECT attendances.*, students.studentName,students.teacher_id, classrooms.classroomName
                    FROM attendances
                    JOIN classrooms ON attendances.classroom_id = classrooms.classroom_id
                    JOIN students ON attendances.student_id = students.student_id
                    WHERE students.teacher_id = :teacherId
                    AND attendances.deleted_at IS NULL
                    ORDER BY classrooms.classroomName DESC";

            $statement = $this->con->prepare($sql);
            $statement->bindParam(':teacherId', $teacherId, PDO::PARAM_INT); // Bind teacherId to the query
            $result = $statement->execute();

            if ($result) {
                return $statement->fetchAll(PDO::FETCH_ASSOC); // Fetch as associative array
            } else {
                return null;
            }
        } else {
            return null;
        }
    }

    public function getAllAttendancesByClassroomId($classroomId,$teacherId) {
        if ($this->con) {
            // Prepare the SQL query to fetch attendances based on the teacherId
            $sql = "SELECT attendances.*, students.studentName,students.teacher_id, classrooms.classroomName
                    FROM attendances
                    JOIN classrooms ON attendances.classroom_id = classrooms.classroom_id
                    JOIN students ON attendances.student_id = students.student_id
                    WHERE students.teacher_id = :teacherId
                    AND attendances.classroom_id= :classroomId
                    AND attendances.deleted_at IS NULL
                    ORDER BY classrooms.classroomName DESC";

            $statement = $this->con->prepare($sql);
            $statement->bindParam(':teacherId', $teacherId, PDO::PARAM_INT); // Bind teacherId to the query
            $statement->bindParam(':classroomId', $classroomId, PDO::PARAM_INT); // Bind classroomId to the query
            $result = $statement->execute();

            if ($result) {
                return $statement->fetchAll(PDO::FETCH_ASSOC); // Fetch as associative array
            } else {
                return null;
            }
        } else {
            return null;
        }
    }

    public function getClassRoomNameAndSubjectByTeacherId($teacherId) {
        if ($this->con) {
            // Prepare the SQL query to fetch classroom and subject names based on the teacherId
            $sql = "SELECT COUNT(classrooms.classroomName) AS count,
                           classrooms.classroom_id,
                           classrooms.classroomName,
                           subjects.subject_id,
                           subjects.subjectName
                    FROM attendances
                    JOIN classrooms ON attendances.classroom_id = classrooms.classroom_id
                    JOIN students ON attendances.student_id = students.student_id
                    JOIN subjects ON classrooms.subject_id = subjects.subject_id
                    WHERE students.teacher_id = :teacherId
                    GROUP BY classrooms.classroom_id,
                             classrooms.classroomName,
                             subjects.subject_id,
                             subjects.subjectName
                    ORDER BY classrooms.classroomName,
                             subjects.subjectName";

            $statement = $this->con->prepare($sql);
            $statement->bindParam(':teacherId', $teacherId, PDO::PARAM_INT); // Bind teacherId to the query
            $result = $statement->execute();

            if ($result) {
                return $statement->fetchAll(PDO::FETCH_ASSOC); // Fetch as associative array
            } else {
                return null; // Return null if the query fails
            }
        } else {
            return null; // Return null if there's no connection
        }
    }



    public function count() {
        if ($this->con) {
            $sql = "SELECT COUNT(attendance_id) AS count FROM attendances WHERE deleted_at IS NULL";
            $statement = $this->con->prepare($sql);
            $result = $statement->execute();
            if ($result) {
                return $statement->fetch(PDO::FETCH_ASSOC); // Fetch as associative array
            } else {
                return null;
            }
        } else {
            return null;
        }
    }

    public function insert($studentId, $classroomId, $date, $status) {
        if ($this->con) {
            $sql = "INSERT INTO attendances (student_id, classroom_id, date, status)
                    VALUES (:studentId, :classroomId, :date, :status)";
            $statement = $this->con->prepare($sql);
            $statement->bindParam(":studentId", $studentId);
            $statement->bindParam(":classroomId", $classroomId);
            $statement->bindParam(":date", $date);
            $statement->bindParam(":status", $status);
            return $statement->execute(); // Return the result directly
        } else {
            return null;
        }
    }

    public function getAttendanceById($id) {
        if ($this->con) {
            $sql = "SELECT *, classroomName, studentName
                    FROM attendances
                    JOIN classrooms ON attendances.classroom_id = classrooms.classroom_id
                    JOIN students ON attendances.student_id = students.student_id
                    WHERE attendance_id = :id";
            $statement = $this->con->prepare($sql);
            $statement->bindParam(":id", $id);
            $result = $statement->execute();
            if ($result) {
                return $statement->fetch(PDO::FETCH_ASSOC); // Fetch as associative array
            } else {
                return null;
            }
        } else {
            return null;
        }
    }

    public function update($id,$date, $status) {
        if ($this->con) {
            $sql = "UPDATE attendances
                    SET date = :date, status = :status
                    WHERE attendance_id = :id";
            $statement = $this->con->prepare($sql);
            $statement->bindParam(":id", $id);
            $statement->bindParam(":date", $date);
            $statement->bindParam(":status", $status);
            return $statement->execute(); // Return the result directly
        } else {
            return null;
        }
    }

    public function delete($id) {
        if ($this->con) {
            $today = new DateTime();
            $date = $today->format("Y-m-d H:i:s");
            $sql = "UPDATE attendances SET deleted_at = :date WHERE attendance_id = :id";
            $statement = $this->con->prepare($sql);
            $statement->bindParam(":date", $date);
            $statement->bindParam(":id", $id);
            return $statement->execute(); // Return the result directly
        } else {
             return null;
        }
    }

    // Fuzzy search
    public function search($data) {
        if ($this->con) {
            $sql = "SELECT *, classroomName, studentName
                    FROM attendances
                    JOIN classrooms ON attendances.classroom_id = classrooms.classroom_id
                    JOIN students ON attendances.student_id = students.student_id
                    WHERE (studentName LIKE :data
                    OR students.classroom_id LIKE :data
                    OR classroomName LIKE :data
                    OR date LIKE :data
                    OR status LIKE :data)
                    AND attendances.deleted_at IS NULL
                    ORDER BY student_id DESC";
            $statement = $this->con->prepare($sql);
            $search_data = "%" . $data . "%";
            $statement->bindParam(":data", $search_data);
            $result = $statement->execute();
            if ($result) {
                return $statement->fetchAll(PDO::FETCH_ASSOC); // Fetch as associative array
            } else {
                return null;
            }
        } else {
            return null;
        }
    }

    public function searchCount($data) {
        if ($this->con) {
            $sql = "SELECT COUNT(attendance_id) AS count
                    FROM attendances
                    JOIN classrooms ON attendances.classroom_id = classrooms.classroom_id
                    JOIN students ON attendances.student_id = students.student_id
                    WHERE (studentName LIKE :data
                    OR students.classroom_id LIKE :data
                    OR classroomName LIKE :data
                    OR date LIKE :data
                    OR status LIKE :data)
                    AND deleted_at IS NULL";
            $statement = $this->con->prepare($sql);
            $search_data = "%" . $data . "%";
            $statement->bindParam(":data", $search_data);
            $result = $statement->execute();
            if ($result) {
                return $statement->fetch(PDO::FETCH_ASSOC); // Fetch as associative array
            } else {
                return null;
            }
        } else {
            return null;
        }
    }

    public function getClassroomsByTeacherId($teacherId) {
        if ($this->con) {
            // SQL query to join students, classrooms, and subjects, filtered by teacher_id
            $sql = "SELECT classrooms.classroom_id,
                           classrooms.classroomName,
                           subjects.subject_id,
                           subjects.subjectName,
                           COUNT(students.student_id) AS count
                    FROM students
                    JOIN classrooms ON students.classroom_id = classrooms.classroom_id
                    JOIN subjects ON classrooms.subject_id = subjects.subject_id
                    WHERE students.teacher_id = :teacherId
                    GROUP BY classrooms.classroom_id,
                             classrooms.classroomName,
                             subjects.subject_id,
                             subjects.subjectName
                    ORDER BY classrooms.classroomName, subjects.subjectName";

            // Prepare the SQL statement
            $statement = $this->con->prepare($sql);
            $statement->bindParam(':teacherId', $teacherId, PDO::PARAM_INT); // Bind teacherId to the query

            // Execute the query
            $result = $statement->execute();

            // Check if the query was successful
            if ($result) {
                return $statement->fetchAll(PDO::FETCH_ASSOC); // Fetch the results as an associative array
            } else {
                return null; // Return null if the query fails
            }
        } else {
            return null; // Return null if there's no database connection
        }
    }

    public function getClassroomsByTeacherIdAndClassroomId($teacherId, $classroomId)
    {
        if ($this->con) {
            // Start building the SQL query
            $sql = "SELECT classrooms.classroom_id,
                           classrooms.classroomName,
                           subjects.subject_id,
                           subjects.subjectName,
                           COUNT(students.student_id) AS count
                    FROM students
                    JOIN classrooms ON students.classroom_id = classrooms.classroom_id
                    JOIN subjects ON classrooms.subject_id = subjects.subject_id
                    WHERE students.teacher_id = :teacherId
                    AND students.classroom_id= :classroomId
                     GROUP BY classrooms.classroom_id,
                               classrooms.classroomName,
                               subjects.subject_id,
                               subjects.subjectName
                      ORDER BY classrooms.classroomName, subjects.subjectName";

            // Prepare the SQL statement
            $statement = $this->con->prepare($sql);

            // Bind teacherId to the query
            $statement->bindParam(':teacherId', $teacherId, PDO::PARAM_INT);
            $statement->bindParam(':classroomId', $classroomId, PDO::PARAM_INT);


            // Execute the query
            $result = $statement->execute();

            // Check if the query was successful
            if ($result) {
                return $statement->fetchAll(PDO::FETCH_ASSOC); // Fetch the results as an associative array
            } else {
                return null; // Return null if the query fails
            }
        } else {
            return null; // Return null if there's no database connection
        }

    }

    public function getAllStudentByTeacherId($teacherId,$classroomId) {
        if ($this->con) {
            // Prepare the SQL query to fetch student names and IDs based on the teacherId
            $sql = "SELECT student_id, studentName
                    FROM students
                    WHERE teacher_id = :teacherId
                    AND classroom_id= :classroomId
                    ORDER BY studentName"; // Optional: ordering by studentName

            $statement = $this->con->prepare($sql); // Prepare the SQL statement
            $statement->bindParam(':teacherId', $teacherId, PDO::PARAM_INT); // Bind the teacherId to the query
            $statement->bindParam(':classroomId', $classroomId, PDO::PARAM_INT); // Bind the teacherId to the query

            $result = $statement->execute(); // Execute the query

            if ($result) {
                return $statement->fetchAll(PDO::FETCH_ASSOC); // Fetch results as an associative array
            } else {
                return null; // Return null if the query fails
            }
        } else {
            return null; // Return null if there's no database connection
        }
    }
    public function getLastInsertedAttendance() {
        if ($this->con) {
            // Prepare the SQL query to fetch the most recent attendance record based on the primary key (assuming it's auto-incremented)
            $sql = "SELECT attendances.*, classrooms.classroomName, students.studentName
                    FROM attendances
                    JOIN classrooms ON attendances.classroom_id = classrooms.classroom_id
                    JOIN students ON attendances.student_id = students.student_id
                    WHERE attendances.deleted_at IS NULL
                    ORDER BY attendance_id DESC
                    LIMIT 1"; // Order by the most recent and limit to 1

            $statement = $this->con->prepare($sql); // Prepare the SQL statement
            $result = $statement->execute(); // Execute the query

            if ($result) {
                return $statement->fetch(PDO::FETCH_ASSOC); // Fetch the result as an associative array
            } else {
                return null; // Return null if the query fails
            }
        } else {
            return null; // Return null if there's no database connection
        }
    }

    public function getAttendanceByMonthly($class_id) {
        if ($this->con) {
            $sql = "select * from students where classroom_id = :class_id";
            $statement = $this->con->prepare($sql);
            $statement->bindParam(":class_id",$class_id);
            $statement->execute();
            $students = $statement->fetchAll();
            if($students){
                foreach($students as $key => $student){
                    $sql2 = "select date,status from attendances where student_id = :student_id";
                    $statement2 = $this->con->prepare($sql2);
                    $statement2->bindParam(":student_id",$student['student_id']);
                    $statement2->execute();
                    $attendances = $statement2->fetchAll();
                    foreach($attendances as $row){
                        $students[$key]['attendance'][$row['date']] = $row['status'];
                    }
                }
                return $students;
            }
        } else {
            return null; // Return null if there's no database connection
        }
    }

    public function getAttendanceByStudentAndDate($student_id, $date) {
        if ($this->con) {
            // Prepare the SQL query to fetch attendance records by student_id and date
            $sql = "SELECT *
                    FROM attendances
                    WHERE student_id = :student_id
                    AND date = :date
                    AND deleted_at IS NULL
                    ORDER BY date DESC";

            // Prepare the statement
            $statement = $this->con->prepare($sql);

            // Bind the parameters
            $statement->bindParam(':student_id', $student_id, PDO::PARAM_INT);
            $statement->bindParam(':date', $date);

            // Execute the query
            $result = $statement->execute();

            // Fetch and return the result if successful, otherwise return null
            if ($result) {
                return $statement->fetchAll(PDO::FETCH_ASSOC); // Fetch results as an associative array
            } else {
                return null;
            }
        } else {
            return null; // Return null if there's no database connection
        }
    }

}



?>
