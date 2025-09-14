<?php
session_start();

// Database connection
$mysqli = new mysqli("localhost", "root", "", "eyeclinic");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $first_name = trim($_POST['first_name'] ?? '');
    $middle_initial = trim($_POST['middle_initial'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validate required fields
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all required fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Check if email already exists
        $check = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Email is already registered.";
        } else {
            // Insert user
            $stmt = $mysqli->prepare("INSERT INTO users (first_name, middle_initial, last_name, email, password) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $first_name, $middle_initial, $last_name, $email, $hashed_password);

            if ($stmt->execute()) {
                $_SESSION['success'] = "Registration successful! You can now log in.";
                header("Location: login.php");
                exit;
            } else {
                $error = "Database error: " . $stmt->error;
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Eyesee Clinic</title>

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
            <a href="index.php" class="navbar-brand d-flex align-items-center">
                <i class="fas fa-glasses text-primary fs-3 me-2"></i>
                <h2 class="m-0 text-primary">Eyesee Optical Clinic</h2>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="service.html">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="appointment.html">Appointment</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
                </ul>
                <div class="d-flex ms-lg-3">
                    <a href="register.php" class="btn btn-primary me-2 active">Register</a>
                    <a href="login.php" class="btn btn-outline-primary">Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- 🔹 Register Form -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <img src="https://cdn-icons-png.flaticon.com/512/1040/1040230.png" alt="Clinic Logo"
                                width="70" class="mb-2">
                            <h3 class="fw-bold">Create your Account</h3>
                            <p class="text-muted">Join Eyesee Clinic today</p>
                        </div>

                        <!-- ✅ Display error if exists -->
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <form action="register.php" method="post">
                            <div class="mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" name="first_name" class="form-control"
                                    placeholder="Enter your First name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Middle Initial</label>
                                <input type="text" name="middle_initial" class="form-control"
                                    placeholder="Enter your Middle name" maxlength="1">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" name="last_name" class="form-control"
                                    placeholder="Enter your Last name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email address</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter email"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Create password" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="confirm_password" class="form-control"
                                    placeholder="Confirm password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Sign Up</button>
                        </form>

                        <p class="text-center mt-3">
                            Already have an account? <a href="login.php" class="link-accent">Login</a>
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
</body>

</html>