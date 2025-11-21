<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Smart Poly</title>
    <link href="<?php echo base_url() ?>/welcomepage/css/main.css" rel="stylesheet" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
</head>

<body>
    <!-- header starts -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
            <div class="container">
                <a class="navbar-brand" href="#">
                    <span class="text-warning">Smart</span>Poly
                </a>
                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#about">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#services">Services</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#portfolio">Portfolio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#team">Team</a>
                        </li>
                        <li>
                            <a href="<?= base_url('prelogin') ?>" class="btn btn-warning">Login</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <!-- header ends -->

    <!-- main starts -->
    <main>
        <!-- slider starts -->
        <div
            id="carouselExampleIndicators"
            class="carousel slide"
            data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button
                    type="button"
                    data-bs-target="#carouselExampleIndicators"
                    data-bs-slide-to="0"
                    class="active"
                    aria-current="true"
                    aria-label="Slide 1"></button>
                <button
                    type="button"
                    data-bs-target="#carouselExampleIndicators"
                    data-bs-slide-to="1"
                    aria-label="Slide 2"></button>
                <button
                    type="button"
                    data-bs-target="#carouselExampleIndicators"
                    data-bs-slide-to="2"
                    aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="<?php echo base_url() ?>/welcomepage/img/home-1.jpg" class="d-block w-100" alt="..." />
                    <div class="carousel-caption">
                        <h5>Your Dream House</h5>
                        <p>
                            Wujudkan rumah impian Anda dengan desain elegan dan kualitas terbaik. Kami siap membantu Anda membangun hunian yang Anda impikan!
                        </p>
                        <p><a href="#" class="btn btn-warning mt-3 btntengah">Learn More</a></p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="<?php echo base_url() ?>/welcomepage/img/home-2.jpg" class="d-block w-100" alt="..." />
                    <div class="carousel-caption">
                        <h5>Always Dedicated</h5>
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                            Maxime, nulla, tempore. Deserunt excepturi quas vero.
                        </p>
                        <p><a href="#" class="btn btn-warning mt-3">Learn More</a></p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="<?php echo base_url() ?>/welcomepage/img/home-3.jpg" class="d-block w-100" alt="..." />
                    <div class="carousel-caption">
                        <h5>True Construction</h5>
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                            Maxime, nulla, tempore. Deserunt excepturi quas vero.
                        </p>
                        <p><a href="#" class="btn btn-warning mt-3">Learn More</a></p>
                    </div>
                </div>
            </div>
            <button
                class="carousel-control-prev"
                type="button"
                data-bs-target="#carouselExampleIndicators"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button
                class="carousel-control-next"
                type="button"
                data-bs-target="#carouselExampleIndicators"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        <!-- slider ends -->

        <!-- about section starts -->
        <section id="about" class="about section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-12 col-12" data-aos="fade-right">
                        <div class="about-img">
                            <img src="<?php echo base_url() ?>/welcomepage/img/about.jpg" alt="" class="img-fluid" />
                        </div>
                    </div>
                    <div
                        class="col-lg-8 col-md-12 col-12 ps-lg-5 mt-md-5"
                        data-aos="fade-left">
                        <div class="about-text">
                            <h2>
                                We Provide the Best Quality <br />
                                Services Ever
                            </h2>
                            <p>
                                Kami merupakan Perusahaan konstruksi terkemuka yang berkomitmen untuk memberikan kualitas terbaik dan layanan unggulan yang pernah ada. Dengan tim profesional berpengalaman, kami siap mewujudkan impian hunian Anda dengan standar tertinggi, menjamin kepuasan dan kepercayaan pelanggan.
                            </p>
                            <a href="#" class="btn btn-warning">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- about section Ends -->

        <!-- services section Starts -->
        <section class="services section-padding" id="services">
            <div class="container">
                <div class="row" data-aos="fade-down">
                    <div class="col-md-12">
                        <div class="section-header text-center pb-5">
                            <h2>Our Services</h2>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur <br />adipisicing
                                elit. Non, quo.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row" data-aos="fade-up">
                    <div class="col-12 col-md-12 col-lg-4">
                        <div class="card text-white text-center bg-dark pb-2">
                            <div class="card-body">
                                <i class="bi bi-laptop"></i>
                                <h3 class="card-title">Best Quality</h3>
                                <p class="lead">
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                    Adipisci eligendi modi temporibus alias iste. Accusantium?
                                </p>
                                <button class="btn bg-warning text-dark">Read More</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-4">
                        <div class="card text-white text-center bg-dark pb-2">
                            <div class="card-body">
                                <i class="bi bi-journal"></i>
                                <h3 class="card-title">Sustainability</h3>
                                <p class="lead">
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                    Adipisci eligendi modi temporibus alias iste. Accusantium?
                                </p>
                                <button class="btn bg-warning text-dark">Read More</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-4">
                        <div class="card text-white text-center bg-dark pb-2">
                            <div class="card-body">
                                <i class="bi bi-intersect"></i>
                                <h3 class="card-title">Integrity</h3>
                                <p class="lead">
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                    Adipisci eligendi modi temporibus alias iste. Accusantium?
                                </p>
                                <button class="btn bg-warning text-dark">Read More</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- services section Ends -->

        <!-- portfolio starts -->
        <section id="portfolio" class="portfolio section-padding">
            <div class="container">
                <div class="row" data-aos="fade-down">
                    <div class="col-md-12">
                        <div class="section-header text-center pb-5">
                            <h2>Our Projects</h2>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur <br />adipisicing
                                elit. Non, quo.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row" data-aos="fade-up">
                    <div class="col-12 col-md-12 col-lg-4">
                        <div class="card text-light text-center bg-white pb-2">
                            <div class="card-body text-dark">
                                <div class="img-area mb-4">
                                    <img src="<?php echo base_url() ?>/welcomepage/img/project-1.jpg" class="img-fluid" alt="" />
                                </div>
                                <h3 class="card-title">Building Make</h3>
                                <p class="lead">
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                    Adipisci eligendi modi temporibus alias iste. Accusantium?
                                </p>
                                <button class="btn bg-warning text-dark">Learn More</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-4">
                        <div class="card text-light text-center bg-white pb-2">
                            <div class="card-body text-dark">
                                <div class="img-area mb-4">
                                    <img src="<?php echo base_url() ?>/welcomepage/img/project-2.jpg" class="img-fluid" alt="" />
                                </div>
                                <h3 class="card-title">Building Make</h3>
                                <p class="lead">
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                    Adipisci eligendi modi temporibus alias iste. Accusantium?
                                </p>
                                <button class="btn bg-warning text-dark">learn More</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-4">
                        <div class="card text-light text-center bg-white pb-2">
                            <div class="card-body text-dark">
                                <div class="img-area mb-4">
                                    <img src="<?php echo base_url() ?>/welcomepage/img/project-3.jpg" class="img-fluid" alt="" />
                                </div>
                                <h3 class="card-title">Building Make</h3>
                                <p class="lead">
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                    Adipisci eligendi modi temporibus alias iste. Accusantium?
                                </p>
                                <button class="btn bg-warning text-dark">Learn More</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- portfolio ends -->

        <!-- team starts -->
        <section class="team section-padding" id="team">
            <div class="container">
                <div class="row" data-aos="fade-down">
                    <div class="col-md-12">
                        <div class="section-header text-center pb-5">
                            <h2>Our Team</h2>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur <br />adipisicing
                                elit. Non, quo.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row" data-aos="fade-up">
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <img
                                    src="<?php echo base_url() ?>/welcomepage/img/team-1.jpg"
                                    alt=""
                                    class="img-fluid rounded-circle" />
                                <h3 class="card-title py-2">Jack Wilson</h3>
                                <p class="card-text">
                                    Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                                    Sequi ipsam nostrum illo tempora esse quibusdam.
                                </p>

                                <p class="socials">
                                    <i class="bi bi-twitter text-dark mx-1"></i>
                                    <i class="bi bi-facebook text-dark mx-1"></i>
                                    <i class="bi bi-linkedin text-dark mx-1"></i>
                                    <i class="bi bi-instagram text-dark mx-1"></i>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <img
                                    src="<?php echo base_url() ?>/welcomepage/img/team-2.jpg"
                                    alt=""
                                    class="img-fluid rounded-circle" />
                                <h3 class="card-title py-2">Jack Wilson</h3>
                                <p class="card-text">
                                    Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                                    Sequi ipsam nostrum illo tempora esse quibusdam.
                                </p>
                                <p class="socials">
                                    <i class="bi bi-twitter text-dark mx-1"></i>
                                    <i class="bi bi-facebook text-dark mx-1"></i>
                                    <i class="bi bi-linkedin text-dark mx-1"></i>
                                    <i class="bi bi-instagram text-dark mx-1"></i>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <img
                                    src="<?php echo base_url() ?>/welcomepage/img/team-3.jpg"
                                    alt=""
                                    class="img-fluid rounded-circle" />
                                <h3 class="card-title py-2">Jack Wilson</h3>
                                <p class="card-text">
                                    Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                                    Sequi ipsam nostrum illo tempora esse quibusdam.
                                </p>
                                <p class="socials">
                                    <i class="bi bi-twitter text-dark mx-1"></i>
                                    <i class="bi bi-facebook text-dark mx-1"></i>
                                    <i class="bi bi-linkedin text-dark mx-1"></i>
                                    <i class="bi bi-instagram text-dark mx-1"></i>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <img
                                    src="<?php echo base_url() ?>/welcomepage/img/team-4.jpg"
                                    alt=""
                                    class="img-fluid rounded-circle" />
                                <h3 class="card-title py-2">Jack Wilson</h3>
                                <p class="card-text">
                                    Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                                    Sequi ipsam nostrum illo tempora esse quibusdam.
                                </p>
                                <p class="socials">
                                    <i class="bi bi-twitter text-dark mx-1"></i>
                                    <i class="bi bi-facebook text-dark mx-1"></i>
                                    <i class="bi bi-linkedin text-dark mx-1"></i>
                                    <i class="bi bi-instagram text-dark mx-1"></i>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- team ends -->
    </main>
    <!-- main ends -->
    <!-- footer starts -->
    <footer class="bg-dark p-2 text-center">
        <div class="container">
            <p class="text-white">All Right Reserved By @website Name</p>
        </div>
    </footer>
    <!-- footer ends -->

    <script src="<?php echo base_url() ?>/welcomepage/node_modules/bootstrap/dist/js/bootstrap.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>

</html>