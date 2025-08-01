<?php include 'session.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About Us - Minute Rush</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet"/>
  <link rel="icon" href="TrafficLight.png" />  
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="trial.css">
  <style>
    body {
      background: linear-gradient(135deg, #d4f1f4 0%, #75e6da 100%); /* Baby Blue to Blue Green */
      font-family: 'Inter', sans-serif;
      color: #384959;
    }

    .content-wrapper {
      max-width: 1000px;
      margin: 40px auto;
      padding: 30px;
      background-color: #ffffffcc;
      border-radius: 16px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    h2 {
      font-weight: 600;
      margin-bottom: 20px;
      text-align: center;
    }

    p {
      line-height: 1.8;
    }

    footer {
      text-align: center;
    }
  </style>
</head>
<body id="themeWrapper">
  <div class="container-fluid p-3">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg rounded shadow-sm mb-3 custom-navbar">
      <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold text-light" href="dashboard.php">🚦 Minute Rush</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarLinks">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarLinks">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link text-light <?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-light <?php echo ($currentPage == 'about.php') ? 'active' : ''; ?>" href="about.php">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-light <?php echo ($currentPage == 'contact.php') ? 'active' : ''; ?>" href="contact.php">Contact</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-outline-light ms-2" href="logout.php">Logout</a>
          </li>
        </ul>
        </div>
      </div>
    </nav>

    <!-- About Content -->
    <div class="content-wrapper">
      <h2>About Minute Rush</h2>
      <p>Minute Rush is a smart traffic monitoring platform designed to make your city navigation simpler and more efficient. With real-time route suggestions, traffic alerts, and weather updates, we aim to help commuters save time and reduce road stress.</p>

      <p>We combine location intelligence, traffic analytics, and intuitive design to give you a smooth, seamless travel planning experience. Whether you're traveling for work, school, or leisure — Minute Rush gets you there faster.</p>

      <h4>Our Mission</h4>
      <p>To provide real-time, reliable, and user-friendly traffic solutions to modern commuters using smart technology and design.</p>

      <h4>Our Vision</h4>
      <p>To become the go-to platform for intelligent traffic routing, enhancing mobility across cities.</p>
    </div>
  </div>

  <!-- Footer (copied from dashboard) -->
  <footer class="bg-dark text-light pt-5 pb-4 mt-auto">
    <div class="container">
      <div class="row">

        <!-- About -->
        <div class="col-md-4 mb-4">
          <h5 class="mb-3" style="color:#74b9ff;">About Minute Rush</h5>
          <p style="color:#b2bec3;">
            Minute Rush is your smart traffic companion, providing real-time traffic updates, route optimization, and weather information to make your daily commute easier and stress-free.
          </p>
        </div>

        <!-- Quick Links -->
        <div class="col-md-3 mb-4">
          <h5 class="mb-3" style="color:#74b9ff;">Quick Links</h5>
          <ul class="list-unstyled" style="color:#b2bec3;">
            <li><a href="dashboard.php" class="text-light text-decoration-none">Home</a></li>
            <li><a href="about.php" class="text-light text-decoration-none">About Us</a></li>
            <li><a href="contact.php" class="text-light text-decoration-none">Contact</a></li>
            <li><a href="#" class="text-light text-decoration-none">Privacy Policy</a></li>
            <li><a href="#" class="text-light text-decoration-none">Terms of Service</a></li>
          </ul>
        </div>

        <!-- Contact Info -->
        <div class="col-md-3 mb-4">
          <h5 class="mb-3" style="color:#74b9ff;">Contact Info</h5>
          <p style="color:#b2bec3; margin-bottom: 0.25rem;">
            <strong>Address:</strong> 123 Main St, Toronto, ON, Canada
          </p>
          <p style="color:#b2bec3; margin-bottom: 0.25rem;">
            <strong>Email:</strong> <a href="mailto:support@minuterush.com" class="text-light text-decoration-none">support@minuterush.com</a>
          </p>
          <p style="color:#b2bec3;">
            <strong>Phone:</strong> +1 (555) 123-4567
          </p>
        </div>

        <!-- Social Media -->
        <div class="col-md-2 mb-4">
          <h5 class="mb-3" style="color:#74b9ff;">Follow Us</h5>
          <div class="d-flex gap-3">
            <a href="#" class="text-light fs-4" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
            <a href="#" class="text-light fs-4" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
            <a href="#" class="text-light fs-4" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            <a href="#" class="text-light fs-4" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

      </div>

      <hr style="border-color: #34495e;" />

      <div class="row">
        <div class="col text-center" style="color:#7f8c8d;">
          <small>&copy; <?php echo date('Y'); ?> Minute Rush. All rights reserved.</small>
        </div>
      </div>
    </div>
  </footer>

  <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
