<?php
// Start session and include DB config
include 'session.php';
require 'config.php'; // Database connection

// Get current logged-in user ID from session
$user_id = $_SESSION['user_id'];

// Prepare and execute query to fetch up to 2 saved routes for this user
$stmt = $conn->prepare("SELECT id, route_name, source, destination FROM saved_routes WHERE user_id = ? LIMIT 2");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$savedRoutes = [];
while ($row = $result->fetch_assoc()) {
    $savedRoutes[] = $row;
}
$stmt->close();
?>
<!-- HTML Code -->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Minute Rush</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />

  <!-- Favicon -->
  <link rel="icon" href="TrafficLight.png" />

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" />

  <!-- Custom Stylesheet -->
  <link rel="stylesheet" href="trial.css" />
  <link rel="stylesheet" href="Dashboard.css" />
</head>

<body id="themeWrapper" class="bg-dark text-light">
  <div class="container-fluid p-3">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg rounded shadow-sm mb-3 bg-secondary">
      <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold text-light" href="#">🚦 Minute Rush</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarLinks" aria-controls="navbarLinks" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarLinks">
          <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link text-light <?= ($currentPage == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-light <?= ($currentPage == 'about.php') ? 'active' : ''; ?>" href="about.php">About</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-light <?= ($currentPage == 'contact.php') ? 'active' : ''; ?>" href="contact.php">Contact</a>
            </li>

            <li class="nav-item">
              <a class="btn btn-outline-light ms-2" href="logout.php">Logout</a>
            </li>
          </ul>
        </div>
        
      </div>
    </nav>

    <!-- Welcome Message -->
    <div class="d-flex justify-content-center my-1">
      <div id="welcomeMessage" class="alert alert-info shadow-sm rounded-pill px-4 text-center"></div>
    </div>

    <!-- Page Layout -->
    <div class="row">

      <!-- Left Sidebar (Weather info) -->
      <aside class="col-lg-2 col-md-3 mb-4">
        <div class="bg-light text-dark p-3 rounded shadow-sm">
          <h5>🌤️ Weather</h5>
          <p class="mb-1">Toronto: 22°C, Sunny</p>
          <p>Waterloo: 18°C, Cloudy</p>
        </div>
      </aside>

      <!-- Main Content (Inputs and actions) -->
      <main class="col-lg-8 col-md-6 mb-4">
        <div class="p-4 bg-light rounded shadow-sm text-dark">
          <h2 class="mb-4 text-center">🚦 Let's Start</h2>

          <!-- Source input -->
          <div class="mb-3">
            <label for="source" class="form-label">From (Source Location)</label>
            <input id="source" type="text" class="form-control" placeholder="e.g. Toronto, ON" autocomplete="off" />
          </div>

          <!-- Destination input -->
          <div class="mb-3">
            <label for="destination" class="form-label">To (Destination Location)</label>
            <input id="destination" type="text" class="form-control" placeholder="e.g. Waterloo, ON" autocomplete="off" />
          </div>

          <!-- Action Buttons: Check Traffic, Clear, Swap -->
          <div class="mb-3 d-flex gap-2 justify-content-center flex-wrap">
            <button class="btn btn-primary" onclick="getTraffic()">Check Traffic</button>
            <button class="btn btn-secondary" onclick="clearInputs()">🧹 Clear</button>
            <button class="btn btn-info" id="swapBtn" title="Swap Source and Destination">🔄 Swap</button>
          </div>

          <!-- Save Route Form (hidden inputs + optional name) -->
          <div class="save-route-wrapper">
            <form id="saveRouteForm" method="POST" action="save_route.php" class="save-route-form" onsubmit="return prepareSaveRoute()">
              <input type="text" name="route_name" class="form-control mb-2" placeholder="Route name (optional)" maxlength="50" />
              <input type="hidden" name="source" id="sourceInput" />
              <input type="hidden" name="destination" id="destinationInput" />
              <button type="submit" class="btn btn-success">Save Route</button>
            </form>
          </div>

          <!-- Dark Mode Toggle -->
          <div class="d-flex justify-content-center mb-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="darkModeToggle" onchange="toggleDarkMode()" />
              <label class="form-check-label" for="darkModeToggle">Dark Mode</label>
            </div>
          </div>

          <!-- Status & Map -->
          <div class="d-flex flex-column align-items-center">
            <div class="alert alert-secondary w-100 text-center" id="trafficStatus">Waiting for input...</div>
            <div id="lastUpdated" class="text-muted text-center small mt-2"></div>
          </div>

          <div id="map" style="height: 300px; border: 1px solid #ddd; margin-top: 15px;"></div>
        </div>
      </main>

      <!-- Right Sidebar -->
      <aside class="col-lg-2 col-md-3 mb-4">

        <!-- Last Checked Info -->
        <div class="bg-light text-dark p-3 rounded shadow-sm mb-3">
          <h5>🕒 Last Checked</h5>
          <label for="Bar" class="form-label">Latest Inquiry</label>
          <p id="lastCheckedTime" class="small text-muted mb-0"></p>
        </div>

        <!-- Recent Routes List -->
        <div class="bg-light text-dark p-3 rounded shadow-sm mb-3">
          <h5>📍 Recent Routes</h5>
          <ul id="recentRoutes" class="list-unstyled">
            <?php if (count($savedRoutes) > 0) : ?>
              <?php foreach ($savedRoutes as $route) : 
                // Use route_name if set, else fallback to "source → destination"
                $displayName = $route['route_name'] ?: htmlspecialchars($route['source']) . " → " . htmlspecialchars($route['destination']);
                // Escape for JS attributes
                $sourceJs = htmlspecialchars($route['source'], ENT_QUOTES);
                $destJs = htmlspecialchars($route['destination'], ENT_QUOTES);
              ?>
                <li>
                  <form method="POST" action="delete_route.php" class="d-flex align-items-center gap-2 mb-0">
                    <input type="hidden" name="route_id" value="<?= $route['id'] ?>" />
                    <!-- Clicking text loads the route -->
                    <button type="button" class="recent-route-link" onclick="loadRoute('<?= $sourceJs ?>', '<?= $destJs ?>')">
                      <?= htmlspecialchars($displayName) ?>
                    </button>
                    <!-- Delete button with confirmation -->
                    <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Delete this saved route?')">🗑</button>
                  </form>
                </li>
              <?php endforeach; ?>
            <?php else : ?>
              <li><em>No saved routes yet.</em></li>
            <?php endif; ?>
          </ul>
        </div>

        <!-- Alerts Section -->
        <div class="bg-light text-dark p-3 rounded shadow-sm">
          <h5>⚠️ Alerts</h5>
          <p>No alerts at the moment.</p>
        </div>
      </aside>
    </div>
  </div>

  <!-- Bootstrap Bundle (JS + Popper) -->
  <script src="bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Custom Script -->
  <script src="script.js"></script>

  <!-- Google Maps API with callback to initMap -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBIyyTk4w4ku3Oxdo6AM6ZBrsGLpaWbJwI&libraries=places,geometry&callback=initMap" async defer></script>

  <!-- Welcome Message Typing Animation -->
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const username = "<?= addslashes($_SESSION['username']); ?>";
      const message = `👋 Welcome to the Minute Rush, ${username}!`;
      const el = document.getElementById("welcomeMessage");
      let index = 0;

      function typeWriter() {
        if (index < message.length) {
          el.textContent += message.charAt(index);
          index++;
          setTimeout(typeWriter, 40);
        }
      }

      typeWriter();
    });

    // Load saved route into input fields
    function loadRoute(source, destination) {
      document.getElementById('source').value = source;
      document.getElementById('destination').value = destination;
    }

    // Copy visible inputs into hidden fields before saving route
    function prepareSaveRoute() {
      const sourceVal = document.getElementById('source').value.trim();
      const destVal = document.getElementById('destination').value.trim();

      if (!sourceVal || !destVal) {
        alert('Please enter both source and destination before saving a route.');
        return false;
      }

      document.getElementById('sourceInput').value = sourceVal;
      document.getElementById('destinationInput').value = destVal;

      return true;
    }

    // Swap source and destination with animation
    document.getElementById('swapBtn').addEventListener('click', () => {
      const sourceInput = document.getElementById('source');
      const destInput = document.getElementById('destination');
      const btn = document.getElementById('swapBtn');

      btn.classList.add('swap-animate');

      setTimeout(() => {
        const temp = sourceInput.value;
        sourceInput.value = destInput.value;
        destInput.value = temp;
      }, 100);

      setTimeout(() => {
        btn.classList.remove('swap-animate');
      }, 300);
    });

    // Toggle Dark Mode manually (optional)
    function toggleDarkMode() {
      const wrapper = document.getElementById('themeWrapper');
      if (document.getElementById('darkModeToggle').checked) {
        wrapper.classList.add('bg-dark', 'text-light');
        wrapper.classList.remove('bg-light', 'text-dark');
      } else {
        wrapper.classList.remove('bg-dark', 'text-light');
        wrapper.classList.add('bg-light', 'text-dark');
      }
    }

    // Clear inputs helper function (assuming it's needed)
    function clearInputs() {
      document.getElementById('source').value = '';
      document.getElementById('destination').value = '';
      document.getElementById('trafficStatus').textContent = 'Waiting for input...';
      document.getElementById('lastUpdated').textContent = '';
    }
  </script>

  <!-- Footer -->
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
            <li><a href="#" class="text-light text-decoration-none">Home</a></li>
            <li><a href="#" class="text-light text-decoration-none">About Us</a></li>
            <li><a href="#" class="text-light text-decoration-none">Contact</a></li>
            <li><a href="#" class="text-light text-decoration-none">Privacy Policy</a></li>
            <li><a href="#" class="text-light text-decoration-none">Terms of Service</a></li>
          </ul>
        </div>

        <!-- Contact Info -->
        <div class="col-md-3 mb-4">
          <h5 class="mb-3" style="color:#74b9ff;">Contact Info</h5>
          <p style="color:#b2bec3;"><strong>Address:</strong> 123 Main St, Toronto, ON, Canada</p>
          <p style="color:#b2bec3;"><strong>Email:</strong> <a href="mailto:support@minuterush.com" class="text-light text-decoration-none">support@minuterush.com</a></p>
          <p style="color:#b2bec3;"><strong>Phone:</strong> +1 (555) 123-4567</p>
        </div>

        <!-- Social Media -->
        <div class="col-md-2 mb-4">
          <h5 class="mb-3" style="color:#74b9ff;">Follow Us</h5>
          <div class="d-flex gap-3">
            <a href="#" class="text-light fs-4"><i class="bi bi-facebook"></i></a>
            <a href="#" class="text-light fs-4"><i class="bi bi-twitter"></i></a>
            <a href="#" class="text-light fs-4"><i class="bi bi-instagram"></i></a>
            <a href="#" class="text-light fs-4"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

      </div>

      <hr style="border-color: #34495e;" />

      <div class="row">
        <div class="col text-center" style="color:#7f8c8d;">
          <small>&copy; <?= date('Y'); ?> Minute Rush. All rights reserved.</small>
        </div>
      </div>
    </div>
  </footer>

</body>

</html>
