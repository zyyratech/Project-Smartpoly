<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Prelogin Page</title>
    <link href="<?php echo base_url() ?>/preloginpage/css_nav/main.css" rel="stylesheet" />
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
                <a class="navbar-brand" href="<?= base_url('/') ?>">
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
                            <a class="nav-link" href="<?= base_url('/') ?>">Home</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <!-- header ends -->

    <!-- main starts -->
    <main>
        <!-- services section Starts -->
        <section class="services section-padding" id="services">
            <div class="container">
                <div class="row" data-aos="fade-down">
                    <div class="col-md-12">
                        <div class="section-header text-center pb-5">
                            <h2>Selamat Datang Silahkan Untuk Melakukan Login Terlebih Dahulu</h2>
                            <p>
                                Pastikan Anda Telah Memiliki Akun Sebelumnya<br />
                                Sebelum Melakukan Login
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row" data-aos="fade-up">
                    <div class="col-12 col-md-12 col-lg-4">
                        <div class="card text-white text-center bg-dark pb-2">
                            <div class="card-body">
                                <i class="bi bi-laptop"></i>
                                <h3 class="card-title">Dokter</h3>
                                <p class="lead">
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                    Adipisci eligendi modi temporibus alias iste. Accusantium?
                                </p>
                                <a href="<?= base_url('/auth/login') ?>" class="btn btn-warning">Login Sebagai Dokter</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-lg-4">
                        <div class="card text-white text-center bg-dark pb-2">
                            <div class="card-body">
                                <i class="bi bi-journal"></i>
                                <h3 class="card-title">Pasien</h3>
                                <p class="lead">
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                    Adipisci eligendi modi temporibus alias iste. Accusantium?
                                </p>
                                <a href="<?= base_url('registerpage') ?>" class="btn btn-warning">Login Sebagai Pasien</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- services section Ends -->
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