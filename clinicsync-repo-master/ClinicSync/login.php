<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Eyesee Clinic</title>

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Roboto:wght@500;700;900&display=swap"
        rel="stylesheet">

    <!-- Font Awesome & Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- 🔹 Topbar -->
    <div class="container-fluid bg-light p-2 d-none d-lg-block">
        <div class="row gx-0">
            <div class="col-lg-7 px-4 text-start">
                <small class="me-4"><i class="fa fa-map-marker-alt text-primary me-2"></i>Ma-a & Magallanes Anda, Davao
                    City</small>
                <small><i class="far fa-clock text-primary me-2"></i>Mon - Sat : 9:30 AM - 6:30 PM</small>
            </div>
            <div class="col-lg-5 px-4 text-end">
                <small class="me-4"><i class="fa fa-phone-alt text-primary me-2"></i>(082) 123-4567</small>
            </div>
        </div>
    </div>

    <!-- 🔹 Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a href="index.html" class="navbar-brand d-flex align-items-center">
                <i class="fas fa-glasses text-primary fs-3 me-2"></i>
                <h2 class="m-0 text-primary">Eyesee Optical Clinic</h2>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="service.html">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="appointment.html">Appointment</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
                </ul>
                <div class="d-flex ms-lg-3">
                    <a href="register.html" class="btn btn-outline-primary">Register</a>
                    <a href="login.html" class="btn btn-primary me-2 active">Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- 🔹 Login Form -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <img src="https://cdn-icons-png.flaticon.com/512/1040/1040230.png" alt="Clinic Logo"
                                width="70" class="mb-2">
                            <h3 class="fw-bold">Eyesee Clinic</h3>
                            <p class="text-muted">Login to your account</p>
                        </div>

                        <!-- ✅ Fixed form -->
                        <form action="login.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Email address</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter email" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" class="form-control" id="password"
                                        placeholder="Enter password" required>
                                    <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <input type="checkbox" id="remember">
                                    <label for="remember">Remember me</label>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>

                        <p class="text-center mt-3">
                            Don’t have an account? <a href="register.html" class="link-accent">Sign Up</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔹 Footer -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5">
        <div class="container pb-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <h5 class="text-light">Contact Us</h5>
                    <p><i class="fa fa-map-marker-alt me-2"></i> Ma-a & Magallanes Anda, Davao City</p>
                    <p><i class="fa fa-phone-alt me-2"></i> (082) 123-4567</p>
                    <p><i class="fa fa-envelope me-2"></i> eyeseeoptical@email.com</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔹 Scripts -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>

    <!-- 🔹 Show/Hide Password Script -->
    <script>
        const togglePassword = document.querySelector("#togglePassword");
        const password = document.querySelector("#password");

        togglePassword.addEventListener("click", function () {
            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);

            // toggle the eye icon
            this.querySelector("i").classList.toggle("bi-eye");
            this.querySelector("i").classList.toggle("bi-eye-slash");
        });
    </script>
</body>

</html>
