<?php
    include "conect.php"; 
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
    html {
        scroll-behavior: smooth;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: var(--bs-body-bg);
        padding-top: 78px;
        transition: background-color 0.7s ease, color 0.7s ease;
    }

    :root {
        --bs-body-bg: #ffffff;
        --bg-mode: #0c162d;
        --fs-body-bg: #000000;
        --border-color: #000000;
        --footer-bg-color: #c0c8d2;
        --btn-color: #fffdfdff;
        --bg-form: #ffffff;
    }

    /*navbar*/
    nav {
        background-color: var(--bs-body-bg);
        padding: 10px 20px;
        border-bottom: 1px solid var(--border-color);
        transition: background-color 0.5s ease, border-color 0.5s ease;
    }

    #menu {
        display: flex;
        align-items: center;
        justify-content: space-between;
        max-width: 1200px;
        width: 100%;
        margin: 0 auto;
        flex-wrap: wrap;
    }

    #menu p.m-0 {
        order: 1;
        color: var(--fs-body-color);
        margin: 0 !important;
    }

    .nav-right-group {
        order: 2;
    }

    #navbarNav {
        order: 3;
    }

    .navbar .nav-pills {
        gap: 10px;
        width: 100%;
        justify-content: center;
    }

    .nav-link {
        color: var(--fs-body-color);
        transition: background-color 0.3s, color 0.5s ease;
    }

    .nav-link:hover {
        background-color: #2b3967;
        transition: 0.5s;
    }

    .nav-link:hover,
    .nav-link.active {
        color: var(--bg-form) !important;
    }

    .navbar-toggler {
        border: 1px solid var(--border-color) !important;
        display: none;
        background-color: var(--bg-mode);
        color: var(--btn-color);
        width: 50px;
        height: 30px;
        padding: 0.25rem 0.5rem;
        order: 3;
        margin-left: 10px;
    }

    #home,
    #gallery,
    #contact,
    #schedule,
    #profile {
        scroll-margin-top: 110px;
    }

    /* article begin */
    #article {
        scroll-margin-top: 60px
    }

    /*section home gallery dan contact*/
    p {
        color: var(--fs-body-color);
        text-align: justify;
        font-size: 20px;
        transition: color 0.5s ease;
    }

    .h1 {
        padding: 30px;
        color: var(--fs-body-color);
        text-align: center;
        transition: color 0.5s ease;
    }

    .about {
        margin: 1rem 1rem;
    }

    #home {
        padding-top: 20px;
    }

    .profile-img {
        width: 110px;
        height: 170px;
        object-fit: cover;
    }

    .card-home {
        background-color: var(--bs-body-bg);
        border: 1px solid var(--border-color);
        transition: background-color 0.5s ease, border-color 0.5s ease;
    }

    .card {
        background-color: var(--bs-body-bg);
        color: var(--fs-body-color);
        transition: transform 0.3s, background-color 0.5s ease, color 0.5s ease, box-shadow 0.3s ease;
        border: 1px solid var(--border-color);
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        height: 100%;
    }

    .card-img-top {
        height: 200px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .card:hover .card-img-top {
        transform: scale(1.04);
    }

    .card-body {
        padding: 1.5rem;
    }

    .card-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: var(--fs-body-color);
        line-height: 1.3;
    }

    .card .card-body p {
        font-size: 16px;
    }

    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .card-footer {
        background-color: var(--btn-color);
        border-top: 1px solid var(--border-color);
        padding: 1rem 1.5rem;
        margin-top: auto;
    }

    .card-footer small {
        color: var(--fs-body-color);
    }

    /*bootsrap image*/
    #carouselSection {
        display: flex;
        justify-content: center;
        padding: 0 20px;
    }

    #carouselExampleIndicators img.gallery-img {
        width: 100%;
        height: auto;
        max-height: 500px;
        object-fit: cover;
    }

    #carouselSection .carousel {
        max-width: 1400px;
        width: 100%;
        margin: 0 auto;
    }


    .gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .detail-gallery {
        padding: 0 20px;
    }

    .form-control {
        background-color: var(--bg-form);
        transition: background-color 0.5s ease;
    }

    /*section schedule*/
    #schedule {
        margin: 30px;
    }

    .card-jadwal {
        background-color: #252953;
        height: 300px;
        margin: 10px;
    }

    .day {
        background-color: var(--bg-form);
        border-radius: 10px;
        padding: 10px;
        margin-bottom: 20px;
    }

    .day h1 {
        color: #000000;
        font-weight: bold;
        font-size: 20px;
    }

    .matkul p {
        text-align: center;
        color: #ffffff;
        line-height: 10px;
    }

    /* footer */
    footer {
        text-align: center;
        background-color: var(--bs-body-bg);
        padding: 1rem 0;
        font-size: 16px;
        border-top: 1px solid var(--border-color);
        transition: background-color 0.5s ease, border-color 0.5s ease;
    }

    .social-icon {
        font-size: 30px;
        margin: 0 15px;
        color: #555;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .social-icon.wa:hover {
        color: #25D366;
    }

    .social-icon.ig:hover {
        color: #de2563;
    }

    .social-icon.gh:hover {
        color: var(--border-color);
    }

    @media (max-width:768px) {
        #menu {
            justify-content: space-between;
            padding: 0 10px;
        }

        .nav-right-group {
            order: 3;
            margin-left: auto;
            gap: 10px;
        }

        #menu p.m-0 {
            flex-grow: 1;
        }

        .navbar-toggler {
            display: block !important;
            order: 1;
        }

        .toggle {
            order: 2;
            margin-right: 0 !important;
        }

        #navbarNav {
            order: 3;
            width: auto;
            margin: 10px auto 0 auto;
            padding: 0;
        }

        .navbar .nav-pills {
            flex-direction: column;
            justify-content: center;
            width: 100%;
        }

        .nav-item {
            margin-bottom: 0;
        }

        .gallery-img {
            height: 140px;
        }

        .gallery-img {
            height: 140px;
        }

        .profile-container {
            flex-direction: column;
        }
    }

    /* dark mode styles */
    .darkmode {
        --bs-body-bg: #0c162d;
        --bg-mode: #ffffff;
        --fs-body-color: #ffffff;
        --border-color: #ffffff;
        --footer-bg-color: #1e1e1e;
        --btn-color: #0a1328;
        --bg-form: #ffffff
    }

    .toggle {
        background-color: var(--bg-mode);
        height: 34px;
        width: 74px;
        border-radius: 50px;
        align-items: center;
        gap: 10px;
        padding: 6px;
        display: flex;
        justify-content: space-between;
        transition: background-color 0.5s ease;
    }


    #theme-switch-dark,
    #theme-switch-light {
        height: 22px;
        width: 22px;
        padding: 0;
        border-radius: 50%;
        background-color: transparent;
        display: flex;
        justify-content: center;
        align-items: center;
        border: 1px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    #theme-switch-dark:hover,
    #theme-switch-light:hover {
        transform: scale(1.1);
    }

    /* Animasi untuk mode switching */
    .mode-switching {
        pointer-events: none;
    }

    .mode-switching * {
        transition-duration: 0.8s !important;
    }
    </style>
