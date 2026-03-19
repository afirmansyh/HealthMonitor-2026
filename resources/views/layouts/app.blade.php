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
        background-image: url('assets/img/bg1.jpg');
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

            <!-- Isi Konten -->
            <div class="container" style="position: relative; z-index: 2;">
                <div class="row gy-4">
                    <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center"
                        data-aos="zoom-out">
                        <h1>Jaga Kesehatanmu dengan <span class="text-warning">CEKSEHAT</span></h1>
                        <p class="mt-3">Aplikasi web interaktif untuk memantau kesehatan tubuhmu secara cepat, mudah,
                            dan akurat.</p>
                        <div class="d-flex">
                            <a href="#about" class="btn-get-started bg-warning">Mulai Cek</a>
                        </div>
                    </div>
                    <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="200">
                        <img src="assets/img/rumahsakit.png" class="img-fluid animated" alt="">
                    </div>
                </div>
            </div>

        </section>
        <!-- /Hero Section -->

        <!-- Clients Section -->
        <section id="clients" class="clients section bg-warning p-4">

        </section><!-- /Clients Section -->

        <!-- Tentang Aplikasi Section -->
        <section id="about" class="about section">
            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2 class="text-success">Tentang Aplikasi</h2>
                <p>Kenali lebih dekat <strong>CekSehat</strong>, sahabat digitalmu dalam memantau kondisi tubuh dan
                    menjaga pola hidup sehat setiap hari.</p>
            </div><!-- End Section Title -->

            <div class="container">
                <div class="row gy-4">
                    <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
                        <p>
                            <strong>CekSehat</strong> adalah aplikasi web interaktif yang dirancang untuk membantu
                            pengguna dalam mengecek dan memahami kondisi kesehatan tubuh secara cepat, mudah, dan
                            akurat.
                            Dengan antarmuka yang ramah dan informatif, kamu bisa memantau kesehatanmu kapan saja.
                        </p>
                        <ul>
                            <li><i class="bi bi-check2-circle"></i> <span>Menampilkan berbagai fitur seperti
                                    penghitungan Indeks Massa Tubuh (IMT), status gizi, dan kategori berat badan
                                    ideal.</span></li>
                            <li><i class="bi bi-check2-circle"></i> <span>Dilengkapi dengan tampilan sederhana dan
                                    responsif untuk semua perangkat.</span></li>
                            <li><i class="bi bi-check2-circle"></i> <span>Dapat diakses secara gratis untuk membantu
                                    masyarakat menjaga kesehatan secara mandiri.</span></li>
                        </ul>
                    </div>

                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                        <p>
                            Melalui <strong>CekSehat</strong>, kamu bisa mulai memahami kondisi tubuhmu dengan lebih
                            baik.
                            Masukkan data sederhana seperti tinggi dan berat badan, dan dapatkan hasil analisis
                            kesehatanmu secara instan.
                        </p>
                        <a href="#fitur" class="read-more"><span>Mulai Cek Sekarang</span><i
                                class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </section>
        <!-- /Tentang Aplikasi Section -->

        <!-- Kategori Section -->
        <section id="kategori" class="services section light-background">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2 class="text-success">Kategori Cek Kesehatan</h2>
                <p>Pilih jenis pemeriksaan yang ingin kamu lakukan untuk mengetahui kondisi tubuhmu secara cepat dan
                    akurat.</p>
            </div><!-- End Section Title -->

            <div class="container">
                <div class="row gy-4">

                    <!-- Cek Berat Badan -->
                    <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
                        <div class="service-item position-relative">
                            <div class="icon"><i class="bi bi-person-lines-fill icon text-danger"></i></div>
                            <h4><a href="{{ route('bmi') }}" class="stretched-link text-success">Berat Badan</a>
                            </h4>
                            <p>Hitung Indeks Massa Tubuh (IMT) untuk mengetahui apakah berat badanmu ideal atau tidak.
                            </p>
                        </div>
                    </div><!-- End Service Item -->

                    <!-- Cek Kolesterol -->
                    <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-item position-relative">
                            <div class="icon"><i class="bi bi-heart-pulse icon text-danger"></i></div>
                            <h4><a href="{{ route('kolesterol') }}" class="stretched-link text-success">Kolesterol</a>
                            </h4>
                            <p>Periksa kadar kolesterol tubuh untuk memantau risiko penyakit jantung dan menjaga
                                kesehatan darah.</p>
                        </div>
                    </div><!-- End Service Item -->

                    <!-- Cek Kebutuhan Air Harian -->
                    <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-item position-relative">
                            <div class="icon"><i class="bi bi-droplet-half icon text-danger"></i></div>
                            <h4><a href="{{ route('kebair') }}" class="stretched-link text-success">Kebutuhan
                                    Air</a></h4>
                            <p>Ketahui berapa banyak air yang dibutuhkan tubuhmu setiap hari agar tetap terhidrasi dan
                                sehat.</p>
                        </div>
                    </div><!-- End Service Item -->

                    <!-- Cek Tekanan Darah -->
                    <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="400">
                        <div class="service-item position-relative">
                            <div class="icon"><i class="bi bi-activity icon text-danger"></i></div>
                            <h4><a href="{{ route('tekdarah') }}" class="stretched-link text-success">Tekanan
                                    Darah</a></h4>
                            <p>Periksa tekanan darah untuk memastikan jantung dan pembuluh darahmu bekerja dengan baik.
                            </p>
                        </div>
                    </div><!-- End Service Item -->

                </div>
            </div>

        </section>
        <!-- /Kategori Section -->

        <!-- Cara Menggunakan RumusKu Section -->
        <section id="work-process" class="work-process section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2 class="text-success">Cara Menggunakan CekSehat</h2>
                <p>Ikuti langkah mudah untuk mengecek kondisi kesehatanmu secara cepat, akurat, dan interaktif melalui
                    aplikasi ini.</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-5">

                    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="steps-item">
                            <div class="steps-image">
                                <img src="assets/img/steps/medical1.jpg" alt="Step 1" class="img-fluid"
                                    loading="lazy">
                            </div>
                            <div class="steps-content">
                                <div class="steps-number bg-danger">01</div>
                                <h3 class="text-success">Pilih Jenis Pemeriksaan</h3>
                                <p>Pilih kategori pemeriksaan kesehatan yang ingin kamu lakukan untuk mengetahui kondisi
                                    tubuhmu secara cepat dan mudah.</p>
                                <div class="steps-features">
                                    <div class="feature-item">
                                        <i class="bi bi-check-circle"></i>
                                        <span>Cek Berat Badan (IMT)</span>
                                    </div>
                                    <div class="feature-item">
                                        <i class="bi bi-check-circle"></i>
                                        <span>Cek Kolesterol</span>
                                    </div>
                                    <div class="feature-item">
                                        <i class="bi bi-check-circle"></i>
                                        <span>Cek Tekanan Darah</span>
                                    </div>
                                    <div class="feature-item">
                                        <i class="bi bi-check-circle"></i>
                                        <span>Cek Kebutuhan Air Harian</span>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End Steps Item -->
                    </div>

                    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                        <div class="steps-item">
                            <div class="steps-image">
                                <img src="assets/img/steps/medical2.jpg" alt="Step 2" class="img-fluid"
                                    loading="lazy">
                            </div>
                            <div class="steps-content">
                                <div class="steps-number bg-danger">02</div>
                                <h3 class="text-success">Masukkan Data Kesehatan</h3>
                                <p>Isi data tubuhmu sesuai jenis pemeriksaan yang dipilih, seperti berat badan, tinggi
                                    badan, usia, atau tekanan darah.</p>

                                <div class="steps-features">
                                    <div class="feature-item">
                                        <i class="bi bi-check-circle"></i>
                                        <span>Form Input Mudah dan Interaktif</span>
                                    </div>
                                    <div class="feature-item">
                                        <i class="bi bi-check-circle"></i>
                                        <span>Perhitungan Kesehatan Otomatis</span>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End Steps Item -->
                    </div>

                    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
                        <div class="steps-item">
                            <div class="steps-image">
                                <img src="assets/img/steps/medical3.jpg" alt="Step 3" class="img-fluid"
                                    loading="lazy">
                            </div>
                            <div class="steps-content">
                                <div class="steps-number bg-danger">03</div>
                                <h3 class="text-success">Lihat Hasil Analisis</h3>
                                <p>Setelah data dimasukkan, hasil analisis kesehatanmu akan muncul secara otomatis
                                    beserta keterangan dan saran yang informatif.</p>

                                <div class="steps-features">
                                    <div class="feature-item">
                                        <i class="bi bi-check-circle"></i>
                                        <span>Hasil Cepat & Akurat</span>
                                    </div>
                                    <div class="feature-item">
                                        <i class="bi bi-check-circle"></i>
                                        <span>Disertai Penjelasan & Rekomendasi Kesehatan</span>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End Steps Item -->
                    </div>

                </div>

            </div>

        </section><!-- /Work Process Section -->

        <!-- Call To Action Section -->
        <section id="call-to-action" class="call-to-action section dark-background">

            <img src="assets/img/bg/bg-8.webp" alt="Background Math">

            <div class="container">

                <div class="row" data-aos="zoom-in" data-aos-delay="100">
                    <div class="col-xl-9 text-center text-xl-start">
                        <h3>Siap Menjaga Kesehatanmu?</h3>
                        <p>Cek kondisi tubuhmu sekarang! Hitung berat badan ideal, kebutuhan air harian, dan tekanan
                            darahmu secara cepat, mudah, dan akurat dengan <strong>CekSehat</strong>.</p>
                    </div>
                    <div class="col-xl-3 cta-btn-container text-center">
                        <a class="cta-btn align-middle" href="#kategori">Mulai Cek Sekarang</a>
                    </div>
                </div>

            </div>

        </section><!-- /Call To Action Section -->

        <!-- FAQ Section -->
        <section id="faq-2" class="faq-2 section light-background">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2 class="text-success">Pertanyaan yang Sering Diajukan</h2>
                <p>Berikut beberapa pertanyaan umum tentang cara menggunakan aplikasi ini untuk menghitung berbagai
                    rumus matematika secara cepat dan interaktif.</p>
            </div><!-- End Section Title -->

            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">

                        <div class="faq-container">

                            <div class="faq-item faq-active" data-aos="fade-up" data-aos-delay="200">
                                <i class="faq-icon bi bi-question-circle"></i>
                                <h3>Bagaimana cara menggunakan aplikasi ini?</h3>
                                <div class="faq-content">
                                    <p>Kamu cukup memilih kategori rumus (misalnya Bangun Datar, Bangun Ruang, atau
                                        Rumus Umum), lalu isi nilai yang dibutuhkan. Hasil perhitungan akan langsung
                                        muncul secara otomatis.</p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div><!-- End Faq item-->

                            <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
                                <i class="faq-icon bi bi-question-circle"></i>
                                <h3>Apakah aplikasi ini bisa diakses tanpa internet?</h3>
                                <div class="faq-content">
                                    <p>Aplikasi ini berbasis web, jadi untuk saat ini kamu memerlukan koneksi internet.
                                        Namun, versi offline bisa dikembangkan di masa depan.</p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div><!-- End Faq item-->

                            <div class="faq-item" data-aos="fade-up" data-aos-delay="400">
                                <i class="faq-icon bi bi-question-circle"></i>
                                <h3>Rumus apa saja yang tersedia di dalam aplikasi?</h3>
                                <div class="faq-content">
                                    <p>Aplikasi ini mencakup rumus luas, keliling, volume, dan rumus umum lainnya
                                        seperti kecepatan, waktu, dan jarak. Semua dirancang agar mudah digunakan oleh
                                        pelajar.</p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div><!-- End Faq item-->

                            <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                                <i class="faq-icon bi bi-question-circle"></i>
                                <h3>Apakah hasil perhitungannya akurat?</h3>
                                <div class="faq-content">
                                    <p>Ya, aplikasi ini menggunakan rumus matematika standar yang telah diverifikasi
                                        agar hasilnya akurat dan konsisten dengan perhitungan manual.</p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div><!-- End Faq item-->

                            <div class="faq-item" data-aos="fade-up" data-aos-delay="600">
                                <i class="faq-icon bi bi-question-circle"></i>
                                <h3>Apakah aplikasi ini gratis digunakan?</h3>
                                <div class="faq-content">
                                    <p>Tentu saja! Aplikasi ini sepenuhnya gratis dan bisa digunakan oleh siapa saja
                                        untuk belajar maupun menghitung berbagai rumus matematika.</p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div><!-- End Faq item-->

                        </div>

                    </div>
                </div>
            </div>

        </section><!-- /FAQ Section -->

        <!-- Contact Section -->
        <section id="contact" class="contact section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2 class="text-success">Hubungi Kami</h2>
                <p>Jika Anda memiliki saran, pertanyaan, atau ingin memberikan masukan mengenai aplikasi matematika ini,
                    silakan hubungi kami melalui kontak di bawah ini.</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4">

                    <div class="col-lg-5">

                        <div class="info-wrap">
                            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                                <i class="bi bi-geo-alt flex-shrink-0"></i>
                                <div>
                                    <h3>Alamat</h3>
                                    <p>Situbondo, Jawa Timur, Indonesia</p>
                                </div>
                            </div><!-- End Info Item -->

                            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                                <i class="bi bi-telephone flex-shrink-0"></i>
                                <div>
                                    <h3>Telepon</h3>
                                    <p>+62 812 3456 7890</p>
                                </div>
                            </div><!-- End Info Item -->

                            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                                <i class="bi bi-envelope flex-shrink-0"></i>
                                <div>
                                    <h3>Email</h3>
                                    <p>firman.dev@example.com</p>
                                </div>
                            </div><!-- End Info Item -->

                            <!-- Google Maps (bisa ganti koordinat sesuai lokasi kamu) -->
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.882016869206!2d113.961!3d-7.6933!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd6d56cfe1a0e9d%3A0xa3c50cf9f6e8717!2sKPU%20Kabupaten%20Situbondo!5e0!3m2!1sid!2sid!4v1700000000000"
                                frameborder="0" style="border:0; width: 100%; height: 270px;" allowfullscreen=""
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <form action="#" method="post" class="php-email-form" data-aos="fade-up"
                            data-aos-delay="200">
                            <div class="row gy-4">

                                <div class="col-md-6">
                                    <label for="name-field" class="pb-2">Nama Anda</label>
                                    <input type="text" name="name" id="name-field" class="form-control"
                                        required="">
                                </div>

                                <div class="col-md-6">
                                    <label for="email-field" class="pb-2">Email Anda</label>
                                    <input type="email" class="form-control" name="email" id="email-field"
                                        required="">
                                </div>

                                <div class="col-md-12">
                                    <label for="subject-field" class="pb-2">Subjek</label>
                                    <input type="text" class="form-control" name="subject" id="subject-field"
                                        required="">
                                </div>

                                <div class="col-md-12">
                                    <label for="message-field" class="pb-2">Pesan</label>
                                    <textarea class="form-control" name="message" rows="10" id="message-field" required=""></textarea>
                                </div>

                                <div class="col-md-12 text-center">
                                    <div class="loading">Mengirim...</div>
                                    <div class="error-message"></div>
                                    <div class="sent-message">Pesan Anda telah terkirim. Terima kasih!</div>

                                    <button type="submit" class="bg-success">Kirim Pesan</button>
                                </div>

                            </div>
                        </form>
                    </div><!-- End Contact Form -->

                </div>

            </div>

        </section><!-- /Contact Section -->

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
