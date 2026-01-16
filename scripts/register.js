const btnRegister = document.querySelector(".register");
const nameError = document.querySelector(".name_error");
const emailError = document.querySelector(".email_error");
const phoneError = document.querySelector(".phone_error");
const passwordError = document.querySelector(".password_error");
const conPassError = document.querySelector(".con_password_error");
const error = document.querySelector(".reg_error");

//If create btn click, check input error and go to server side
if(btnRegister){
    btnRegister.addEventListener("click", checkCreate);
}

// This is check create function and it will check error and go to server side.
function checkCreate(e) {
  e.preventDefault();

  const name = document.querySelector("#name").value;
  const email = document.querySelector("#email").value;
  const phone = document.querySelector("#phone").value;
  const password = document.querySelector("#password").value;
  const conPassword = document.querySelector("#confrim_password").value;
  const createUrl = "registration.php";
  hasError = checkError(name,email,phone,password,conPassword,);
  if(hasError.length === 0){
    postData(name,email,phone,password,createUrl);
  }
}
// This is check error function, it will check input value
function checkError(name,email,phone,password,conPassword){
    let error = [];
   // Name Check
   if (name == "") {
    error.push("name");
    nameError.innerText = "Please enter your name";
  }else{
    nameError.innerText = "";
  }
  // Email Check
  validEmail = /^\S+@\S+\.\S+$/;
  if (email == "") {
    error.push("email");
    emailError.innerText = "Please enter your email";
  }else if(!email.match(validEmail)){
    error.push("email");
    emailError.innerText = "Your email is not valid";
  }
   else {
    emailError.innerText = "";
  }
  // Phone Check
  if (phone == "") {
    error.push("phone");
    phoneError.innerText = "Please enter your phone";
  }else {
    phoneError.innerText = "";
  }

  // Password Check
  validPassword =  /^(?=.*\d)(?=.*[!@#$%^&*])(?=.*[a-z])(?=.*[A-Z]).{8,}$/;
  if (password == "") {
    error.push("password");
    passwordError.innerText = "Please enter your password";
  } else if(!password.match(validPassword)) {
    error.push("password");
    passwordError.innerText = "Password must be minimun 8 and at least one digit, upper case, lower case and characters";
  }else{
    passwordError.innerText = "";
  }
  // Confirm Password Check
  if (conPassword == "") {
    error.push("conPassword");
    conPassError.innerText = "Please enter confrim password";
  }else if(password !== conPassword){
    error.push("conPassword");
    conPassError.innerText = "Password and Confrim Passwrod is not match";
  }
  else {
    conPassError.innerText = "";
  }
  return error;
}
// This function post data to server and receive response from server
function postData(name,email,phone,password,url){
      $.ajax({
        method : "post",
        url : url,
        data : {name,email,phone,password},
        success : function(response){
          $result = JSON.parse(response);
          if($result.status == "register_success"){
            window.location.href ="login.php";
           }else if($result.status == "email_error"){
            error.innerHTML = "<span class='alert alert-danger error'>This email has already exit</span>";
          }else{
            error.innerHTML = "<span class='alert alert-danger error'>Something went wrong</span>";
          }
      }
      })
}
