<?php
include "config.php";

if (!isset($_SESSION["sa_app_user"])) {
    //if session is not set, "IF THE USER HASNT LOGGED IN YET"
    $_SESSION["authMsg"] = "You have to login first";
    header("Location: auth.php");
}
// session names must be unique for different application
else {
    // using the user id to access their information
    $user = $_SESSION["sa_app_user"];
    $query = "SELECT * FROM users WHERE id= $user";
    $dbFetch = mysqli_query($dbConn, $query);
    $userData = mysqli_fetch_assoc($dbFetch);
    $userName = $userData["username"]; // use the username that is fetched from the username table in the database
}
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <title>Main projects</title>
        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/css/bootstrap.min.css"
            integrity="sha512-2bBQCjcnw658Lho4nlXJcc6WkV/UxpE/sAokbXPxQNGqmNdQrWqtw26Ns9kFF/yG792pKR1Sx8/Y1Lf1XN4GKA=="
            crossorigin="anonymous"
            referrerpolicy="no-referrer" />
        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css"
            integrity="sha512-t7Few9xlddEmgd3oKZQahkNI4dS6l80+eGEzFQiqtyVYdvcSG2D3Iub77R20BdotfRPA9caaRkg1tyaJiPmO0g=="
            crossorigin="anonymous"
            referrerpolicy="no-referrer" />
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="style.css" />
    </head>
    <body>
        <!--header-->
        <header>
            <div class="header-content d-flex justify-content-between align-items-center default-container">
                <p class="text-white my-2">Call us: +234-904-800-6847</p>
                <p class="text-white my-2">
                    Sign up and GET 25% OFF for your first order.
                    <span><a href="auth.php" class="text-warning">Sign up now</a></span>
                </p>
                <div class="mediaIcons d-flex gap-2">
                    <i class="bi bi-facebook text-warning"></i>
                    <i class="bi bi-whatsapp text-warning"></i>
                    <i class="bi bi-linkedin text-warning"></i>
                    <i class="bi bi-tiktok text-warning"></i>
                    <i class="bi bi-instagram text-warning"></i>
                </div>
            </div>
        </header>
        <!--navbar-->
        <nav class="navbar default-container d-flex justify-content-between navbar-expand-lg">
            <div class="Logo d-flex">
                <span
                    style="height: 40px; width: 40px; background-color: #042f04"
                    class="d-block rounded-circle d-flex justify-content-center align-items-center fw-bold fs-5 me-2 text-warning">
                    G
                </span>
                <a href="index.html" class="navbar-brand fw-medium">Gerald</a>
            </div>

            <button
                class="toggle-icon d-lg-none bg-transparent border-0"
                data-bs-target="#collapseNavbar"
                data-bs-toggle="offcanvas">
                <span><i class="bi bi-grid text-black fs-1"></i></span>
            </button>

            <!-- offcanvas -->
            <div class="offcanvas offcanvas-start text-bg-dark" id="collapseNavbar">
                <ul class="navbar-nav ms-lg-auto">
                    <li class="nav-item">
                        <a href="index.html" class="nav-link underline-link text-black fw-medium px-0 mx-3 pb-0"
                            >Home</a
                        >
                    </li>
                    <li class="nav-item">
                        <a href="index.html" class="nav-link underline-link text-black fw-medium px-0 me-3 pb-0"
                            >Shop</a
                        >
                    </li>
                    <li class="nav-item">
                        <a href="index.html" class="nav-link underline-link text-black fw-medium px-0 me-3 pb-0"
                            >Categories</a
                        >
                    </li>
                    <li class="nav-item">
                        <a href="index.html" class="nav-link underline-link text-black fw-medium px-0 me-3 pb-0"
                            >About us</a
                        >
                    </li>
                    <li class="nav-item">
                        <a href="index.html" class="nav-link underline-link text-black fw-medium px-0 me-3 pb-0"
                            >Contact us</a
                        >
                    </li>
                    <li class="nav-item">
                        <a href="index.html" class="nav-link underline-link text-black fw-medium px-0 me-3 pb-0"
                            >Blog</a
                        >
                    </li>
                </ul>
            </div>
        </nav>

        <!--Hero Section-->
        <main class="hero primary_color default-container py-5">
            <div class="bg-transparent">
                <div class="row">
                    <div class="col-6">
                        <div class="col-content">
                            <div
                                class="border bg-white px-5 rounded-pill d-flex flex-row align-items-center"
                                style="width: fit-content">
                                <i class="bi bi-0-circle text-success iconBold"></i>
                                <p class="text-black ms-2 fw-medium mt-3" style="font-size: 15px">
                                    The Best Online Furniture Store
                                </p>
                            </div>
                        </div>
                        <h1 class="text-black lh-sm mt-3">
                            Explore Our <span class="color">Modern <br />Furniture Collection</span>
                        </h1>
                        <p class="text-dark mt-3" style="width: 400px">
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Numquam, animi, labore error saepe
                        </p>
                        <div class="d-flex align-items-center gap-5 mt-5">
                            <a href="#" class="btn border text-white bg-color rounded-pill px-4 py-2"
                                >Shop Now <i class="bi bi-arrow-right text-white ps-1"></i
                            ></a>
                            <a href="#" class="text-dark">View All Products</a>
                        </div>
                        <!--Hero Picture-->
                        <div class="pic d-flex" style="margin-top: 80px">
                            <div
                                class="rounded-circle overflow-hidden"
                                style="height: 60px; width: 60px; border: 2px solid #013616">
                                <img
                                    src="https://img.freepik.com/free-photo/serious-young-african-man-standing-isolated_171337-9633.jpg?semt=ais_incoming&w=740&q=80"
                                    style="height: 100%; width: 100%; object-fit: cover" />
                            </div>
                            <div
                                class="rounded-circle overflow-hidden"
                                style="height: 60px; width: 60px; margin-left: -10px; border: 2px solid #013616">
                                <img
                                    src="https://img.freepik.com/premium-photo/photo-young-beautiful-front-portrait-woman-cute-girl-model-face_763111-62927.jpg?w=360"
                                    style="height: 100%; width: 100%; object-fit: cover" />
                            </div>
                            <div
                                class="rounded-circle overflow-hidden"
                                style="height: 60px; width: 60px; margin-left: -10px; border: 2px solid #013616">
                                <img
                                    src="https://imageio.forbes.com/specials-images/imageserve/5f6a779460548326baf6d730//960x0.jpg?format=jpg&width=960"
                                    style="height: 100%; width: 100%; object-fit: cover" />
                            </div>
                            <div
                                class="rounded-circle overflow-hidden"
                                style="height: 60px; width: 60px; margin-left: -10px; border: 2px solid #013616">
                                <img
                                    src="https://t4.ftcdn.net/jpg/03/03/54/59/360_F_303545914_XLEAix36kSd78qCl4XYhl2S1iYSA9IyW.jpg"
                                    style="height: 100%; width: 100%; object-fit: cover" />
                            </div>
                            <div
                                class="rounded-circle overflow-hidden bg-warning d-flex align-items-center justify-content-center"
                                style="height: 60px; width: 60px; margin-left: -10px; border: 2px solid #013616">
                                <i class="bi bi-plus fs-1 mt-1 color"></i>
                            </div>
                            <div class="ms-3 mt-2">
                                <p class="fw-medium text-black m-0 fs-6">4.9 Ratings +</p>
                                <p class="text-dark">Trusted by 100+ customers</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-6">
                        <div id="roomCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2000">
                            <div class="carousel-inner d-flex">
                                <div class="carousel-item active">
                                    <div class="d-flex">
                                        <!-- Box 1 -->
                                        <div
                                            class="box border bg-white rounded-3 flex-shrink-0 me-4 p-2"
                                            style="height: 370px; width: 370px">
                                            <img
                                                src="https://www.marthastewart.com/thmb/lxfu2-95SWCS0jwciHs1mkbsGUM=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/modern-living-rooms-wb-1-bc45b0dc70e541f0ba40364ae6bd8421.jpg"
                                                style="height: 78%; width: 100%; object-fit: cover"
                                                class="border rounded-3" />
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="text mt-3">
                                                    <p class="fs-5 text-black fw-medium m-0 lh-2">Living Room</p>
                                                    <p class="text-dark m-0">2500+ items</p>
                                                </div>
                                                <a
                                                    href=""
                                                    class="btn bg-color rounded-circle mt-4 d-flex align-items-center justify-content-center"
                                                    style="height: 50px; width: 50px"
                                                    ><i class="bi bi-arrow-up-right fs-5 text-white"></i
                                                ></a>
                                            </div>
                                        </div>

                                        <!-- Box 2 -->
                                        <div
                                            class="box border rounded-3 bg-white flex-shrink-0 me-4 p-2"
                                            style="height: 370px; width: 370px">
                                            <img
                                                src="https://img.freepik.com/free-photo/3d-rendering-beautiful-luxury-bedroom-suite-hotel-with-working-table_105762-2154.jpg?semt=ais_incoming&w=740&q=80"
                                                style="height: 78%; width: 100%; object-fit: cover"
                                                class="border rounded-3" />
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="text mt-3">
                                                    <p class="fs-5 text-black fw-medium m-0 lh-2">Bed Room</p>
                                                    <p class="text-dark m-0">3500+ items</p>
                                                </div>
                                                <a
                                                    href=""
                                                    class="btn bg-color rounded-circle mt-4 d-flex align-items-center justify-content-center"
                                                    style="height: 50px; width: 50px"
                                                    ><i class="bi bi-arrow-up-right fs-5 text-white"></i
                                                ></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="carousel-item">
                                    <div class="d-flex">
                                        <!-- Box 3 -->
                                        <div
                                            class="box border rounded-3 bg-white flex-shrink-0 me-4 p-2"
                                            style="height: 370px; width: 370px">
                                            <img
                                                src="https://www.decorilla.com/online-decorating/wp-content/uploads/2021/10/modern-farmhouse-dining-room-ideas-.jpeg"
                                                style="height: 78%; width: 100%; object-fit: cover"
                                                class="border rounded-3" />
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="text mt-3">
                                                    <p class="fs-5 text-black fw-medium m-0 lh-2">Dining Room</p>
                                                    <p class="text-dark m-0">2000+ items</p>
                                                </div>
                                                <a
                                                    href=""
                                                    class="btn bg-color rounded-circle mt-4 d-flex align-items-center justify-content-center"
                                                    style="height: 50px; width: 50px"
                                                    ><i class="bi bi-arrow-up-right fs-5 text-white"></i
                                                ></a>
                                            </div>
                                        </div>

                                        <!-- Box 4 -->
                                        <div
                                            class="box border rounded-3 bg-white flex-shrink-0 p-2"
                                            style="height: 370px; width: 370px">
                                            <img
                                                src="https://cdn.prod.website-files.com/62a6520d16a4c82ce7aba2af/64f161e42b65d3c3fb697a23_louvre-outdoor-space-richard-burge-zones-greenhithe-auckland-G1.jpg"
                                                style="height: 78%; width: 100%; object-fit: cover"
                                                class="border rounded-3" />
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="text mt-3">
                                                    <p class="fs-5 text-black fw-medium m-0 lh-2">Outside Room</p>
                                                    <p class="text-dark m-0">1000+ items</p>
                                                </div>
                                                <a
                                                    href=""
                                                    class="btn bg-color border-0 rounded-circle mt-4 d-flex align-items-center justify-content-center"
                                                    style="height: 50px; width: 50px"
                                                    ><i class="bi bi-arrow-up-right fs-5 text-white"></i
                                                ></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Nav Buttons -->
                        <div class="scrol-btn d-flex gap-1 mt-1">
                            <button
                                class="btn bg-color border-0 rounded-circle mt-4 d-flex align-items-center justify-content-center"
                                style="height: 50px; width: 50px"
                                data-bs-target="#roomCarousel"
                                data-bs-slide="prev">
                                <i class="bi bi-arrow-left fs-5 text-white"></i>
                            </button>

                            <button
                                class="btn bg-warning border-0 rounded-circle mt-4 d-flex align-items-center justify-content-center"
                                style="height: 50px; width: 50px"
                                data-bs-target="#roomCarousel"
                                data-bs-slide="next">
                                <i class="bi bi-arrow-right fs-5 text-white"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <section class="bg-white default-container py-5 mt-3">
            <div class="d-flex justify-content-between defalut-container align-items-center">
                <div class="d-flex gap-3">
                    <div class="iconedit d-flex">
                        <i class="bi bi-box color fs-1 z-2"></i>
                        <div
                            class="circle bg-warning opacity-75 rounded-circle z-1"
                            style="height: 30px; width: 30px; margin-left: -25px; margin-top: 21px"></div>
                    </div>
                    <div class="">
                        <p class="fs-5 text-black fw-medium m-0 lh-2">Free Shipping</p>
                        <p class="text-dark m-0">Free shipping for order above $180</p>
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <div class="iconedit d-flex">
                        <i class="bi bi-credit-card color fs-1 z-2"></i>
                        <div
                            class="circle bg-warning opacity-75 rounded-circle z-1"
                            style="height: 30px; width: 30px; margin-left: -25px; margin-top: 21px"></div>
                    </div>
                    <div class="">
                        <p class="fs-5 text-black fw-medium m-0 lh-2">Flexible Payment</p>
                        <p class="text-dark m-0">Multiple secure payment options</p>
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <div class="iconedit d-flex">
                        <i class="bi bi-clock color fs-1 z-2"></i>
                        <div
                            class="circle bg-warning opacity-75 rounded-circle z-1"
                            style="height: 30px; width: 30px; margin-left: -25px; margin-top: 19px"></div>
                    </div>
                    <div class="">
                        <p class="fs-5 text-black fw-medium m-0 lh-2">24x7 Support</p>
                        <p class="text-dark m-0">We support online all days.</p>
                    </div>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-6">
                    <div class="chair-image bg-light border rounded-4 my-3 px-3 py-4" style="height: 600px">
                        <div
                            class="bg-color rounded-pill d-flex flex-row align-items-center py-1 px-3"
                            style="width: fit-content">
                            <p class="text-warning ms-2 fw-medium m-0" style="font-size: 15px">
                                1500+ <span class="text-white">items</span>
                            </p>
                        </div>
                        <h1 class="text-black mt-3">Chairs</h1>
                        <p class="text-dark mt-3" style="width: 40%">
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                        </p>
                        <p class="text-dark mt-3">Gaming chair</p>
                        <p class="text-dark mt-3">Lounge chair</p>
                        <p class="text-dark mt-3">Floding chair</p>
                        <p class="text-dark mt-3">Dining chair</p>
                        <p class="text-dark mt-3">Office chair</p>
                        <p class="text-dark mt-3">Armchair</p>
                        <p class="text-dark mt-3">Bar Stool</p>
                        <p class="text-dark mt-3">Club chair</p>
                    </div>
                </div>
                <div class="col-6">
                    <div class="row">
                        <div class="sofa border bg-light rounded-4 mt-3 mb-2 px-3 pt-4" style="height: 295px">
                            <div
                                class="bg-color rounded-pill d-flex flex-row align-items-center py-1 px-3"
                                style="width: fit-content">
                                <p class="text-warning ms-2 fw-medium m-0" style="font-size: 15px">
                                    750+ <span class="text-white">items</span>
                                </p>
                            </div>
                            <h1 class="text-black my-4">Sofa</h1>
                            <p class="text-dark mt-1 m-0">Reception sofa</p>
                            <p class="text-dark mt-1 m-0">Sectional sofa</p>
                            <p class="text-dark mt-1 m-0">armless sofa</p>
                            <p class="text-dark mt-1 m-0">cuvect sofa</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="light border bg-light rounded-4 mt-2 px-3 pt-4" style="height: 290px">
                            <div
                                class="bg-color rounded-pill d-flex flex-row align-items-center py-1 px-3"
                                style="width: fit-content">
                                <p class="text-warning ms-2 fw-medium m-0" style="font-size: 15px">
                                    450+ <span class="text-white">items</span>
                                </p>
                            </div>
                            <h1 class="text-black my-4">Lighting</h1>
                            <p class="text-dark mt-1 m-0">Table Lights</p>
                            <p class="text-dark mt-1 m-0">Floor Lights</p>
                            <p class="text-dark mt-1 m-0">celling Lights</p>
                            <p class="text-dark mt-1 m-0">wall Lights</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="product default-container mt-5">
            <p class="text-dark text-center m-0">Our Porduct</p>
            <h2 class="text-dark text-center fw-medium m-0">Our<span class="color"> Porduct Collections</span></h2>
            <div class="d-flex gap-3 justify-content-center my-3">
                <div class="d-flex align-items-center gap-5">
                    <a href="#" class="btn border text-black rounded-pill px-4 py-2">All Product</a>
                </div>
                <div class="d-flex align-items-center gap-5">
                    <a href="#" class="btn border bg-color text-white rounded-pill px-4 py-2">Latest Product</a>
                </div>
                <div class="d-flex align-items-center gap-5">
                    <a href="#" class="btn border text-black rounded-pill px-4 py-2">Best Seller</a>
                </div>
                <div class="d-flex align-items-center gap-5">
                    <a href="#" class="btn border text-black rounded-pill px-4 py-2">Featured Product</a>
                </div>
            </div>

            <!--Product wrapper-->

            <div class="Product-wrapper d-flex overflow-x-scroll mt-5 gap-4 py-2">
                <div class="card border-0 rounded-4 shadow-sm flex-shrink-0" style="width: 300px">
                    <!-- Inner box -->
                    <div
                        class="product-box bg-light rounded-4 p-2 position-relative d-flex flex-column overflow-hidden"
                        style="
                            height: 350px;
                            background-image: url(&quot;https://img-us.aosomcdn.com/thumbnail/100/n0/product/2023/06/02/gNK90f1887dc48e5f.jpg&quot;);
                            background-size: cover;
                            background-position-x: center;
                        ">
                        <a
                            href="#"
                            class="btn bg-color text-white rounded-pill px-3 py-1 position-absolute top-0 start-0 m-2">
                            50% off
                        </a>
                        <div class="product-icons position-absolute top-0 end-0 m-2 d-flex flex-column gap-2">
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-heart text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-arrows-angle-expand text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-bag text-black mt-1 iconBold"></i
                            ></a>
                        </div>
                        <div class="flex-grow-1 d-flex align-items-center justify-content-center"></div>
                        <div
                            class="countdown bg-warning text-dark d-flex align-items-center justify-content-around px-3 py-3 rounded-3 shadow-sm">
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="days">05</span>
                                <span class="fw-normal"><small>Days</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="hours">12</span>
                                <span class="fw-normal"><small>Hours</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="mins">30</span>
                                <span class="fw-normal"><small>Mins</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="secs">25</span>
                                <span class="fw-normal"><small>Sec</small></span>
                            </div>
                        </div>
                    </div>
                    <div class="p-3">
                        <div class="d-flex justify-content-between lh-1">
                            <small class="text-muted">Chair</small>
                            <div class="d-flex align-items-center mb-2">
                                <span class="text-black me-2"><i class="bi bi-star-fill text-warning"></i> 4.9</span>
                            </div>
                        </div>
                        <h6 class="fw-bold mb-1">Wooden Sofa Chair</h6>
                        <div>
                            <span class="fw-bold">$80.00</span>
                            <span class="text-muted text-decoration-line-through ms-2">$160.00</span>
                        </div>
                    </div>
                </div>
                <div class="card border-0 rounded-4 shadow-sm flex-shrink-0" style="width: 300px">
                    <!-- Inner box -->
                    <div
                        class="product-box bg-light rounded-4 p-2 position-relative d-flex flex-column overflow-hidden"
                        style="
                            height: 350px;
                            background-image: url(https://m.media-amazon.com/images/I/41q-yjZwQ8L._AC_US750_.jpg);
                            background-size: cover;
                            background-position-x: center;
                        ">
                        <a
                            href="#"
                            class="btn bg-color text-white rounded-pill px-3 py-1 position-absolute top-0 start-0 m-2">
                            50% off
                        </a>
                        <div class="product-icons position-absolute top-0 end-0 m-2 d-flex flex-column gap-2">
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-heart text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-arrows-angle-expand text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-bag text-black mt-1 iconBold"></i
                            ></a>
                        </div>
                        <div class="flex-grow-1 d-flex align-items-center justify-content-center"></div>
                        <div
                            class="countdown bg-warning text-dark d-flex align-items-center justify-content-around px-3 py-3 rounded-3 shadow-sm">
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="days">05</span>
                                <span class="fw-normal"><small>Days</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="hours">12</span>
                                <span class="fw-normal"><small>Hours</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="mins">30</span>
                                <span class="fw-normal"><small>Mins</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="secs">25</span>
                                <span class="fw-normal"><small>Sec</small></span>
                            </div>
                        </div>
                    </div>
                    <div class="p-3">
                        <div class="d-flex justify-content-between lh-1">
                            <small class="text-muted">Chair</small>
                            <div class="d-flex align-items-center mb-2">
                                <span class="text-black me-2"><i class="bi bi-star-fill text-warning"></i> 5.0</span>
                            </div>
                        </div>
                        <h6 class="fw-bold mb-1">Circular Sofa Chair</h6>
                        <div>
                            <span class="fw-bold">$160.00</span>
                            <span class="text-muted text-decoration-line-through ms-2">$320.00</span>
                        </div>
                    </div>
                </div>
                <div class="card border-0 rounded-4 shadow-sm flex-shrink-0" style="width: 300px">
                    <!-- Inner box -->
                    <div
                        class="product-box bg-light rounded-4 p-2 position-relative d-flex flex-column overflow-hidden"
                        style="
                            height: 350px;
                            background-image: url(&quot;https://images.thdstatic.com/productImages/7b3be428-e57e-4247-a617-2ab05315ce27/svn/acorn-jayden-creation-nightstands-nsyl0889-acr-64_600.jpg&quot;);
                            background-size: cover;
                            background-position-x: center;
                        ">
                        <a
                            href="#"
                            class="btn bg-color text-white rounded-pill px-3 py-1 position-absolute top-0 start-0 m-2">
                            50% off
                        </a>
                        <div class="product-icons position-absolute top-0 end-0 m-2 d-flex flex-column gap-2">
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-heart text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-arrows-angle-expand text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-bag text-black mt-1 iconBold"></i
                            ></a>
                        </div>
                        <div class="flex-grow-1 d-flex align-items-center justify-content-center"></div>
                        <div
                            class="countdown bg-warning text-dark d-flex align-items-center justify-content-around px-3 py-3 rounded-3 shadow-sm">
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="days">05</span>
                                <span class="fw-normal"><small>Days</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="hours">12</span>
                                <span class="fw-normal"><small>Hours</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="mins">30</span>
                                <span class="fw-normal"><small>Mins</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="secs">25</span>
                                <span class="fw-normal"><small>Sec</small></span>
                            </div>
                        </div>
                    </div>
                    <div class="p-3">
                        <div class="d-flex justify-content-between lh-1">
                            <small class="text-muted">Nightstand</small>
                            <div class="d-flex align-items-center mb-2">
                                <span class="text-black me-2"><i class="bi bi-star-fill text-warning"></i> 4.9</span>
                            </div>
                        </div>
                        <h6 class="fw-bold mb-1">Wooden Nightstand</h6>
                        <div>
                            <span class="fw-bold">$36.00</span>
                            <span class="text-muted text-decoration-line-through ms-2">$72.00</span>
                        </div>
                    </div>
                </div>
                <div class="card border-0 rounded-4 shadow-sm flex-shrink-0" style="width: 300px">
                    <!-- Inner box -->
                    <div
                        class="product-box bg-light rounded-4 p-2 position-relative d-flex flex-column overflow-hidden"
                        style="
                            height: 350px;
                            background-image: url(&quot;https://m.media-amazon.com/images/I/71EPKMTMRIL._UF894,1000_QL80_.jpg&quot;);
                            background-size: cover;
                            background-position-x: center;
                        ">
                        <a
                            href="#"
                            class="btn bg-color text-white rounded-pill px-3 py-1 position-absolute top-0 start-0 m-2">
                            50% off
                        </a>
                        <div class="product-icons position-absolute top-0 end-0 m-2 d-flex flex-column gap-2">
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-heart text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-arrows-angle-expand text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-bag text-black mt-1 iconBold"></i
                            ></a>
                        </div>
                        <div class="flex-grow-1 d-flex align-items-center justify-content-center"></div>
                        <div
                            class="countdown bg-warning text-dark d-flex align-items-center justify-content-around px-3 py-3 rounded-3 shadow-sm">
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="days">05</span>
                                <span class="fw-normal"><small>Days</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="hours">12</span>
                                <span class="fw-normal"><small>Hours</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="mins">30</span>
                                <span class="fw-normal"><small>Mins</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="secs">25</span>
                                <span class="fw-normal"><small>Sec</small></span>
                            </div>
                        </div>
                    </div>
                    <div class="p-3">
                        <div class="d-flex justify-content-between lh-1">
                            <small class="text-muted">Cabinet</small>
                            <div class="d-flex align-items-center mb-2">
                                <span class="text-black me-2"><i class="bi bi-star-fill text-warning"></i> 4.8</span>
                            </div>
                        </div>
                        <h6 class="fw-bold mb-1">TV Stand</h6>
                        <div>
                            <span class="fw-bold">$90.00</span>
                            <span class="text-muted text-decoration-line-through ms-2">$180.00</span>
                        </div>
                    </div>
                </div>
                <div class="card border-0 rounded-4 shadow-sm flex-shrink-0" style="width: 300px">
                    <!-- Inner box -->
                    <div
                        class="product-box bg-light rounded-4 p-2 position-relative d-flex flex-column overflow-hidden"
                        style="
                            height: 350px;
                            background-image: url(&quot;https://rukminim2.flixcart.com/image/850/1000/xif0q/bean-bag/h/y/t/xxxl-beanbag-beige-3xl-swiner-original-imagngtndfgjyfzp.jpeg?q=90&crop=false&quot;);
                            background-size: cover;
                            background-position-x: center;
                        ">
                        <a
                            href="#"
                            class="btn bg-color text-white rounded-pill px-3 py-1 position-absolute top-0 start-0 m-2">
                            50% off
                        </a>
                        <div class="product-icons position-absolute top-0 end-0 m-2 d-flex flex-column gap-2">
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-heart text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-arrows-angle-expand text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-bag text-black mt-1 iconBold"></i
                            ></a>
                        </div>
                        <div class="flex-grow-1 d-flex align-items-center justify-content-center"></div>
                        <div
                            class="countdown bg-warning text-dark d-flex align-items-center justify-content-around px-3 py-3 rounded-3 shadow-sm">
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="days">05</span>
                                <span class="fw-normal"><small>Days</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="hours">12</span>
                                <span class="fw-normal"><small>Hours</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="mins">30</span>
                                <span class="fw-normal"><small>Mins</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="secs">25</span>
                                <span class="fw-normal"><small>Sec</small></span>
                            </div>
                        </div>
                    </div>
                    <div class="p-3">
                        <div class="d-flex justify-content-between lh-1">
                            <small class="text-muted">Chair</small>
                            <div class="d-flex align-items-center mb-2">
                                <span class="text-black me-2"><i class="bi bi-star-fill text-warning"></i> 4.5</span>
                            </div>
                        </div>
                        <h6 class="fw-bold mb-1">Bean Bag</h6>
                        <div>
                            <span class="fw-bold">$40.00</span>
                            <span class="text-muted text-decoration-line-through ms-2">$80.00</span>
                        </div>
                    </div>
                </div>
                <div class="card border-0 rounded-4 shadow-sm flex-shrink-0" style="width: 300px">
                    <!-- Inner box -->
                    <div
                        class="product-box bg-light rounded-4 p-2 position-relative d-flex flex-column overflow-hidden"
                        style="
                            height: 350px;
                            background-image: url(&quot;https://d.media.kavehome.com/image/upload/w_900,c_fill,ar_0.8,g_auto,f_auto/v1709212931/ambiences/A000001912_4.jpg&quot;);
                            background-size: cover;
                            background-position-x: center;
                        ">
                        <a
                            href="#"
                            class="btn bg-color text-white rounded-pill px-3 py-1 position-absolute top-0 start-0 m-2">
                            50% off
                        </a>
                        <div class="product-icons position-absolute top-0 end-0 m-2 d-flex flex-column gap-2">
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-heart text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-arrows-angle-expand text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-bag text-black mt-1 iconBold"></i
                            ></a>
                        </div>
                        <div class="flex-grow-1 d-flex align-items-center justify-content-center"></div>
                        <div
                            class="countdown bg-warning text-dark d-flex align-items-center justify-content-around px-3 py-3 rounded-3 shadow-sm">
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="days">05</span>
                                <span class="fw-normal"><small>Days</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="hours">12</span>
                                <span class="fw-normal"><small>Hours</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="mins">30</span>
                                <span class="fw-normal"><small>Mins</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="secs">25</span>
                                <span class="fw-normal"><small>Sec</small></span>
                            </div>
                        </div>
                    </div>
                    <div class="p-3">
                        <div class="d-flex justify-content-between lh-1">
                            <small class="text-muted">Table</small>
                            <div class="d-flex align-items-center mb-2">
                                <span class="text-black me-2"><i class="bi bi-star-fill text-warning"></i> 4.9</span>
                            </div>
                        </div>
                        <h6 class="fw-bold mb-1">Side Table</h6>
                        <div>
                            <span class="fw-bold">$35.00</span>
                            <span class="text-muted text-decoration-line-through ms-2">$90.00</span>
                        </div>
                    </div>
                </div>
                <div class="card border-0 rounded-4 shadow-sm flex-shrink-0" style="width: 300px">
                    <!-- Inner box -->
                    <div
                        class="product-box bg-light rounded-4 p-2 position-relative d-flex flex-column overflow-hidden"
                        style="
                            height: 350px;
                            background-image: url(&quot;https://m.media-amazon.com/images/I/91LbFQj4BzL.jpg&quot;);
                            background-size: cover;
                            background-position-x: center;
                        ">
                        <a
                            href="#"
                            class="btn bg-color text-white rounded-pill px-3 py-1 position-absolute top-0 start-0 m-2">
                            50% off
                        </a>
                        <div class="product-icons position-absolute top-0 end-0 m-2 d-flex flex-column gap-2">
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-heart text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-arrows-angle-expand text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-bag text-black mt-1 iconBold"></i
                            ></a>
                        </div>
                        <div class="flex-grow-1 d-flex align-items-center justify-content-center"></div>
                        <div
                            class="countdown bg-warning text-dark d-flex align-items-center justify-content-around px-3 py-3 rounded-3 shadow-sm">
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="days">05</span>
                                <span class="fw-normal"><small>Days</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="hours">12</span>
                                <span class="fw-normal"><small>Hours</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="mins">30</span>
                                <span class="fw-normal"><small>Mins</small></span>
                            </div>
                            <div class="fw-bold fs-5">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <span class="secs">25</span>
                                <span class="fw-normal"><small>Sec</small></span>
                            </div>
                        </div>
                    </div>
                    <div class="p-3">
                        <div class="d-flex justify-content-between lh-1">
                            <small class="text-muted">Hybrid</small>
                            <div class="d-flex align-items-center mb-2">
                                <span class="text-black me-2"><i class="bi bi-star-fill text-warning"></i> 5.0</span>
                            </div>
                        </div>
                        <h6 class="fw-bold mb-1">Ottoman</h6>
                        <div>
                            <span class="fw-bold">$100.00</span>
                            <span class="text-muted text-decoration-line-through ms-2">$200.00</span>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-center flex-shrink-0 ms-4">
                    <div class="spinner-border text-warning" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </section>
        <section class="sale default-container mt-5">
            <div class="row">
                <div class="col-6">
                    <div
                        class="bg-light border rounded-4 d-flex flex-column justify-content-center"
                        style="height: 500px">
                        <h1 class="text-black text-center">Flash <span class="color">Sale!</span></h1>
                        <p class="text-muted text-center">Get 25% off - Limited Time Offer!</p>
                        <div
                            class="sales-countdown text-dark d-flex align-items-center justify-content-around px-5 py-3">
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <h1 class="days">04</h1>
                                <p class="m-0 fs-6 fw-normal text-muted text-center">Days</p>
                            </div>
                            <div class="fw-bold fs-4">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <h1 class="hours">14</h1>
                                <p class="m-0 fs-6 fw-normal text-muted text-center">Hours</p>
                            </div>
                            <div class="fw-bold fs-4">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <h1 class="mins">48</h1>
                                <p class="m-0 fs-6 fw-normal text-muted text-center">Minutes</p>
                            </div>
                            <div class="fw-bold fs-4">:</div>
                            <div class="fw-bold d-flex flex-column lh-sm">
                                <h1 class="secs">18</h1>
                                <p class="m-0 fs-6 fw-normal text-muted text-center">Seconds</p>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center align-items-center gap-5 mt-5">
                            <a href="#" class="btn border text-white bg-color rounded-pill px-4 py-2"
                                >Shop Now <i class="bi bi-arrow-right text-white ps-1"></i
                            ></a>
                        </div>
                    </div>
                </div>
                <div class="col-3">
                    <div
                        class="bg-light border rounded-4 d-flex flex-column justify-content-center p-2"
                        style="
                            height: 500px;
                            background-image: url(&quot;https://largelifedesigns.com/wp-content/uploads/2025/03/IMG-20240712-WA00323-400x457.jpg&quot;);
                            background-size: cover;
                            background-position-x: center;
                        ">
                        <div
                            class="border bg-transparent border-white border-2 rounded-3 d-flex flex-column justify-content-center"
                            style="height: 500px"></div>
                    </div>
                </div>
                <div class="col-3">
                    <div
                        class="bg-light border rounded-4 d-flex flex-column justify-content-center p-2"
                        style="
                            height: 500px;
                            background-image: url(&quot;https://images-na.ssl-images-amazon.com/images/I/816SyES5Q0L._UL500_.jpg&quot;);
                            background-size: cover;
                            background-position-x: center;
                        ">
                        <div
                            class="border border-2 bg-transparent border-white rounded-3 d-flex flex-column justify-content-center"
                            style="height: 500px"></div>
                    </div>
                </div>
            </div>
        </section>
        <section class="deals default-container mt-5">
            <div class="d-flex">
                <i class="bi bi-arrow-right text-warning me-2"></i>
                <p class="text-dark text-center m-0 fs-6">Deals</p>
            </div>
            <div class="d-flex justify-content-between">
                <h2 class="color fw-medium m-0">Deals<span class="text-black"> of the Day</span></h2>
                <p style="width: 600px" class="text-muted">
                    sit amet, consectetur adipisicing elit. Magnam hic quo saepe similique repellendus nostrum, a,
                    veritatis quos numquam architecto fuga, ipsa qui.
                </p>
            </div>
            <div class="wrapper d-flex overflow-x-scroll gap-4 mt-4">
                <div
                    class="card border rounded-4 bg-white shadow-sm p-2 d-flex justify-content-between flex-row gap-3 flex-shrink-0"
                    style="width: 480px; height: fit-content">
                    <div
                        class="deal-box rounded-4 p-2 d-flex flipped"
                        style="
                            height: 320px;
                            width: 270px;
                            background-image: url(&quot;https://s.alicdn.com/@sc04/kf/H443e7da2df7b42c59346cc451f67b73eb/CJSmart-Home-Dual-Motor-Power-Recliner-Chair-Variable-Height-Living-Room-Lift-with-High-Low-Positioning-Parallel-Lift.jpg&quot;);
                            background-size: cover;
                            background-position: center;
                        ">
                        <div class="">
                            <a href="#" class="btn bg-color text-white rounded-pill px-3 py-1"> 30% off </a>
                        </div>
                        <div class="ms-auto" style="width: fit-content">
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center mb-2"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-heart text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center mb-2"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-arrows-angle-expand text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center mb-2"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-bag text-black mt-1 iconBold"></i
                            ></a>
                        </div>
                    </div>
                    <div class="deal-box p-2 d-flex align-items-center" style="height: 320px; width: 260px">
                        <div class="mt-5">
                            <div class="d-flex justify-content-between lh-1">
                                <small class="text-muted">Chair</small>
                                <div class="d-flex align-items-center mb-2"></div>
                            </div>

                            <div class="mb-3 lh-1 mt-2">
                                <h6 class="fw-bold mb-2">Recliner Chair Steel</h6>
                                <span class="fw-medium lead">$105.00</span>
                                <span class="text-muted text-decoration-line-through ms-2 lead">$150.00</span>
                            </div>
                            <span class="text-black"><i class="bi bi-star-fill text-warning"></i> 5.0</span>
                            <p class="text-muted mt-2">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Maiores inventore, incidunt
                                labore quam!
                            </p>
                            <p href="#" class="btn color p-0 mt-2">Shop Now <i class="bi bi-arrow-right color"></i></p>
                        </div>
                    </div>
                </div>
                <div
                    class="card border rounded-4 bg-white shadow-sm p-2 d-flex justify-content-between flex-row gap-3 flex-shrink-0"
                    style="width: 480px; height: fit-content">
                    <div
                        class="deal-box bg-light rounded-4 p-2 d-flex"
                        style="
                            height: 320px;
                            width: 270px;
                            background-image: url(&quot;https://img-us.aosomcdn.com/thumbnail/100/n0/product/2025/02/18/odW1e219518f73712.jpg&quot;);
                            background-size: cover;
                            background-position: center;
                        ">
                        <div class="">
                            <a href="#" class="btn bg-color text-white rounded-pill px-3 py-1"> 30% off </a>
                        </div>
                        <div class="ms-auto" style="width: fit-content">
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center mb-2"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-heart text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center mb-2"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-arrows-angle-expand text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center mb-2"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-bag text-black mt-1 iconBold"></i
                            ></a>
                        </div>
                    </div>
                    <div class="deal-box p-2 d-flex align-items-center" style="height: 320px; width: 260px">
                        <div class="mt-5">
                            <div class="d-flex justify-content-between lh-1">
                                <small class="text-muted">Chair</small>
                                <div class="d-flex align-items-center mb-2"></div>
                            </div>

                            <div class="mb-3 lh-1 mt-2">
                                <h6 class="fw-bold mb-2">Recliner Chair Wood</h6>
                                <span class="fw-medium lead">$80.00</span>
                                <span class="text-muted text-decoration-line-through ms-2 lead">$100.00</span>
                            </div>
                            <span class="text-black"><i class="bi bi-star-fill text-warning"></i> 5.0</span>
                            <p class="text-muted mt-2">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Maiores inventore, incidunt
                                labore quam!
                            </p>
                            <p href="#" class="btn color p-0 mt-2">Shop Now <i class="bi bi-arrow-right color"></i></p>
                        </div>
                    </div>
                </div>
                <div
                    class="card border rounded-4 bg-white shadow-sm p-2 d-flex justify-content-between flex-row gap-3 flex-shrink-0"
                    style="width: 480px; height: fit-content">
                    <div
                        class="deal-box bg-light rounded-4 p-2 d-flex"
                        style="
                            height: 320px;
                            width: 270px;
                            background-image: url(&quot;https://m.media-amazon.com/images/I/61lxQTPdc7L.jpg&quot;);
                            background-size: cover;
                            background-position: 230px center;
                        ">
                        <div class="">
                            <a href="#" class="btn bg-color text-white rounded-pill px-3 py-1"> 30% off </a>
                        </div>
                        <div class="ms-auto" style="width: fit-content">
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center mb-2"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-heart text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center mb-2"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-arrows-angle-expand text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center mb-2"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-bag text-black mt-1 iconBold"></i
                            ></a>
                        </div>
                    </div>
                    <div class="deal-box p-2 d-flex align-items-center" style="height: 320px; width: 260px">
                        <div class="mt-5">
                            <div class="d-flex justify-content-between lh-1">
                                <small class="text-muted">Chair</small>
                                <div class="d-flex align-items-center mb-2"></div>
                            </div>

                            <div class="mb-3 lh-1 mt-2">
                                <h6 class="fw-bold mb-2">Recliner Chair Leather Lounge Sofa</h6>
                                <span class="fw-medium lead">$100.00</span>
                                <span class="text-muted text-decoration-line-through ms-2 lead">$120.00</span>
                            </div>
                            <span class="text-black"><i class="bi bi-star-fill text-warning"></i> 5.0</span>
                            <p class="text-muted mt-2">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Maiores inventore, incidunt
                                labore quam!
                            </p>
                            <p href="#" class="btn color p-0 mt-2">Shop Now <i class="bi bi-arrow-right color"></i></p>
                        </div>
                    </div>
                </div>
                <div
                    class="card border rounded-4 bg-white shadow-sm p-2 d-flex justify-content-between flex-row gap-3 flex-shrink-0"
                    style="width: 480px; height: fit-content">
                    <div
                        class="deal-box bg-light rounded-4 p-2 d-flex"
                        style="
                            height: 320px;
                            width: 270px;
                            background-image: url(&quot;https://www.tjhughes.co.uk/cdn/shop/products/1643881844-49381400_1200x.jpg?v=1646679462&quot;);
                            background-size: cover;
                            background-position: center;
                        ">
                        <div class="">
                            <a href="#" class="btn bg-color text-white rounded-pill px-3 py-1"> 30% off </a>
                        </div>
                        <div class="ms-auto" style="width: fit-content">
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center mb-2"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-heart text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center mb-2"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-arrows-angle-expand text-black mt-1 iconBold"></i
                            ></a>
                            <a
                                href="#"
                                class="btn bg-white border-0 rounded-circle d-flex align-items-center justify-content-center mb-2"
                                style="height: 35px; width: 35px"
                                ><i class="bi bi-bag text-black mt-1 iconBold"></i
                            ></a>
                        </div>
                    </div>
                    <div class="deal-box p-2 d-flex align-items-center" style="height: 320px; width: 260px">
                        <div class="mt-5">
                            <div class="d-flex justify-content-between lh-1">
                                <small class="text-muted">Chair</small>
                                <div class="d-flex align-items-center mb-2"></div>
                            </div>

                            <div class="mb-3 lh-1 mt-2">
                                <h6 class="fw-bold mb-2">Power Lift Chair Electric Rise Recliner</h6>
                                <span class="fw-medium lead">$50.00</span>
                                <span class="text-muted text-decoration-line-through ms-2 lead">$80.00</span>
                            </div>
                            <span class="text-black"><i class="bi bi-star-fill text-warning"></i> 5.0</span>
                            <p class="text-muted mt-2">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Maiores inventore, incidunt
                                labore quam!
                            </p>
                            <p href="#" class="btn color p-0 mt-2">Shop Now <i class="bi bi-arrow-right color"></i></p>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-center flex-shrink-0 mx-4">
                    <div class="spinner-border text-warning" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </section>
        <section class="section-5">
            <div class="default-container">
                <div class="row g-4">
                    <div class="col-6">
                        <div class="border bg-light rounded-4 p-5 g-chair" style="height: 360px">
                            <p class="text-black">Flat 20% Discount</p>
                            <h2 class="text-black">Latest Gaming <br />Chairs</h2>
                            <p class="text-muted mt-3" style="width: 290px">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptatum, deleniti
                                doloribus.
                            </p>
                            <a href="#" class="btn border text-white bg-color rounded-pill px-4 py-2 mt-3"
                                >Shop Now <i class="bi bi-arrow-right text-white ps-1"></i
                            ></a>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-warning rounded-4 p-5 w-chair" style="height: 360px">
                            <p class="text-black">Flat 15% Discount</p>
                            <h2 class="text-black">Wooden Chair <br />Collection</h2>
                            <p class="text-muted mt-3" style="width: 290px">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptatum, deleniti
                                doloribus.
                            </p>
                            <a href="#" class="btn text-white bg-color rounded-pill px-4 py-2 mt-3"
                                >Shop Now <i class="bi bi-arrow-right text-white ps-1"></i
                            ></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="section-6">
            <div class="default-container bg-light mt-5 d-flex flex-column justify-content-center" style="height: 75vh">
                <div class="d-flex justify-content-center">
                    <i class="bi bi-arrow-right text-warning me-2"></i>
                    <p class="text-dark text-center m-0 fs-6">Testimonial</p>
                </div>
                <h2 class="text-dark text-center fw-medium m-0">What<span class="color"> Our Clients Say</span></h2>
                <div id="feedbackCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
                    <div class="carousel-inner">
                        <!-- First Slide -->
                        <div class="carousel-item active">
                            <div class="row">
                                <div class="col-6">
                                    <div class="bg-white rounded-5 mt-5" style="height: 330px">
                                        <div class="d-flex gap-4">
                                            <div
                                                class="bg-color rounded-end-circle rounded-top-5 d-flex justify-content-center align-items-center"
                                                style="height: 170px; width: 170px">
                                                <div
                                                    class="feedback-profile1 rounded-circle overflow-hidden bg-warning d-flex align-items-center justify-content-center border border-white border-2 me-2"
                                                    style="height: 125px; width: 125px"></div>
                                            </div>
                                            <div class="mt-5">
                                                <h6 class="text-black">Ava Mitchell</h6>
                                                <p class="text-muted m-0">Marketing Director</p>
                                                <div class="stars d-flex gap-2 mt-1 align-items-center">
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <span class="fw-medium me-2">5.0</span>
                                                </div>
                                            </div>
                                            <div
                                                class="bg-light rounded-circle ms-auto mt-5 me-4 d-flex align-items-center justify-content-center"
                                                style="height: 75px; width: 75px">
                                                <i class="bi bi-quote color fs-1"></i>
                                            </div>
                                        </div>
                                        <p class="text-muted px-4 pt-5 fs-6">
                                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Harum quos
                                            doloremque mollitia quo soluta ex veniam perspiciatis dignissimos impedit
                                            sed, totam tempore quidem, alias illum maiores, recusandae accusantium
                                            quaerat cupiditate.
                                        </p>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="bg-white rounded-5 mt-5" style="height: 330px">
                                        <div class="d-flex gap-4">
                                            <div
                                                class="bg-color rounded-end-circle rounded-top-5 d-flex justify-content-center align-items-center"
                                                style="height: 170px; width: 170px">
                                                <div
                                                    class="feedback-profile1b rounded-circle overflow-hidden bg-warning d-flex align-items-center justify-content-center border border-white border-2 bg-warning me-2"
                                                    style="height: 125px; width: 125px"></div>
                                            </div>
                                            <div class="mt-5">
                                                <h6 class="text-black">Jordan Blake</h6>
                                                <p class="text-muted m-0">IT Consultant</p>
                                                <div class="stars d-flex gap-2 mt-1 align-items-center">
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <span class="fw-medium me-2">5.0</span>
                                                </div>
                                            </div>
                                            <div
                                                class="bg-light rounded-circle ms-auto mt-5 me-4 d-flex align-items-center justify-content-center"
                                                style="height: 75px; width: 75px">
                                                <i class="bi bi-quote color fs-1"></i>
                                            </div>
                                        </div>
                                        <p class="text-muted px-4 pt-5 fs-6">
                                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Harum quos
                                            doloremque mollitia quo soluta ex veniam perspiciatis dignissimos impedit
                                            sed, totam tempore quidem, alias illum maiores, recusandae accusantium
                                            quaerat cupiditate.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Second Slide -->
                        <div class="carousel-item">
                            <div class="row">
                                <div class="col-6">
                                    <div class="bg-white rounded-5 mt-5" style="height: 330px">
                                        <div class="d-flex gap-4">
                                            <div
                                                class="bg-color rounded-end-circle rounded-top-5 d-flex justify-content-center align-items-center"
                                                style="height: 170px; width: 170px">
                                                <div
                                                    class="feedback-profile2a rounded-circle overflow-hidden bg-warning d-flex align-items-center justify-content-center border border-white border-2 me-2"
                                                    style="height: 125px; width: 125px"></div>
                                            </div>
                                            <div class="mt-5">
                                                <h6 class="text-black">Leslie Alexander</h6>
                                                <p class="text-muted m-0">Architecture</p>
                                                <div class="stars d-flex gap-2 mt-1 align-items-center">
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <span class="fw-medium me-2">5.0</span>
                                                </div>
                                            </div>
                                            <div
                                                class="bg-light rounded-circle ms-auto mt-5 me-4 d-flex align-items-center justify-content-center"
                                                style="height: 75px; width: 75px">
                                                <i class="bi bi-quote color fs-1"></i>
                                            </div>
                                        </div>
                                        <p class="text-muted px-4 pt-5 fs-6">
                                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Harum quos
                                            doloremque mollitia quo soluta ex veniam perspiciatis dignissimos impedit
                                            sed, totam tempore quidem, alias illum maiores, recusandae accusantium
                                            quaerat cupiditate.
                                        </p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-white rounded-5 mt-5" style="height: 330px">
                                        <div class="d-flex gap-4">
                                            <div
                                                class="bg-color rounded-end-circle rounded-top-5 d-flex justify-content-center align-items-center"
                                                style="height: 170px; width: 170px">
                                                <div
                                                    class="feedback-profile2b rounded-circle overflow-hidden bg-warning d-flex align-items-center justify-content-center border border-white border-2 bg-warning me-2"
                                                    style="height: 125px; width: 125px"></div>
                                            </div>
                                            <div class="mt-5">
                                                <h6 class="text-black">Jenny Wilson</h6>
                                                <p class="text-muted m-0">Interior Designer</p>
                                                <div class="stars d-flex gap-2 mt-1 align-items-center">
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <span class="fw-medium me-2">5.0</span>
                                                </div>
                                            </div>
                                            <div
                                                class="bg-light rounded-circle ms-auto mt-5 me-4 d-flex align-items-center justify-content-center"
                                                style="height: 75px; width: 75px">
                                                <i class="bi bi-quote color fs-1"></i>
                                            </div>
                                        </div>
                                        <p class="text-muted px-4 pt-5 fs-6">
                                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Harum quos
                                            doloremque mollitia quo soluta ex veniam perspiciatis dignissimos impedit
                                            sed, totam tempore quidem, alias illum maiores, recusandae accusantium
                                            quaerat cupiditate.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Third Slide -->
                        <div class="carousel-item">
                            <div class="row">
                                <div class="col-6">
                                    <div class="bg-white rounded-5 mt-5" style="height: 330px">
                                        <div class="d-flex gap-4">
                                            <div
                                                class="bg-color rounded-end-circle rounded-top-5 d-flex justify-content-center align-items-center"
                                                style="height: 170px; width: 170px">
                                                <div
                                                    class="feedback-profile3a rounded-circle overflow-hidden bg-warning d-flex align-items-center justify-content-center border border-white border-2 me-2"
                                                    style="height: 125px; width: 125px"></div>
                                            </div>
                                            <div class="mt-5">
                                                <h6 class="text-black">Marcus Reed</h6>
                                                <p class="text-muted m-0">Interior Designer</p>
                                                <div class="stars d-flex gap-2 mt-1 align-items-center">
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <span class="fw-medium me-2">5.0</span>
                                                </div>
                                            </div>
                                            <div
                                                class="bg-light rounded-circle ms-auto mt-5 me-4 d-flex align-items-center justify-content-center"
                                                style="height: 75px; width: 75px">
                                                <i class="bi bi-quote color fs-1"></i>
                                            </div>
                                        </div>
                                        <p class="text-muted px-4 pt-5 fs-6">
                                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Harum quos
                                            doloremque mollitia quo soluta ex veniam perspiciatis dignissimos impedit
                                            sed, totam tempore quidem, alias illum maiores, recusandae accusantium
                                            quaerat cupiditate.
                                        </p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-white rounded-5 mt-5" style="height: 330px">
                                        <div class="d-flex gap-4">
                                            <div
                                                class="bg-color rounded-end-circle rounded-top-5 d-flex justify-content-center align-items-center"
                                                style="height: 170px; width: 170px">
                                                <div
                                                    class="feedback-profile3b rounded-circle overflow-hidden bg-warning d-flex align-items-center justify-content-center border border-white border-2 bg-warning me-2"
                                                    style="height: 125px; width: 125px"></div>
                                            </div>
                                            <div class="mt-5">
                                                <h6 class="text-black">Ethan Cole</h6>
                                                <p class="text-muted m-0">Product Manager</p>
                                                <div class="stars d-flex gap-2 mt-1 align-items-center">
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <i class="bi bi-star-fill text-warning fs-5"></i>
                                                    <span class="fw-medium me-2">5.0</span>
                                                </div>
                                            </div>
                                            <div
                                                class="bg-light rounded-circle ms-auto mt-5 me-4 d-flex align-items-center justify-content-center"
                                                style="height: 75px; width: 75px">
                                                <i class="bi bi-quote color fs-1"></i>
                                            </div>
                                        </div>
                                        <p class="text-muted px-4 pt-5 fs-6">
                                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Harum quos
                                            doloremque mollitia quo soluta ex veniam perspiciatis dignissimos impedit
                                            sed, totam tempore quidem, alias illum maiores, recusandae accusantium
                                            quaerat cupiditate.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="carousel-indicators position-static mt-5">
                        <button
                            type="button"
                            data-bs-target="#feedbackCarousel"
                            data-bs-slide-to="0"
                            class="active"
                            aria-current="true"
                            aria-label="Slide 1"></button>
                        <button
                            type="button"
                            data-bs-target="#feedbackCarousel"
                            data-bs-slide-to="1"
                            aria-label="Slide 2"></button>
                        <button
                            type="button"
                            data-bs-target="#feedbackCarousel"
                            data-bs-slide-to="2"
                            aria-label="Slide 3"></button>
                    </div>
                </div>
            </div>
        </section>
        <section class="section-7">
            <div class="default-container bg-white" style="height: 80vh">
                <div class="d-flex mt-3">
                    <i class="bi bi-arrow-right text-warning me-2"></i>
                    <p class="text-dark m-0 fs-6">News and Blogs</p>
                </div>
                <div class="d-flex justify-content-between">
                    <h2 class="text-black fw-medium m-0 lh-2 mt-3">
                        Our Lastest <br /><span class="color"> News &amp; Blogs </span>
                    </h2>
                    <div class="mt-5">
                        <a href="#" class="btn border text-white bg-color rounded-pill px-4 py-2">View All Blogs</a>
                    </div>
                </div>
                <div class="d-flex mt-4 align-items-center justify-content-between">
                    <div class="">
                        <div
                            class="card border-0 rounded-4 shadow-sm flex-shrink-0 flex-grow-0 me-2"
                            style="width: 400px">
                            <!-- Inner box -->
                            <div
                                class="product-box bg-light rounded-4 d-flex flex-column align-items-center flex-column-reverse"
                                style="
                                    height: 250px;
                                    background-image: url(&quot;https://st.hzcdn.com/simgs/97910d6b0407c3d1_14-0485/_.jpg&quot;);
                                    background-size: cover;
                                    background-position-x: center;
                                ">
                                <div
                                    class="bg-warning border border-2 border-white rounded-top-4"
                                    style="height: 40px; width: 180px">
                                    <p class="text-black text-center mt-2 fs-6">12 April 2025</p>
                                </div>
                            </div>
                            <div class="ps-3 mt-4">
                                <h6 class="fw-bold mb-1">Furniture Trend 2025:</h6>
                                <h6 class="fw-bold mb-1">What's Hot and What's Not</h6>
                            </div>
                            <p class="text-muted ps-3">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quae alias necessitatibus
                                doloribus voluptates, quasi quaerat.
                            </p>
                            <p class="text-muted ps-3">
                                <a href="#" class="color fw-medium">Read More</a>
                            </p>
                        </div>
                    </div>
                    <div class="">
                        <div class="card border-0 rounded-4 shadow-sm flex-shrink-0 me-1" style="width: 400px">
                            <!-- Inner box -->
                            <div
                                class="product-box bg-light rounded-4 d-flex flex-column align-items-center flex-column-reverse"
                                style="
                                    height: 250px;
                                    background-image: url(&quot;https://images.unsplash.com/photo-1631679706909-1844bbd07221?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8bGl2aW5nJTIwcm9vbXxlbnwwfHwwfHx8MA%3D%3D&quot;);
                                    background-size: cover;
                                    background-position-x: center;
                                ">
                                <div
                                    class="bg-warning border border-2 border-white rounded-top-4"
                                    style="height: 40px; width: 180px">
                                    <p class="text-black text-center mt-2 fs-6">15 April 2025</p>
                                </div>
                            </div>
                            <div class="ps-3 mt-4">
                                <h6 class="fw-bold mb-1">The Ultimate Guide to</h6>
                                <h6 class="fw-bold mb-1">Trending Living Room Design</h6>
                            </div>
                            <p class="text-muted ps-3">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quae alias necessitatibus
                                doloribus voluptates, quasi quaerat.
                            </p>
                            <p class="text-muted ps-3">
                                <a href="#" class="color fw-medium">Read More</a>
                            </p>
                        </div>
                    </div>
                    <div class="">
                        <div class="card border-0 rounded-4 shadow-sm flex-shrink-0 me-1" style="width: 400px">
                            <!-- Inner box -->
                            <div
                                class="product-box bg-light rounded-4 d-flex flex-column align-items-center flex-column-reverse"
                                style="
                                    height: 250px;
                                    background-image: url(&quot;https://img-us.aosomcdn.com/thumbnail/100/n0/product/2023/06/02/gNK90f1887dc48e5f.jpg&quot;);
                                    background-size: cover;
                                    background-position-x: center;
                                ">
                                <div
                                    class="bg-warning border border-2 border-white rounded-top-4"
                                    style="height: 40px; width: 180px">
                                    <p class="text-black text-center mt-2 fs-6">14 April 2025</p>
                                </div>
                            </div>
                            <div class="ps-3 mt-4">
                                <h6 class="fw-bold mb-1">The Ultimate Guide to</h6>
                                <h6 class="fw-bold mb-1">Choosing the prefect Sofa</h6>
                            </div>
                            <p class="text-muted ps-3">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quae alias necessitatibus
                                doloribus voluptates, quasi quaerat.
                            </p>
                            <p class="text-muted ps-3">
                                <a href="#" class="color fw-medium">Read More</a>
                            </p>
                        </div>
                    </div>
                    <div class="">
                        <div class="card border-0 rounded-4 shadow-sm flex-shrink-0 me-1" style="width: 400px">
                            <!-- Inner box -->
                            <div
                                class="product-box bg-light rounded-4 d-flex flex-column align-items-center flex-column-reverse"
                                style="
                                    height: 250px;
                                    background-image: url(&quot;https://brabbu.com/blog/wp-content/uploads/2021/12/Furniture-Trends-Dining-Room-Tables-To-Fill-Your-Home-With-Style.jpg&quot;);
                                    background-size: cover;
                                    background-position-x: center;
                                    background-repeat: no-repeat;
                                ">
                                <div
                                    class="bg-warning border border-2 border-white rounded-top-4"
                                    style="height: 40px; width: 180px">
                                    <p class="text-black text-center mt-2 fs-6">12 April 2025</p>
                                </div>
                            </div>
                            <div class="ps-3 mt-4">
                                <h6 class="fw-bold mb-1">Choosing the Right Dining</h6>
                                <h6 class="fw-bold mb-1">Table for YOur Lifestyle</h6>
                            </div>
                            <p class="text-muted ps-3">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quae alias necessitatibus
                                doloribus voluptates, quasi quaerat.
                            </p>
                            <p class="text-muted ps-3">
                                <a href="#" class="color fw-medium">Read More</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="section-8">
            <div class="default-container bg-light d-flex flex-column justify-content-center" style="height: 80vh">
                <div class="d-flex mt-3 justify-content-center">
                    <i class="bi bi-arrow-right text-warning me-2"></i>
                    <p class="text-dark m-0 fs-6">Follow us</p>
                </div>
                <h2 class="text-dark text-center fw-medium m-0">Follow<span class="color"> Us On Instagram</span></h2>
                <div class="overflow-x-scroll wrapper d-flex gap-4 mt-5">
                    <div
                        class="card border-0 rounded-4 shadow-sm flex-shrink-0 overflow-hidden bg-danger"
                        style="
                            width: 340px;
                            height: 350px;
                            background: url(&quot;https://images.pexels.com/photos/1457842/pexels-photo-1457842.jpeg?cs=srgb&dl=pexels-jvdm-1457842.jpg&fm=jpg&quot;)
                                center/cover no-repeat;
                            position: relative;
                        ">
                        <!-- Overlay -->
                        <div class="overlay d-flex justify-content-center align-items-center">
                            <i class="bi bi-instagram fs-1 text-white"></i>
                        </div>
                    </div>
                    <div
                        class="card border-0 rounded-4 shadow-sm flex-shrink-0 overflow-hidden bg-danger"
                        style="
                            width: 340px;
                            height: 350px;
                            background: url(&quot;https://rnb.scene7.com/is/image/roomandboard/metro_505736_25e?size=2400,2400&scl=1&quot;)
                                center/cover no-repeat;
                            position: relative;
                        ">
                        <!-- Overlay -->
                        <div class="overlay d-flex justify-content-center align-items-center">
                            <i class="bi bi-instagram fs-1 text-white"></i>
                        </div>
                    </div>
                    <div
                        class="card border-0 rounded-4 shadow-sm flex-shrink-0 overflow-hidden bg-danger"
                        style="
                            width: 340px;
                            height: 350px;
                            background: url(&quot;https://media.istockphoto.com/id/1990444472/photo/scandinavian-style-cozy-living-room-interior.jpg?s=612x612&w=0&k=20&c=qgzrs_4vKDrOVo6gVc0EVb9-PziE-REbV9DcM5ZAfig=&quot;)
                                center/cover no-repeat;
                            position: relative;
                        ">
                        <!-- Overlay -->
                        <div class="overlay d-flex justify-content-center align-items-center">
                            <i class="bi bi-instagram fs-1 text-white"></i>
                        </div>
                    </div>
                    <div
                        class="card border-0 rounded-4 shadow-sm flex-shrink-0 overflow-hidden bg-danger"
                        style="
                            width: 340px;
                            height: 350px;
                            background: url(&quot;https://decorcity.com.ng/wp-content/uploads/2023/05/Residential-Living-Room-Interior-Design-by-Decor-City-Nigeria-03.jpg&quot;)
                                center/cover no-repeat;
                            position: relative;
                        ">
                        <!-- Overlay -->
                        <div class="overlay d-flex justify-content-center align-items-center">
                            <i class="bi bi-instagram fs-1 text-white"></i>
                        </div>
                    </div>
                    <div
                        class="card border-0 rounded-4 shadow-sm flex-shrink-0 overflow-hidden bg-danger"
                        style="
                            width: 340px;
                            height: 350px;
                            background: url(&quot;https://hips.hearstapps.com/hmg-prod/images/sarah-storms-photo-by-brian-wetzel-01-76-6682ea910395c.jpg?crop=0.668xw:1.00xh;0.159xw,0&resize=640:*&quot;)
                                center/cover no-repeat;
                            position: relative;
                        ">
                        <!-- Overlay -->
                        <div class="overlay d-flex justify-content-center align-items-center">
                            <i class="bi bi-instagram fs-1 text-white"></i>
                        </div>
                    </div>
                    <div
                        class="card border-0 rounded-4 shadow-sm flex-shrink-0 overflow-hidden bg-danger"
                        style="
                            width: 340px;
                            height: 350px;
                            background: url(&quot;https://api.photon.aremedia.net.au/wp-content/uploads/sites/2/2025/07/how-to-style-your-sofa-styling-sofa-living-room-decor-decorating-modular-throws-cushions-ottoman-coffee-table-688966d9c109a.jpg?fit=1920%2C1228&quot;)
                                center/cover no-repeat;
                            position: relative;
                        ">
                        <!-- Overlay -->
                        <div class="overlay d-flex justify-content-center align-items-center">
                            <i class="bi bi-instagram fs-1 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="section-9">
            <div
                class="default-container bg-white d-flex flex-column justify-content-center p-0 mt-5"
                style="height: 90vh">
                <div class="d-flex mt-3 justify-content-center">
                    <i class="bi bi-arrow-right text-warning me-2"></i>
                    <p class="text-dark m-0 fs-6">Faqs</p>
                </div>
                <h2 class="text-dark text-center fw-medium m-0">Question?<span class="color"> Look here</span></h2>
                <div class="default-container my-4">
                    <!-- FAQ Item -->
                    <div
                        class="faq-item border rounded-3 shadow-sm mb-3 p-4 d-flex justify-content-between align-items-center">
                        <span class="fw-medium">What types of furniture do you offer?</span>
                        <span class="fs-4">+</span>
                    </div>

                    <div
                        class="faq-item border rounded-3 shadow-sm mb-3 p-4 d-flex justify-content-between align-items-center bg-color text-white">
                        <div>
                            <p class="fw-medium m-0">What payment methods do you accept?</p>
                            <small
                                >Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                incididunt ut labore.</small
                            >
                        </div>
                        <span class="fs-4">−</span>
                    </div>

                    <div
                        class="faq-item border rounded-3 shadow-sm mb-3 p-4 d-flex justify-content-between align-items-center">
                        <span class="fw-medium">Can I track my furniture delivery?</span>
                        <span class="fs-4">+</span>
                    </div>

                    <div
                        class="faq-item border rounded-3 shadow-sm mb-3 p-4 d-flex justify-content-between align-items-center">
                        <span class="fw-medium">What is your return policy?</span>
                        <span class="fs-4">+</span>
                    </div>

                    <div
                        class="faq-item border rounded-3 shadow-sm mb-3 p-4 d-flex justify-content-between align-items-center">
                        <span class="fw-medium">What materials are used in your furniture?</span>
                        <span class="fs-4">+</span>
                    </div>

                    <div
                        class="faq-item border rounded-3 shadow-sm mb-3 p-4 d-flex justify-content-between align-items-center">
                        <span class="fw-medium">Are there any discounts or promotions available?</span>
                        <span class="fs-4">+</span>
                    </div>
                </div>
            </div>
        </section>
        <section class="section-9">
            <div
                class="default-container bg-light d-flex flex-column justify-content-center p-0 mt-5"
                style="height: 75vh">
                <div class="d-flex mt-3 justify-content-center">
                    <i class="bi bi-arrow-right text-warning me-2"></i>
                    <p class="text-dark m-0 fs-6">Our Newsletter</p>
                </div>
                <h1 class="text-dark text-center fw-medium m-0 display-5 mt-3">
                    Subscribe to Our Newsletter to Get<span class="color"> <br />Update to Our Latest Collections</span>
                </h1>
                <p class="text-muted text-center m-0 pt-3 pb-5">
                    Get 20% off on your first order just by subsribing to our newsletter
                </p>
                <div class="d-flex justify-content-center align-items-center gap-3">
                    <div class="border border-1 d-flex bg-white gap-2 p-1 rounded-pill">
                        <div
                            class="bg-color rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 p-0"
                            style="width: 54px; height: 55px">
                            <i class="bi bi-envelope-fill text-white m-0 p-0 fs-3"></i>
                        </div>
                        <input
                            type="text"
                            class="form-control m-0 rounded-pill p-0 fw-medium border-0"
                            style="width: 350px; outline: none"
                            placeholder="Enter Email Address " />
                    </div>
                    <button class="btn m-0 rounded-pill fw-medium text-black bg-warning px-5" style="height: 65px">
                        Subscribe
                    </button>
                </div>
            </div>
        </section>
        <!--
        <footer>
            <div class="bg-color default-container d-flex" style="height: 75vh">
                <div class="row">
                    <div class="col-4 border">
                        <div class="Logo d-flex align-items-center">
                            <span
                                style="height: 60px; width: 60px; background-color: #042f04"
                                class="d-block rounded-circle d-flex justify-content-center align-items-center fw-bold fs-3 me-2 text-warning">
                                G
                            </span>
                            <a href="index.html" class="navbar-brand fw-medium fs-2 text-white">Gerald.</a>
                        </div>
                        <p class="text-light mt-4">
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Tenetur laborum nostrum, officia
                            dolorem suscipit dicta totam quaerat recusandae provident
                        </p>
                        <div class="d-flex">
                            <div
                                class="align-items-center justify-content-center d-flex rounded-circle bg-white bg-opacity-25"
                                style="width: 40px; height: 40px; background-color: rgba (0, 0, 0)">
                                <p class="text-dark opacity-100">hell</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        --><!-- Footer -->
        <footer>
            <div
                class="default-container bg-color text-white d-flex justify-content-center align-items-center"
                style="height: 45vh">
                <div class="row g-5 mt-">
                    <!-- Logo + Description -->
                    <div class="col-md-3 mb-4">
                        <div class="Logo d-flex align-items-center">
                            <span
                                style="height: 60px; width: 60px"
                                class="d-block rounded-circle d-flex justify-content-center align-items-center fw-bold fs-3 me-2 color bg-warning">
                                G
                            </span>
                            <a href="index.html" class="navbar-brand fw-medium fs-2 text-white">Gerald.</a>
                        </div>
                        <p class="my-4 text-light fs-6">
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Tenetur laborum nostrum, officia
                            dolorem suscipit dicta totam quaerat recusandae provident
                        </p>
                        <div class="d-flex gap-3">
                            <div
                                class="d-flex align-items-center justify-content-center rounded-circle bg-white bg-opacity-25"
                                style="width: 45px; height: 45px">
                                <i class="bi bi-facebook text-white fs-4 mt-1"></i>
                            </div>
                            <div
                                class="d-flex align-items-center justify-content-center rounded-circle bg-white bg-opacity-25"
                                style="width: 45px; height: 45px">
                                <i class="bi bi-twitter text-white fs-4 mt-1"></i>
                            </div>
                            <div
                                class="d-flex align-items-center justify-content-center rounded-circle bg-white bg-opacity-25"
                                style="width: 45px; height: 45px">
                                <i class="bi bi-pinterest text-white fs-4 mt-1"></i>
                            </div>
                            <div
                                class="d-flex align-items-center justify-content-center rounded-circle bg-white bg-opacity-25"
                                style="width: 45px; height: 45px">
                                <i class="bi bi-instagram text-white fs-4 mt-1"></i>
                            </div>
                            <div
                                class="d-flex align-items-center justify-content-center rounded-circle bg-white bg-opacity-25"
                                style="width: 45px; height: 45px">
                                <i class="bi bi-youtube text-white fs-4 mt-1"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-2 mb-4">
                        <p class="lead fw-medium">Company</p>
                        <ul class="list-unstyled mt-4">
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">About Us</a></li>
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Blog</a></li>
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Contact Us</a></li>
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Career</a></li>
                        </ul>
                    </div>

                    <div class="col-md-3 mb-4">
                        <h6 class="fw-medium lead">Customer Services</h6>
                        <ul class="list-unstyled mt-4">
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">My Account</a></li>
                            <li class="mb-3">
                                <a href="#" class="text-white text-decoration-none">Track Your Order</a>
                            </li>
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Return</a></li>
                            <li class=""><a href="#" class="text-white text-decoration-none">FAQ</a></li>
                        </ul>
                    </div>

                    <div class="col-md-2 mb-4">
                        <h6 class="fw-medium lead mb-4">Our Information</h6>
                        <ul class="list-unstyled">
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Privacy</a></li>
                            <li class="mb-3">
                                <a href="#" class="text-white text-decoration-none">User Terms & Condition</a>
                            </li>
                            <li class=""><a href="#" class="text-white text-decoration-none">Return Policy</a></li>
                        </ul>
                    </div>

                    <div class="col-md-2 mb-4">
                        <h6 class="fw-medium lead mb-4">Contact Info</h6>
                        <p class="mb-3 fs-6">+234 904 800 6847</p>
                        <p class="mb-3 fs-6">sampsonchimaobi24@gmail.com</p>
                        <p class="mb-0 fs-6">8502 Preston Rd. Inglewood,<br />Maine 98380</p>
                    </div>
                </div>
            </div>
        </footer>
        <!-- Bottom bar -->
        <div class="bg-warning text-dark">
            <div class="default-container d-flex justify-content-between">
                <small class="fs-6 fw-medium">Copyright © 2024 Furniture. All Rights Reserved.</small>
                <small class="fs-6"
                    >English <i class="bi bi-chevron-down me-2 fw-medium"></i> |
                    <span class="ms-2 fw-medium">USD</span> <i class="bi bi-chevron-down"></i
                ></small>
            </div>
        </div>

        <script src="button.js"></script>
        <script src="countdown.js"></script>
        <script src="flashsale.js"></script>
    </body>
</html>
