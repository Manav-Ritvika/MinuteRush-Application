<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// DB Connection
$conn = new mysqli("localhost", "root", "", "smart_traffic_monitor");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function generate_uuid() {
    return sprintf(
        '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff), mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
    );
}


$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $postal_code = trim($_POST['postal_code']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Basic validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($phone) ||
        empty($address) || empty($city) || empty($postal_code) ||
        empty($username) || empty($password) || empty($confirm_password)) {
        $message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
    } else {
        // Check for duplicate username
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "Username already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert into users table
            $uuid = generate_uuid(); // 🔑 generate UUID
            $stmt_insert_user = $conn->prepare("INSERT INTO users (uuid, username, password) VALUES (?, ?, ?)");
            $stmt_insert_user->bind_param("sss", $uuid, $username, $hashed_password);


            if ($stmt_insert_user->execute()) {
                $user_id = $stmt_insert_user->insert_id;

                // Insert into user_details table
                $stmt_insert_details = $conn->prepare("INSERT INTO user_details (user_id, first_name, last_name, email, phone, address, city, postal_code) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt_insert_details->bind_param("isssssss", $user_id, $first_name, $last_name, $email, $phone, $address, $city, $postal_code);

                if ($stmt_insert_details->execute()) {
                    $_SESSION['success'] = "Registration successful! You can now login.";
                    header("Location: login.php");
                    exit();
                } else {
                    $message = "Error saving user details: " . $conn->error;
                }
                $stmt_insert_details->close();
            } else {
                $message = "Error creating user: " . $conn->error;
            }
            $stmt_insert_user->close();
        }
        $stmt->close();
    }
}

$conn->close();
?>
<!-- HTML Code -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Register - Minute Rush</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" />
  <link rel="stylesheet" href="registration.css" />
  
</head>
<body>
  <main>
    <div class="container-register">
      <div class="logo">
        <img src="MinuteRushLogo.png" alt="Minute Rush Logo" />
      </div>

      <h2>Create Your Account</h2>

      <?php if (!empty($message)): ?>
        <p class="error"><?= htmlspecialchars($message) ?></p>
      <?php endif; ?>

      <?php if (isset($_SESSION['success'])): ?>
        <p class="success"><?= htmlspecialchars($_SESSION['success']) ?></p>
        <?php unset($_SESSION['success']); ?>
      <?php endif; ?>

      <form action="registration.php" method="POST">
        <div class="form-row">
          <div class="left-column">
            <div class="row-pair">
              <input type="text" name="first_name" placeholder="First Name" required />
              <input type="text" name="last_name" placeholder="Last Name" required />
            </div>
            <input type="email" name="email" placeholder="Email" required />
            <input type="text" name="phone" placeholder="Phone Number" required />
            <input type="text" name="address" placeholder="Street Address" required />
            <div class="row-pair">
              <input type="text" name="city" placeholder="City" required />
              <input type="text" name="postal_code" placeholder="Postal Code" required />
            </div>
          </div>

          <div class="right-column">
            <h3>Enter Credentials</h3>
            <input type="text" name="username" placeholder="Choose Username *" required />
            <input type="password" name="password" placeholder="Password *" required />
            <input type="password" name="confirm_password" placeholder="Confirm Password *" required />
          </div>
        </div>

        <button type="submit">Register</button>
      </form>

      <p style="text-align: center; font-size: 14px; margin-top: 20px;">
        Already have an account?
        <a href="login.php" style="color: #007BFF; text-decoration: none; font-weight: bold;">Login here</a>.
      </p>
    </div>
  </main>

  <footer class="bg-dark text-light">
    <div class="container">
      <div class="row">
        <div class="col-md-4 mb-4">
          <h5>About Minute Rush</h5>
          <p>Minute Rush provides real-time traffic updates and smart commuting tools to ease your journey.</p>
        </div>
        <div class="col-md-3 mb-4">
          <h5>Quick Links</h5>
          <ul class="list-unstyled">
            <li><a href="#" class="text-light">Home</a></li>
            <li><a href="#" class="text-light">About Us</a></li>
            <li><a href="#" class="text-light">Contact</a></li>
            <li><a href="#" class="text-light">Privacy Policy</a></li>
          </ul>
        </div>
        <div class="col-md-3 mb-4">
          <h5>Contact Info</h5>
          <p><strong>Email:</strong> support@minuterush.com</p>
          <p><strong>Phone:</strong> +1 (555) 123-4567</p>
        </div>
        <div class="col-md-2 mb-4">
          <h5>Follow Us</h5>
          <a href="#" class="text-light me-3">FB</a>
          <a href="#" class="text-light me-3">TW</a>
          <a href="#" class="text-light">IG</a>
        </div>
      </div>
      <hr />
      <div class="text-center">&copy; <?= date('Y') ?> Minute Rush. All rights reserved.</div>
    </div>
  </footer>

  <script>
    // Fade out transition for login/registration navigation
    document.querySelectorAll('a').forEach(link => {
      const href = link.getAttribute('href');
      if (href && (href.includes("login.php") || href.includes("registration.php"))) {
        link.addEventListener('click', function (e) {
          e.preventDefault();
          document.body.classList.add('fade-out');
          setTimeout(() => {
            window.location.href = this.href;
          }, 400);
        });
      }
    });
  </script>
</body>
</html>
