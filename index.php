<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>noon</title>
    <link rel="icon" href="img/logo33.png">
    <link href=" bootstrap/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<style>
.footer {
    background: linear-gradient(180deg, #1a1a1a, #0f0f0f);
    color: #ccc;
}
.footer h5 {
    color: #ff2a2a;
}
.footer a {
    color: #ccc;
    text-decoration: none;
}
.footer a:hover {
    color: #ff2a2a;
}
.footer-divider {
    border-left: 1px solid #444;
}
.footer-bottom {
    border-top: 1px solid #444;
    color: #aaa;
}
</style>
<body>
    <!--เริ่มต้นส่วนหัว-->
    <!--เริ่มต้นเมนู-->
    <nav class="navbar navbar-expand-lg" style="background-color: #DCDCDC">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">หน้าหลัก</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active text-muted" aria-current="page" href="#">ภาพยนตร์</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="movie.php">รายการภาพยนตร์</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            โปรโมชั่น
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">เลือกภาพยนตร์</a></li>
                            <li><a class="dropdown-item" href="#">เทศกาลภาพยนตร์</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#"></a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" aria-disabled="true">Disabled</a>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>

    <!--สิ้นสุดเมนู-->

    <!--เริ่มต้นbaner-->
    <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="img/12.png" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="img/13.png" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="img/14.png" class="d-block w-100" alt="...">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!--สิ้นสุดbaner-->

    <!--สิ้นสุดส่วนหัว-->

    <!--เริ่มต้นส่วนเนื้อหา-->
    <!--สิ้นสุดส่วนเนื้อหา-->

    <!--เริ่มต้นส่วนท้าย-->
    <footer class="footer pt-5">
    <div class="container">
        <div class="row gy-4">

            <!-- Movie Stream -->
            <div class="col-md-3">
                <h5>
                    <i class="bi bi-film"></i> Movie Stream
                </h5>
                <p class="mt-3">
                    Watch Your Favorite Movie & Series
                </p>
            </div>

            <!-- Categories -->
            <div class="col-md-3 footer-divider ps-md-4">
                <h5>Movie Categories</h5>
                <ul class="list-unstyled mt-3">
                    <li>• Action</li>
                    <li>• Drama</li>
                    <li>• Comedy</li>
                    <li>• Anime</li>
                </ul>
            </div>

            <!-- Quick Links -->
            <div class="col-md-3 footer-divider ps-md-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled mt-3">
                    <li><a href="#">Latest Releases</a></li>
                    <li><a href="#">Top Rated</a></li>
                    <li><a href="#">Coming Soon</a></li>
                    <li><a href="#">FAQs</a></li>
                </ul>
            </div>

            <!-- Follow Us -->
            <div class="col-md-3 footer-divider ps-md-4">
                <h5>Follow Us</h5>

                <div class="d-flex gap-3 mt-3">
                    <a href="#"><i class="bi bi-envelope fs-5"></i></a>
                    <a href="#"><i class="bi bi-facebook fs-5"></i></a>
                    <a href="#"><i class="bi bi-instagram fs-5"></i></a>
                    <a href="#"><i class="bi bi-telephone fs-5"></i></a>
                </div>

                <div class="mt-3">
                    <p class="mb-1">
                        <i class="bi bi-envelope"></i> info@example.com
                    </p>
                    <p class="mb-0">
                        <i class="bi bi-telephone"></i> 098-604-6777
                    </p>
                </div>
            </div>

        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom text-center py-3 mt-4">
        © 2025 MOVIES PLUS. ALL RIGHTS RESERVED.
    </div>
</footer>

    <!--สิ้นสุดส่วนท้าย-->






    <script src="bootstrap/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>