</head>

<body>
    <nav class="fixed-top">
        <div id="menu">
            <p class="m-0 fs-5 fw-bold">Al Fajri</p>
            <div class="nav-right-group d-flex align-items-center">
                <button class="navbar-toggler d-md-none" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                    aria-label="Toggle navigation">
                    =<span class="navbar-toggler-icon"></span>
                </button>
                <div class="toggle me-3">
                    <button class="mode" id="theme-switch-dark">
                        <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px"
                            fill="#FFFFFF">
                            <path
                                d="M480-120q-150 0-255-105T120-480q0-150 105-255t255-105q14 0 27.5 1t26.5 3q-41 29-65.5 75.5T444-660q0 90 63 153t153 63q55 0 101-24.5t75-65.5q2 13 3 26.5t1 27.5q0 150-105 255T480-120Z" />
                        </svg>
                    </button>
                    <button class="mode" id="theme-switch-light">
                        <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px"
                            fill="#000000">
                            <path
                                d="M480-280q-83 0-141.5-58.5T280-480q0-83 58.5-141.5T480-680q83 0 141.5 58.5T680-480q0 83-58.5 141.5T480-280ZM200-440H40v-80h160v80Zm720 0H760v-80h160v80ZM440-760v-160h80v160h-80Zm0 720v-160h80v160h-80ZM256-650l-101-97 57-59 96 100-52 56Zm492 496-97-101 53-55 101 97-57 59Zm-98-550 97-101 59 57-100 96-56-52ZM154-212l101-97 55 53-97 101-59-57Z" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="navbar collapse navbar-collapse d-md-flex" id="navbarNav">
                <ul class="nav nav-pills nav-fill">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="#article">Article</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#schedule">Schedule</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#profile">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php" target="_blank">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <section id="home">
            <section class="about row align-items-center g-5">
                <div class="col-md-2 d-flex justify-content-center">
                    <img class="profile-img rounded-5" src="img/profile-almet.jpg" alt="Profile Al Fajri" />
                </div>
                <div class="col-12 col-md-10 ms-auto">
                    <p class="mb-0 p-4">
                        Muhammad Syafiq Al Fajri (A11.2024.15698), mahasiswa di Universitas Dian Nuswantoro,
                        Semarang. Saya sedang
                        menempuh pendidikan di Program Studi Teknik Informatika. Saya memiliki keterkaitan
                        dalam bidang teknologi terutama
                        dalam bidang analisis data. Saya sangat antusias untuk belajar lebih banyak tentang
                        teknologi dan bagaimana teknologi
                        dapat digunakan untuk memecahkan masalah di dunia nyata.
                    </p>
                </div>
            </section>

            <!-- article begin -->
            <section id="article" class="text-center p-5">
                <div class="container ">
                    <p class="h1 fw-bold">Article</p>
                    <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                        <?php
                        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
                        $hasil = $conn->query($sql); 

                        while($row = $hasil->fetch_assoc()){
                        ?>
                        <div class="col">
                            <div class="card h-100">
                                <img src="img/<?= $row["gambar"]?>" class="card-img-top" alt="..." />
                                <div class="card-body">
                                    <h5 class="card-title"><?= $row["judul"]?></h5>
                                    <p class="card-text">
                                        <?= $row["isi"]?>
                                    </p>
                                </div>
                                <div class="card-footer">
                                    <small>
                                        <?= $row["tanggal"]?>
                                    </small>
                                </div>
                            </div>
                        </div>
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </section>
            <!-- article end -->

            <section id="carouselSection" class="row align-items-center g-5" style="margin-top: 30px;">
                <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0"
                            class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                            aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                            aria-label="Slide 3"></button>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="img/owl.jpg" class="d-block w-100 rounded-2 gallery-img" alt="Owl">
                        </div>
                        <div class="carousel-item">
                            <img src="img/cat.jpg" class="d-block w-100 rounded-2 gallery-img" alt="Cat">
                        </div>
                        <div class="carousel-item">
                            <img src="img/poppy.jpg" class="d-block w-100 rounded-2 gallery-img" alt="Poppy">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </section>
        </section>

        <!-- gallery begin -->
        <section id="gallery" class="text-center p-5">
            <div class="container ">
                <p class="h1 fw-bold">Gallery</p>
                <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                    <?php
                        $sql = "SELECT * FROM gallery ORDER BY tanggal DESC";
                        $hasil = $conn->query($sql); 

                        while($row = $hasil->fetch_assoc()){
                        ?>
                    <div class="col">
                        <div class="card h-100">
                            <img src="img/<?= $row["gambar"]?>" class="card-img-top" alt="..." />
                            <div class="card-body">
                                <h5 class="card-title"><?= $row["judul"]?></h5>
                            </div>
                            <div class="card-footer">
                                <small>
                                    <?= $row["tanggal"]?>
                                </small>
                            </div>
                        </div>
                    </div>
                    <?php
                        }
                        ?>
                </div>
            </div>
        </section>
        <!-- gallery end -->

        <section id="contact">
            <p class="h1 fw-bold">Contact Us</p>
            <form id=" contact" class=" p-4 m-3 rounded-3 text-white" style="background-color:#252953;">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control bg-white" id="exampleFormControlInput1"
                        placeholder="masukan nama anda">
                </div>
                <div class="mb-3">
                    <label for="nohp" class="form-label">No HP</label>
                    <input type="tel" class="form-control bg-white" id="exampleFormControlInput1"
                        placeholder="masukan no hp anda">
                </div>
                <div class="mb-3">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                    <select class="form-control form-select bg-white" id="jenis_kelamin">
                        <option selected>Pilih...</option>
                        <option value="1">Laki-Laki</option>
                        <option value="2">Perempuan</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="exampleFormControlInput3" class="form-label">Email</label>
                    <input type="email" class="form-control bg-white" id="exampleFormControlInput1"
                        placeholder="name@example.com">
                </div>
                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Pesan</label>
                    <textarea class="form-control bg-white" id="exampleFormControlTextarea1" rows="3"
                        placeholder="masukan pesan"></textarea>
                </div>
                <div class="mb-3">
                    <button class="rounded-2 "><a href="#submit" class="btn text-decoration-none ">Submit</a></button>
                </div>
            </form>
        </section>

        <section id="schedule">
            <p class="h1 fw-bold">Jadwal Kuliah & Kegiatan Mahasiswa</p>
            <div class="tr row row-cols-1 row-cols-md-4 g-3">
                <div class="col ">
                    <div class="card card-jadwal ">
                        <div class="card-body">
                            <div class="day">
                                <h1 class="text-center">Senin</h1>
                            </div>
                            <div class="matkul">
                                <p class="fw-bold">10.20-12.00</p>
                                <p>Basis Data</p>
                                <p>H.5.4</p>
                                <br>
                                <p class="fw-bold">12.30-15.00</p>
                                <p>Logika Informatika</p>
                                <p>H.5.3</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card card-jadwal ">
                        <div class="card-body">
                            <div class="day">
                                <h1 class="text-center">Selasa</h1>
                            </div>
                            <div class="matkul">
                                <p class="fw-bold">08.40-10.20</p>
                                <p>Basis Data</p>
                                <p>D.2.K</p>
                                <br>
                                <p class="fw-bold">12.30</p>
                                <p>Pendidikan Kewarganegaraan</p>
                                <p>Kulino</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col ">
                    <div class="card card-jadwal">
                        <div class="card-body">
                            <div class="day">
                                <h1 class="text-center">Rabu</h1>
                            </div>
                            <div class="matkul">
                                <p class="fw-bold">09.30-12.00</p>
                                <p>Rekayasa Perangkat Lunak</p>
                                <p>H.3.9</p>
                                <br>
                                <p class="fw-bold">12.30-15.00</p>
                                <p>Sistem Operasi</p>
                                <p>H.5.4</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col ">
                    <div class="card card-jadwal">
                        <div class="card-body">
                            <div class="day">
                                <h1 class="text-center">Kamis</h1>
                            </div>
                            <div class="matkul">
                                <p class="fw-bold">08.40-10.20</p>
                                <p>Pemrograman Berbasis WEB</p>
                                <p>D.2.j</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col ">
                    <div class="card card-jadwal">
                        <div class="card-body">
                            <div class="day">
                                <h1 class="text-center">Jumat</h1>
                            </div>
                            <div class="matkul">
                                <p class="fw-bold">12.30</p>
                                <p>Probabilitas dan Statistika</p>
                                <p>H.3.2</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col ">
                    <div class="card card-jadwal">
                        <div class="card-body">
                            <div class="day">
                                <h1 class="text-center">Sabtu</h1>
                            </div>
                            <div class="matkul">
                                <p class="fw-bold">-</p>
                                <br>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card card-jadwal">
                        <div class="card-body">
                            <div class="day">
                                <h1 class="text-center">Minggu</h1>
                            </div>
                            <div class="matkul">
                                <p class="fw-bold">-</p>
                                <br>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section id="profile" class="container mb-5">
            <div class="container rounded-5 p-5" style="background-color: #252953; width: auto; height: auto;">
                <!-- Judul Halaman -->
                <h3 class="h2 fw-bold mb-4 p-4 text-center text-white">Profile Mahasiswa</h3>

                <!-- Card Profil -->
                <div class="text-white">
                    <div class="card-body">

                        <div class="profile-container d-flex gap-5 align-items-center justify-content-center flex-wrap "
                            style="margin:auto;">
                            <!-- Foto -->
                            <div class=" text-center mb-3 mb-md-0">
                                <img src="img/profile-almet.jpg" alt="Foto Mahasiswa" class="rounded-circle img-fluid"
                                    style="width: 150px; height: 150px; object-fit: cover;">
                            </div>

                            <!-- Data -->
                            <div class="">
                                <h5 class="fw-semibold mb-1">
                                    Muhammad Syafiq Al Fajri</h5>
                                <table class="table-borderless mb-0">
                                    <tbody>
                                        <tr>
                                            <th class="text-start" style="width: 150px;">NIM</th>
                                            <td>: A11.2024.15679</td>
                                        </tr>
                                        <tr>
                                            <th class="text-start">Program Studi</th>
                                            <td>: Teknik Informatika</td>
                                        </tr>
                                        <tr>
                                            <th class="text-start">Email</th>
                                            <td>: 111202415698@mhs.dinus.ac.id</td>
                                        </tr>
                                        <tr>
                                            <th class="text-start">Telepon</th>
                                            <td>:0813 9352 8987</td>
                                        </tr>
                                        <tr>
                                            <th class="text-start align-top">Alamat</th>
                                            <td class="align-top">: Jl. Gergaji Palem V, Semarang</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="social-container">
            <a href="https://wa.me/6281393528987" target="_blank" class="social-icon wa">
                <i class="fab fa-whatsapp"></i>
            </a>

            <a href="https://instagram.com/safq.alf" target="_blank" class="social-icon ig">
                <i class="fab fa-instagram"></i>
            </a>

            <a href="https://github.com/al-Fajrii" target="_blank" class="social-icon gh">
                <i class="fab fa-github"></i>
            </a>
            <p class="text-center">&copy; 2025 Muhammad Syafiq Al Fajri</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script>
    let darkmode = localStorage.getItem("darkmode");
    const darkButton = document.getElementById("theme-switch-dark");
    const lightButton = document.getElementById("theme-switch-light");
    let isTransitioning = false;

    const enableDarkmode = () => {
        if (isTransitioning) return;
        isTransitioning = true;

        // Tambahkan class untuk animasi
        document.body.classList.add("mode-switching");

        // Delay untuk efek transisi yang smooth
        setTimeout(() => {
            document.body.classList.add("darkmode");
            localStorage.setItem("darkmode", "active");
            updateButtonStates(true);

            // Hapus class animasi setelah transisi selesai
            setTimeout(() => {
                document.body.classList.remove("mode-switching");
                isTransitioning = false;
            }, 800);
        }, 100);
    };

    const disableDarkmode = () => {
        if (isTransitioning) return;
        isTransitioning = true;

        // Tambahkan class untuk animasi
        document.body.classList.add("mode-switching");

        // Delay untuk efek transisi yang smooth
        setTimeout(() => {
            document.body.classList.remove("darkmode");
            localStorage.setItem("darkmode", null);
            updateButtonStates(false);

            // Hapus class animasi setelah transisi selesai
            setTimeout(() => {
                document.body.classList.remove("mode-switching");
                isTransitioning = false;
            }, 800);
        }, 100);
    };

    const updateButtonStates = (isDark) => {
        darkButton.classList.toggle("active", isDark);
        lightButton.classList.toggle("active", !isDark);

        // Animasi tombol
        if (isDark) {
            darkButton.style.transform = "scale(1.2)";
            lightButton.style.transform = "scale(1)";
        } else {
            lightButton.style.transform = "scale(1.2)";
            darkButton.style.transform = "scale(1)";
        }

        // Reset scale setelah animasi
        setTimeout(() => {
            darkButton.style.transform = "scale(1)";
            lightButton.style.transform = "scale(1)";
        }, 300);
    };

    // Set initial state
    if (darkmode === "active") {
        document.body.classList.add("darkmode");
        updateButtonStates(true);
    } else {
        updateButtonStates(false);
    }

    // Dark mode button - only enables dark mode, won't disable it
    darkButton.addEventListener("click", () => {
        if (!document.body.classList.contains("darkmode")) {
            enableDarkmode();
        }
    });

    // Light mode button - only disables dark mode
    lightButton.addEventListener("click", () => {
        if (document.body.classList.contains("darkmode")) {
            disableDarkmode();
        }
    });
    </script>
</body>

</html>