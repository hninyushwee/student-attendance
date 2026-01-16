const btnCreate = document.querySelector(".create");
const btnUpdate = document.querySelector(".update");

const rollNoError = document.querySelector(".roll_no_error");
const nameError = document.querySelector(".name_error");
const emailError = document.querySelector(".email_error");
const phoneError = document.querySelector(".phone_error");
const classroomError = document.querySelector(".classroom_error");
const imageError = document.querySelector(".image_error");
const addressError = document.querySelector(".address_error");
const error = document.querySelector(".error");

//If create btn click, check input error and go to server side
if(btnCreate){
  btnCreate.addEventListener("click", checkCreate);
}
//If update btn click, check input error and go to server side
if(btnUpdate){
  btnUpdate.addEventListener("click", checkUpdate);
}
//If delete btn click, check sure to delete and go to server side
$(document).on("click",".btnDelete", function(){
  let btnDelete = $(this);
  let tr = btnDelete.parent().parent();
  let id =tr.attr('id');
  let status = confirm("Are you sure to delete?");
  if(status){
      $.ajax(
          {
              url :  "delete_student.php",
              type : 'post',
              data : {id : id},
              success : function(response){
                  $result = JSON.parse(response);
                  if($result.status == "true"){
                    window.location.href = "students.php?msg=delete_success";
                  }else if($result.status == "false"){
                      alert("You can't delete");
                  }
              }
          }
      )
  }
})
//Search by gender type
$(document).on('change','.gender',function(){
  let gender = $(this).val();
  let data = $('.search').val();
  let classroom = $('.classroom').val();
    searchStudentPage(data,gender,classroom);
});
//Search by Classroom type
$(document).on('change','.classroom',function(){
  let classroom = $(this).val();
  let data = $('.search').val();
  let gender = $('.gender').val();
    searchStudentPage(data,gender,classroom);
});

