<?php
    include_once("../layouts/navbar.php");

?>
<div id="layoutSidenav">
    <?php include_once("../layouts/sidebar.php") ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4 mt-5">
                <div class="px-4">
                    <h3 class="pb-4 text-center">Dashboard</h3>
                    <div class="row justify-content-center">
                        <div id="carouselExampleCaptions" class="carousel slide w-50" data-bs-ride="true">
                            <div class="carousel-indicators">
                                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                            </div>
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                <img src="../images/classroom1.webp" class="d-block w-100 img-fluid" alt="img1">
                                <div class="carousel-caption d-none d-md-block">
                                    <p class="fw-bold">You can easily save students attendance data and view report.</p>
                                    <a href="report.php" class="btn btn-dark">Get Start</a>
                                </div>
                                </div>
                                <div class="carousel-item">
                                <img src="../images/subject.webp" class="d-block w-100 img-fluid" alt="img2">
                                <div class="carousel-caption d-none d-md-block">
                                    <h5>Subject</h5>
                                    <p class="fw-bold">You can easily create subject</p>
                                    <a href="report.php" class="btn btn-light">Get Start</a>
                                </div>
                                </div>
                                <div class="carousel-item">
                                <img src="../images/classroom2.webp" class="d-block w-100 img-fluid" alt="img3">
                                <div class="carousel-caption d-none d-md-block">
                                    <h5>Classroom</h5>
                                    <p class="fw-bold">You can easily create many classroom</p>
                                    <a href="report.php" class="btn btn-dark">Get Start</a>
                                </div>
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="px-4">
                    <h3 class="py-4 text-center">Features</h3>
                    <div class="row justify-content-center">
                        <div class="card w-50 mb-5" style="background: #D3CCE3;
                                                            background: -webkit-linear-gradient(to bottom, #E9E4F0, #D3CCE3);
                                                            background: linear-gradient(to bottom, #E9E4F0, #D3CCE3);">
                            <div class="card-body">
                                <h5 class="card-title">Subject</h5>
                                <p class="card-body">Firstly, You must create subject and create classroom and students </p>
                                <a href="#" class="btn btn-dark float-end">Add Subject</a>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="card w-50 mb-5" style="background: #CAC531;
                                                            background: -webkit-linear-gradient(to bottom, #F3F9A7, #CAC531);
                                                            background: linear-gradient(to bottom, #F3F9A7, #CAC531);">
                            <div class="card-body">
                                <h5 class="card-title">Classroom</h5>
                                <p class="card-body">You can create many classroom</p>
                                <a href="#" class="btn btn-dark float-end">Add Classroom</a>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                    <div class="card w-50 mb-5" style="background: #74ebd5;
                                                        background: -webkit-linear-gradient(to right, #ACB6E5, #74ebd5);
                                                        background: linear-gradient(to right, #ACB6E5, #74ebd5); ">
                        <div class="card-body">
                            <h5 class="card-title">Student</h5>
                            <p class="card-body">In this app,you can save many students details and and can review anytime.</p>
                            <a href="#" class="btn btn-dark float-end">Add Student</a>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </main>
<?php
    include("../layouts/footer.php");
?>
