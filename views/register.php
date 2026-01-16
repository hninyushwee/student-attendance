<?php
session_start();
include_once "../controllers/TeacherController.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Register - SB Teacher</title>
    <link href="../dist/css/styles.css" rel="stylesheet" />
    <link href="../dist/css/style.css" rel="stylesheet" />
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <div>
                <h3 class="text-center font-weight-light my-4">Register</h3>
            </div>
            <div class="card-body">
                <div class="row reg_error"></div>
                <form method="post">
                    <div class="form-floating mb-3">
                        <input class="form-control" id="name" name="name" type="text"  />
                        <label for="name">Name</label>
                        <span class="text-danger name_error"></span>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="email" name="email" type="email" />
                        <label for="email">Email</label>
                        <span class="text-danger email_error"></span>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="phone" name="phone" type="text" />
                        <label for="phone">Phone</label>
                        <span class="text-danger phone_error"></span>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="password" name="password" type="password"  />
                        <label for="password">Password</label>
                        <span class="text-danger password_error"></span>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="confrim_password" name="confrim_password" type="password" />
                        <label for="confrim_password">Confrim Password</label>
                        <span class="text-danger con_password_error"></span>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                        <button class="btn btn-primary rounded-3 btn-login register" name="register">Register</button>
                    </div>
                </form>
                <div class="card-footer text-center py-3">
                    <div class="small"><a href="login.php">Do you have already account? Sign in!</a></div>
                </div>
            </div>

        </div>
    </div>
    <div class="image-container"></div>
    <script src="../scripts/jquery-3.7.1.min.js"></script>
    <script src="../dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="../scripts/register.js"></script>
</body>
</html>
