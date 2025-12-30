<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sonare Electric Works</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            font-family: 'Segoe UI', sans-serif;
            scroll-behavior: smooth;
        }

        /* NAVBAR */
        .navbar{
            background: #0f0f0f;
        }

        /* HERO SECTION */
        .hero {
            height: 100vh;
            background:
                linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                url("https://images.unsplash.com/photo-1581092919534-3b39a6e2f8b8") no-repeat center center/cover;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
            animation: float 15s linear infinite;
            z-index: 1;
        }

        @keyframes float {
            0% { transform: rotate(0deg) translateX(0); }
            50% { transform: rotate(180deg) translateX(50px); }
            100% { transform: rotate(360deg) translateX(0); }
        }

        .hero .container {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3rem;
            animation: fadeInDown 1s ease forwards;
        }

        .hero h1 span{
            color: #ffc107;
        }

        .hero p {
            font-size: 1.25rem;
            margin-top: 1rem;
            animation: fadeInUp 1s 0.5s ease forwards;
        }

        .btn-warning{
            font-weight: 600;
            margin-top: 2rem;
            animation: pulse 2s infinite;
        }

        @keyframes fadeInDown {
            0% { opacity: 0; transform: translateY(-30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* SERVICES */
        .service-card{
            border-radius: 16px;
            transition: all 0.3s ease;
            background: #fff;
        }

        .service-card:hover{
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.25);
        }

        .icon{
            font-size: 44px;
            color: #ffc107;
        }

        /* COUNTER */
        .counter-section{
            background: #0f0f0f;
            color: #fff;
        }

        .counter-box{
            background: #1a1a1a;
            padding: 30px;
            border-radius: 16px;
        }

        .counter-box h2{
            font-size: 42px;
            color: #ffc107;
        }

        /* WHY US */
        .why-box{
            background: #ffffff;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        /* FOOTER */
        footer{
            background: #0f0f0f;
            color: #bbb;
            position: relative;
        }

        /* ADMIN LOGIN BUTTON */
        .admin-login{
            position: fixed;
            bottom: 15px;
            right: 15px;
            width: 45px;
            opacity: 0.7;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .admin-login:hover{
            opacity: 1;
            transform: scale(1.3);
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">⚡ Sonare Electric Works</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="menu" class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item">
                    <a class="nav-link btn btn-warning text-dark px-3 ms-2" href="appointment.php"  target="_blank">
                        Book Service 
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero d-flex align-items-center">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">
             <span>Electrical Services</span>
        </h1>
        <p class="lead mt-3">
            Safe • Reliable • Affordable Solutions
        </p>
        <a href="appointment.php" class="btn btn-warning btn-lg" target="_blank">
            Book Service
        </a>
    </div>
</section>

<!-- SERVICES -->
<section id="services" class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Our Services</h2>
        <div class="row g-4">

            <div class="col-md-4">
                <div class="card service-card text-center p-4">
                    <div class="icon">🔧</div>
                    <h5 class="mt-3">New Wiring</h5>
                    <p>Complete wiring solutions for homes & shops.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card service-card text-center p-4">
                    <div class="icon">💡</div>
                    <h5 class="mt-3">Fan / Light Fitting</h5>
                    <p>Installation of fans, LEDs & decorative lights.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card service-card text-center p-4">
                    <div class="icon">🔌</div>
                    <h5 class="mt-3">Switch Board Repair</h5>
                    <p>Repair & replacement of switches and sockets.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card service-card text-center p-4">
                    <div class="icon">⚠️</div>
                    <h5 class="mt-3">Short Circuit Issue</h5>
                    <p>Fast diagnosis and safe problem resolution.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card service-card text-center p-4">
                    <div class="icon">🛠️</div>
                    <h5 class="mt-3">Other Electrical Work</h5>
                    <p>All types of electrical maintenance services.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- EXPERIENCE COUNTER -->
<section class="counter-section py-5">
    <div class="container">
        <div class="row text-center g-4">

            <div class="col-md-3">
                <div class="counter-box">
                    <h2>15+</h2>
                    <p>Years Experience</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="counter-box">
                    <h2>1200+</h2>
                    <p>Projects Completed</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="counter-box">
                    <h2>900+</h2>
                    <p>Happy Clients</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="counter-box">
                    <h2>24/7</h2>
                    <p>Support Available</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="bg-light py-5" id="about">
    <div class="container">
        <h2 class="text-center fw-bold mb-4">Why Choose Us?</h2>
        <div class="row g-4 text-center">

            <div class="col-md-3">
                <div class="why-box">✔ Skilled Electricians</div>
            </div>

            <div class="col-md-3">
                <div class="why-box">✔ Safety First Work</div>
            </div>

            <div class="col-md-3">
                <div class="why-box">✔ Affordable Pricing</div>
            </div>

            <div class="col-md-3">
                <div class="why-box">✔ On-Time Service</div>
            </div>

        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="text-center py-3">
    <p class="mb-1">© 2025 Sonare Electric Works | All Rights Reserved</p>
</footer>

<!-- ADMIN LOGIN BUTTON -->
<a href="login.php" class="admin-login" title="Admin Login" target="_blank">
    <img src="https://cdn-icons-png.flaticon.com/512/3524/3524659.png" alt="admin">
</a>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
