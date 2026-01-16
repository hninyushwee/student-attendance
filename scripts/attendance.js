
const btnCreateAttendance = document.querySelector(".create-attendance");
const errorContainer = document.querySelector(".error");

// Event handler for Create Attendance button
if (btnCreateAttendance) {
  btnCreateAttendance.addEventListener("click", function (e) {
    e.preventDefault();
    checkCreateAttendance();
  });
}

// Function to handle form submission and check errors before sending data to the server
function checkCreateAttendance() {
  const classroomId = document.getElementById('classroomId').value;
  const studentId = document.getElementById('studentId').value;
  const date = document.getElementById('date').value;
  const status = document.getElementById('status').value;
  const createUrl = "create_attendance.php";

  let hasError = checkAttendanceError(classroomId, studentId, date, status);
  if (hasError.length === 0) {
    postAttendanceData(classroomId, studentId, date, status, createUrl);
  }
}

// Function to check if there are any errors in the input fields
function checkAttendanceError(classroomId, studentId, date, status) {
  let error = [];

  // Classroom ID Check
  if (!classroomId) {
    error.push("classroomId");
    errorContainer.innerText = "Classroom ID is required.";
  }

  // Student ID Check
  if (!studentId) {
    error.push("studentId");
    errorContainer.innerText = "Student ID is required.";
  }

  // Date Check
  if (!date) {
    error.push("date");
    errorContainer.innerText = "Date is required.";
  }

  // Status Check
  if (!status) {
    error.push("status");
    errorContainer.innerText = "Status is required.";
  }

  if (error.length === 0) errorContainer.innerText = ""; // Clear error message if no errors
  return error;
}

// Function to send attendance data to the server
function postAttendanceData(classroomId, studentId, date, status, url) {
  let formData = new FormData();
  formData.append('classroomId', classroomId);
  formData.append('studentId', studentId);
  formData.append('date', date);
  formData.append('status', status);

  fetch(url, {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.status === "attendance_success") {
        // Redirect to the attendance page
        //http://localhost/student-attendance-26-10-24/attendances/classroom_attendances_detail.php?classroomid=14&subjectid=1
        window.location.href = "classroom_attendances_detail.php?msg=create_success&classroomid=" + classroomId;
      } else if (data.status === "attendance_error") {
        errorContainer.innerText = "Error creating attendance record.";
      } else {
        errorContainer.innerText = "Input error. Please check your entries.";
      }
    })
    .catch(error => {
      console.error('Error:', error);
      errorContainer.innerText = "An unexpected error occurred. Please try again.";
    });
}

