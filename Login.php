<?php session_start(); // Start the session for error handling or user tracking ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login - Minute Rush</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" />

  <!-- Custom Login Page CSS -->
  <link rel="stylesheet" href="Login.css" />
</head>

<body>
  <main>
    <div class="container-login">
      <!-- App Logo -->
      <div class="logo">
        <img src="MinuteRushLogo.png" alt="Minute Rush Logo" />
      </div>

      <!-- Login Title -->
      <h2>Login</h2>

      <!-- Login Form -->
      <form method="post" action="auth.php">
        <!-- Username Field -->
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required />

        <!-- Password Field -->
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required />

        <!-- Submit Button -->
        <button type="submit">Login</button>
      </form>

      <!-- Registration Redirect -->
      <p style="text-align: center; font-size: 14px; margin-top: 20px;">
        Don't have an account?
        <a href="registration.php" id="show-register" style="color: #007BFF; font-weight: bold;">
          Sign Up
        </a>
      </p>

      <!-- Show error message if session has one -->
      <?php if (isset($_SESSION['error'])): ?>
        <p class="error"><?= htmlspecialchars($_SESSION['error']) ?></p>
        <?php unset($_SESSION['error']); ?>
      <?php endif; ?>
    </div>
  </main>

  <!-- Footer Section -->
  <footer class="bg-dark text-light pt-5 pb-4">
    <div class="container">
      <div class="row">
        <!-- About Section -->
        <div class="col-md-4 mb-4">
          <h5 class="mb-3">About Minute Rush</h5>
          <p>
            Minute Rush is your smart traffic companion, providing real-time traffic updates, route optimization,
            and weather information to make your daily commute easier and stress-free.
          </p>
        </div>

        <!-- Quick Links -->
        <div class="col-md-3 mb-4">
          <h5 class="mb-3">Quick Links</h5>
          <ul class="list-unstyled">
            <li><a href="#" class="text-light">Home</a></li>
            <li><a href="#" class="text-light">About Us</a></li>
            <li><a href="#" class="text-light">Contact</a></li>
            <li><a href="#" class="text-light">Privacy Policy</a></li>
            <li><a href="#" class="text-light">Terms of Service</a></li>
          </ul>
        </div>

        <!-- Contact Information -->
        <div class="col-md-3 mb-4">
          <h5 class="mb-3">Contact Info</h5>
          <p><strong>Address:</strong> 123 Main St, Toronto, ON, Canada</p>
          <p><strong>Email:</strong>
            <a href="mailto:support@minuterush.com" class="text-light">support@minuterush.com</a>
          </p>
          <p><strong>Phone:</strong> +1 (555) 123-4567</p>
        </div>

        <!-- Social Media Icons -->
        <div class="col-md-2 mb-4">
          <h5 class="mb-3">Follow Us</h5>
          <div class="d-flex gap-3">
            <a href="#" class="text-light fs-4" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
            <a href="#" class="text-light fs-4" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
            <a href="#" class="text-light fs-4" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            <a href="#" class="text-light fs-4" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>
      </div>

      <hr />

      <!-- Copyright -->
      <div class="row">
        <div class="col text-center">
          <small>&copy; <?= date('Y') ?> Minute Rush. All rights reserved.</small>
        </div>
      </div>
    </div>
  </footer>

  <!-- Smooth fade transition on login/registration page links -->
  <script>
    document.querySelectorAll('a').forEach(link => {
      const href = link.getAttribute('href');
      if (href && (href.includes("login.php") || href.includes("registration.php"))) {
        link.addEventListener('click', function (e) {
          e.preventDefault(); // Stop default navigation
          document.body.classList.add('fade-out'); // Add animation class
          setTimeout(() => {
            window.location.href = this.href; // Redirect after delay
          }, 400);
        });
      }
    });
  </script>
</body>
</html>
