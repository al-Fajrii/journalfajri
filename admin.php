<?php
session_start();

include "conect.php";  

//check jika belum ada user yang login arahkan ke halaman login
if (!isset($_SESSION['username'])) { 
	header("location:login.php"); 
} 
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal | Admin</title>
    <link rel="icon" href="img/logo.png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <style>
    html {
        position: relative;
        min-height: 100%;
    }

    body {
        margin-bottom: 100px;
        /* Margin bottom by footer height */
    }

    :root {
        --bs-body-bg: #ffffff;
        --fs-body-bg: #000000;
        --border-color: #000000;
        --footer-bg-color: #c0c8d2;
        --btn-color: #fffdfdff;
        --bg-form: #ffffff;
    }

    nav {
        background-color: var(--bs-body-bg);
        padding: 10px 20px;
        border-bottom: 1px solid var(--border-color);
    }


    footer {
        background-color: var(--bs-body-bg);
        position: absolute;
        bottom: 0;
        width: 100%;
        height: 100px;
        text-align: center;
        font-size: 16px;
        border-top: 1px solid var(--border-color);
        /* Set the fixed height of the footer here */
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
    </style>
</head>

<body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-sm sticky-top ">
        <div class="container">
            <a class="navbar-brand" target="_blank" href=".">My Daily Journal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php?page=dashboard">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php?page=article">Article</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php?page=gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php?page=user">User</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-danger fw-bold" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <?= $_SESSION['username']?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- nav end -->
    <!-- content begin -->
    <section id="content" class="p-5">
        <div class="container">
            <?php
        if(isset($_GET['page'])){
        ?>
            <h4 class="lead display-6 pb-2 border-bottom border-danger-subtle"><?= ucfirst($_GET['page'])?></h4>
            <?php
            include($_GET['page'].".php");
        }else{
        ?>
            <h4 class="lead display-6 pb-2 border-bottom border-danger-subtle">Dashboard</h4>
            <?php
            include("dashboard.php");
        }
        ?>
        </div>
    </section>
    <!-- content end -->
    <!-- footer begin -->
    <footer class="text-center p-4">
        <div>
            <a href="https://instagram.com/safq.alf" target="_blank" class="social-icon ig"><i
                    class="bi bi-instagram h2 p-2"></i></a>
            <a href="https://github.com/al-Fajrii" target="_blank" class="social-icon gh"><i
                    class="bi bi-github h2 p-2k"></i></a>
            <a href="https://wa.me/6281393528987" target="_blank" class="social-icon wa"><i
                    class="bi bi-whatsapp h2 p-2"></i></a>
        </div>
        <p>&copy; 2025 | My Daily Journal</p>
    </footer>
    <!-- footer end -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>
</body>

</html>