//Search by name type
$('.btnSearch').click( function(){
  let data = $('.search').val();
  let gender = $('.gender').val();
  let classroom = $('.classroom').val();
    searchStudentPage(data,gender,classroom);
})
//This is search function.It will go to server side and receive response from server.
function searchStudentPage(data,gender,classroom){
    let tbody =$('.tbody');
    let teacherId =tbody.attr('aria-label');
    let page =tbody.attr('id');
    let pagination = $("#pagination");
    if(data.length > 0 || gender.length > 0 || classroom.length > 0){
        pagination.children().hide();
    }else{
        pagination.children().show();
    }
  $.ajax({
    url : "search_student.php",
    method : "post",
    data : {teacherId,data,gender,classroom,page},
    success : function(response){
        tbody.children().remove();
        tbody.append(response);
    }
  })
}
// This is check create function and it will check error and go to server side.
function checkCreate(e) {
  e.preventDefault();

  const teacherId = document.querySelector("#teacher_id").value;
  const rollNo = document.querySelector("#roll_no").value;
  const name = document.querySelector("#name").value;
  const email = document.querySelector("#email").value;
  const phone = document.querySelector("#phone").value;
  const gender = document.querySelector("#gender:checked").value;
  const classroom = document.querySelector("#student-classroom").value;
  const image = document.querySelector("#photo").files[0];
  const address = document.querySelector("#address").value;
  const createUrl = "create_students.php";

  hasError = checkError(rollNo,name,email,phone,classroom,image,address);
  if(hasError.length === 0){
    postData(rollNo,name,email,phone,gender,classroom,image,address,createUrl,teacherId);
  }
}
// This is check update function and it will check error and go to server side.
function checkUpdate(e) {
  e.preventDefault();
  const teacherId = document.querySelector("#teacher_id").value;
  const studentId = document.querySelector("#student_id").value;
  const rollNo = document.querySelector("#roll_no").value;
  const name = document.querySelector("#name").value;
  const email = document.querySelector("#email").value;
  const phone = document.querySelector("#phone").value;
  const gender = document.querySelector("#gender:checked").value;
  const classroom = document.querySelector("#student-classroom").value;
  const image = document.querySelector("#photo").files[0];
  const address = document.querySelector("#address").value;
  const updateUrl = "update_student.php";

  hasError = checkError(rollNo,name,email,phone,classroom,image,address);
  if(hasError.length === 0){
    postData(rollNo,name,email,phone,gender,classroom,image,address,updateUrl,teacherId,studentId);
  }
}
// This is check error function, it will check input value
function checkError(rollNo,name,email,phone,classroom,image,address ){
    let error = [];
   // Roll No Check
   if (rollNo == "") {
    error.push("rollNo");
    rollNoError.innerText = "Please enter student's roll number";
  }else{
    rollNoError.innerText = "";
  }
  // Name Check
  if (name == "") {
    error.push("name");
    nameError.innerText = "Please enter student's name";
  } else {
    nameError.innerText = "";
  }
  // Email Check
  if (email == "") {
    error.push("email");
    emailError.innerText = "Please enter student's email";
  } else {
    emailError.innerText = "";
  }
  // Phone Check
  if (phone == "") {
    error.push("phone");
    phoneError.innerText = "Please enter student's phone";
  } else {
    phoneError.innerText = "";
  }
  // Check Classroom
  if (classroom == "") {
    error.push("classroom");
    classroomError.innerText = "Please choose classroom";
  } else {
    classroomError.innerText = "";
  }
  // Image Check
  let allowedTypes = ['image/jpg','image/jpeg','image/png']
  if(image != undefined ){
    if(image.size > 2097152){
      error.push("image");
      imageError.innerText = "Photo size is exceed 2mb";
    }else if(!allowedTypes.includes(image.type)){
      error.push("image");
      imageError.innerText = "Photo type must be jpg,jpeg,png";
     } else{

      imageError.innerText = "";
    }
  }
  // Address Check
  if (address == "") {
    error.push("address");
    addressError.innerText = "Please enter student's address";
  } else {
    addressError.innerText = "";
  }
  return error;
}
// This function post data to server and receive response from server
function postData(rollNo,name,email,phone,gender,classroom,image,address,url,teacherId,studentId=""){
    if(image != undefined){
      let form_data = new FormData();
      form_data.append("teacherId",teacherId);
      form_data.append("studentId",studentId);
      form_data.append("rollNo",rollNo);
      form_data.append("name",name);
      form_data.append("email",email);
      form_data.append("phone",phone);
      form_data.append("image",image);
      form_data.append("gender",gender);
      form_data.append("classroom",classroom);
      form_data.append("address",address);
      $.ajax({
        method : "post",
        url : url,
        data : form_data,
        contentType : false,
        processData : false,
        success : function(response){
          $result = JSON.parse(response);
          if($result.status == "create_success"){
            window.location.href ="students.php?msg=create_success";
          }else if($result.status == "update_success"){
            window.location.href ="students.php?msg=update_success";
          }else if($result.status == "email_error"){
            error.innerHTML = "<span class='alert alert-danger error'>This email has already exit</span>";
          }else{
            error.innerHTML = "<span class='alert alert-danger error'>Something went wrong</span>";
          }
      }
      })
    }
    else{
      $.ajax({
        method : "post",
        url : url,
        data : {teacherId,studentId,rollNo,name,email,phone,gender,classroom,address},
        success : function(response){
          $result = JSON.parse(response);
          if($result.status == "create_success"){
            window.location.href ="students.php?msg=create_success";
          }else if($result.status == "update_success"){
            window.location.href ="students.php?msg=update_success";
          }else if($result.status == "email_error"){
            error.innerHTML = "<span class='alert alert-danger error'>This email has already exit</span>";
          }else{
            error.innerHTML = "<span class='alert alert-danger error'>Something went wrong</span>";
          }
      }
      })
    }
}
