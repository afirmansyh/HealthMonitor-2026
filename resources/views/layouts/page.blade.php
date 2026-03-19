<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Index - Arsha Bootstrap Template</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Jost:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="assets/css/main.css" rel="stylesheet">

    <!-- =======================================================
  * Template Name: Arsha
  * Template URL: https://bootstrapmade.com/arsha-free-bootstrap-html-template-corporate/
  * Updated: Feb 22 2025 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center fixed-top"
        style="width: 100%; transition: background-color 0.3s ease, backdrop-filter 0.3s ease;">
        <div class="container-fluid container-xl position-relative d-flex align-items-center">

            <a href="index.html" class="logo d-flex align-items-center me-auto">
                <!-- Uncomment the line below if you also wish to use an image logo -->
                <!-- <img src="assets/img/logo.webp" alt=""> -->
                <h1 class="sitename"><i class="bi bi-activity"
                        style="color: #ffffff; font-size: 28px; margin-right: 8px;"></i>CekSehat</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="#hero" class="active" style="color: #ffc107; transition: 0.3s;"
                            onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#ffc107'">Beranda</a>
                    </li>
                    <li><a href="#about">Tentang</a></li>
                    <li><a href="#rumus">Rumus</a></li>
                    <li><a href="#contact">Kontak</a></li>
                </ul>
            </nav>

            <a class="btn-getstarted bg-warning" href="#about">Login</a>

        </div>
    </header>

    <main class="main">
        <!-- Hero Section -->
        <section id="hero" class="hero section dark-background bg-success"
            style="position: relative; overflow: hidden;">

            <!-- Background Image Transparan -->
            <div
                style="
        background-image: url('assets/img/bg2.jpg');
        background-size: cover;
        background-position: center;
        opacity: 0.3;
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;">
            </div>

            <div class="container" style="position: relative; z-index: 2;">
                <div class="row gy-4">
                    <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center"
                        data-aos="zoom-out">
                        <h1>Ayo cek Kesehatanmu sekarang</h1>
                        <p class="mt-3">Pantau kondisi kesehatanmu kapan saja dengan mudah dan cepat melalui aplikasi web interaktif ini.</p>
                        <div class="d-flex">
                            <a href="#ceksehat" class="btn-get-started bg-warning">Mulai Cek</a>
                        </div>
                    </div>
                    <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="200">
                        <img src="assets/img/medical.png" class="img-fluid animated" alt="">
                    </div>
                </div>
            </div>

        </section><!-- /Hero Section -->

        <!-- Clients Section -->
        <section id="clients" class="clients section bg-warning p-4">

        </section><!-- /Clients Section -->

        <!-- Kategori Section -->
        <section id="services" class="services section">

            @yield('content')

        </section><!-- /Kategori Section -->

    </main>

    <footer id="footer" class="footer bg-light">
        <div class="container footer-top">
            <div class="row gy-4">

                <div class="col-lg-4 col-md-6 footer-about">
                    <a href="index.html" class="d-flex align-items-center">
                        <span class="sitename text-success">CekSehat</span>
                    </a>
                    <div class="footer-contact pt-3">
                        <p>Situbondo, Jawa Timur</p>
                        <p>Indonesia</p>
                        <p class="mt-3"><strong>Telepon:</strong> <span>+62 812 3456 7890</span></p>
                        <p><strong>Email:</strong> <span>rumusku.app@gmail.com</span></p>
                    </div>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4 class="text-success">Tautan Cepat</h4>
                    <ul>
                        <li><i class="bi bi-chevron-right"></i> <a href="#hero">Beranda</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#about">Tentang</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#kategori">Cek Kesehatan</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#contact">Kontak</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4 class="text-success">Kategori Cek Kesehatan</h4>
                    <ul>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Berat Badan</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Kolesterol</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Kebutuhan Air</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Tekanan Darah</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-12">
                    <h4 class="text-success">Ikuti Kami</h4>
                    <p>Ikuti media sosial kami untuk info menarik seputar pembelajaran matematika!</p>
                    <div class="social-links d-flex">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-youtube"></i></a>
                        <a href="#"><i class="bi bi-github"></i></a>
                    </div>
                </div>

            </div>
        </div>

        <div class="container copyright text-center mt-4">
            <p>© <span>Copyright</span> <strong class="px-1 sitename">Arsha</strong> <span>2025. All Rights
                    Reserved</span></p>
            <div class="credits">
                Dikembangkan oleh <a href="#">Ahmad Firman Syahruddin</a>
            </div>
        </div>

    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
    <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>

    <!-- Script ubah warna saat scroll -->
    <script>
        window.addEventListener('scroll', function() {
            const header = document.getElementById('header');
            if (window.scrollY > 50) {
                // Hijau transparan (80% opacity)
                header.style.backgroundColor = 'rgba(25, 135, 84, 0.85)';
                header.style.boxShadow = '0 2px 6px rgba(0, 0, 0, 0.2)'; // opsional, efek bayangan halus
            } else {
                header.style.backgroundColor = 'transparent';
                header.style.boxShadow = 'none';
            }
        });
    </script>

</body>

</html>
