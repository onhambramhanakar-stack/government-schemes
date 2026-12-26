<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Government Schemes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #ffffff;
            color: #1f1f1f;
        }

        .topbar {
            background: #ffffff;
            border-bottom: 1px solid #ddd7ce;
        }

        .topbar .container-fluid {
            max-width: 1540px;
            padding: 0 18px;
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #111;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background:
                radial-gradient(circle at center, #e8efe9 0 24%, transparent 25%),
                radial-gradient(circle at center, #67aebd 0 43%, transparent 44%),
                radial-gradient(circle at center, #f5f2e9 0 58%, transparent 59%),
                linear-gradient(180deg, #e9b766 0 30%, #f9f7f1 30% 64%, #69a9b4 64% 100%);
            border: 1px solid #ddd4ca;
            box-shadow: 0 0 0 2px #faf8f3 inset;
            flex: 0 0 auto;
        }

        .brand-title {
            font-family: Georgia, "Times New Roman", serif;
            font-size: 28px;
            font-weight: 400;
            margin: 0;
        }

        .nav-link {
            color: #262626;
            font-size: 15px;
            padding: 1.15rem 1.35rem !important;
        }

        .nav-link:hover,
        .nav-link:focus,
        .nav-link.active {
            color: #000;
        }

        .hero-shell {
            padding: 0 10px 14px;
            background: #ffffff;
        }

        .hero-frame {
            max-width: 1540px;
            margin: 0 auto;
            background: #f3eee6;
            overflow: hidden;
            border: 1px solid #e1d9cf;
        }

        .hero-photo {
            width: 100%;
            height: 72vh;
            min-height: 520px;
            object-fit: cover;
            object-position: center 56%;
            display: block;
        }

        .section-block {
            max-width: 1540px;
            margin: 0 auto 20px;
            background: #ffffff;
            border: 1px solid #ddd4ca;
            padding: 32px 26px;
        }

        .section-block h2 {
            font-size: 30px;
            margin-bottom: 14px;
            font-weight: 500;
        }

        .section-block p,
        .section-block li {
            font-family: Arial, sans-serif;
            font-size: 15px;
            line-height: 1.7;
            color: #4a443d;
        }

        .project-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-top: 20px;
        }

        .project-card {
            border: 1px solid #ddd4ca;
            padding: 18px;
            background: #faf7f2;
        }

        .project-card h3 {
            font-size: 18px;
            margin-bottom: 8px;
            font-family: Georgia, "Times New Roman", serif;
        }

        footer {
            max-width: 1320px;
            margin: 0 auto 28px;
            padding: 18px 26px;
            color: #625c55;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        @media (max-width: 991px) {
            .brand-title {
                font-size: 22px;
            }

            .hero-photo {
                height: 54vh;
                min-height: 360px;
                object-position: center 54%;
            }
        }

        @media (max-width: 576px) {
            .topbar .container-fluid {
                padding: 0 14px;
            }

            .hero-shell {
                padding: 0 8px 20px;
            }

            .hero-photo {
                height: 40vh;
                min-height: 250px;
                object-position: center 52%;
            }

            .section-block {
                padding: 24px 18px;
            }
        }
    </style>
</head>
<body>
<header class="topbar">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="brand-wrap" href="index.php">
                <span class="brand-mark" aria-hidden="true"></span>
                <h1 class="brand-title">Government Schemes</h1>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="../backend/login.php">Sign In</a></li>
                    <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="#help">Help</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main>
    <section class="hero-shell">
        <div class="hero-frame">
            <img class="hero-photo" src="images.jpg" alt="Students using a laptop together">
        </div>
    </section>

    <section class="section-block" id="about">
        <h2>About</h2>
        <p>
            This portal helps citizens discover important government schemes in one place.
            Users can learn eligibility, check benefits, and apply online through a simple interface.
        </p>
    </section>

    <section class="section-block" id="contact">
        <h2>Contact Us</h2>
        <p>Email: support@govschemes.local</p>
        <p>Phone: +91 98765 43210</p>
        <p>Address: Citizen Service Center, Maharashtra, India</p>
    </section>

    <section class="section-block" id="projects">
        <h2>Projects</h2>
        <div class="project-list">
            <div class="project-card">
                <h3>Scheme Discovery</h3>
                <p>Browse available welfare schemes and understand their purpose quickly.</p>
            </div>
            <div class="project-card">
                <h3>Online Application</h3>
                <p>Apply digitally and reduce paperwork for eligible government programs.</p>
            </div>
            <div class="project-card">
                <h3>Status Tracking</h3>
                <p>Track submitted applications from the dashboard with clear status updates.</p>
            </div>
        </div>
    </section>

    <section class="section-block" id="help">
        <h2>Help</h2>
        <ul class="mb-0">
            <li>Create an account from the Register page.</li>
            <li>Sign in to browse schemes and apply.</li>
            <li>Use the dashboard to track application progress.</li>
        </ul>
    </section>
</main>

<footer>
    &copy; 2026 Government Schemes Portal
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
