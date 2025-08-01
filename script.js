let map;
let currentRoutePolyline = null;

function initMap() {
  map = new google.maps.Map(document.getElementById("map"), {
    center: { lat: 43.65107, lng: -79.347015 },
    zoom: 7,
  });

  const sourceInput = document.getElementById("source");
  const destinationInput = document.getElementById("destination");

  const savedSource = localStorage.getItem("source");
  const savedDestination = localStorage.getItem("destination");

  if (savedSource) sourceInput.value = savedSource;
  if (savedDestination) destinationInput.value = savedDestination;

  new google.maps.places.Autocomplete(sourceInput);
  new google.maps.places.Autocomplete(destinationInput);

  if (savedSource && savedDestination) {
    getTraffic();
  }
}

function clearInputs() {
  document.getElementById("source").value = "";
  document.getElementById("destination").value = "";

  localStorage.removeItem("source");
  localStorage.removeItem("destination");

  document.getElementById("trafficStatus").innerText = "";
  document.getElementById("lastUpdated").innerText = "";
}
/* -----------------------------------------------------------
   Dark‑mode toggle
----------------------------------------------------------- */
function toggleDarkMode () {
  const wrapper   = document.getElementById('themeWrapper');
  const prefersDM = wrapper.classList.toggle('dark-mode');   // add/remove class
  localStorage.setItem('darkMode', prefersDM ? 'on' : 'off');

  // optional label swap
  document.querySelector('label[for="darkModeToggle"]').textContent =
      prefersDM ? 'Light Mode' : 'Dark Mode';
}

// restore setting on page load
document.addEventListener('DOMContentLoaded', () => {
  if (localStorage.getItem('darkMode') === 'on') {
    document.getElementById('themeWrapper').classList.add('dark-mode');
    document.getElementById('darkModeToggle').checked = true;
    document.querySelector('label[for="darkModeToggle"]').textContent = 'Light Mode';
  }
});

window.addEventListener("DOMContentLoaded", () => {
  if (localStorage.getItem("darkMode") === "true") {
    document.body.classList.add("dark-mode");
    document.getElementById("darkModeToggle").checked = true;
    document.getElementById("toggleLabel").textContent = "Light Mode";
  }
});

async function getTraffic() {
  const source = document.getElementById("source").value;
  const destination = document.getElementById("destination").value;

  if (!source || !destination) {
    alert("Both source and destination are required.");
    return;
  }

  localStorage.setItem("source", source);
  localStorage.setItem("destination", destination);

  const apiKey = "AIzaSyBIyyTk4w4ku3Oxdo6AM6ZBrsGLpaWbJwI";
  const matrixUrl = `https://maps.googleapis.com/maps/api/distancematrix/json?origins=${encodeURIComponent(source)}&destinations=${encodeURIComponent(destination)}&departure_time=now&key=${apiKey}`;

  try {
    const proxyUrl = `https://api.allorigins.win/get?url=${encodeURIComponent(matrixUrl)}`;
    const res = await fetch(proxyUrl);
    const dataRaw = await res.json();
    const data = JSON.parse(dataRaw.contents);

    const normal = data.rows[0].elements[0].duration.value;
    const traffic = data.rows[0].elements[0].duration_in_traffic.value;
    const etaMinutes = Math.round(traffic / 60);
    const ratio = traffic / normal;

    let signal = "Green";
    if (ratio > 1.2 && ratio <= 1.5) signal = "Yellow";
    if (ratio > 1.5) signal = "Red";

    document.getElementById("trafficStatus").innerText = `Traffic Signal: ${signal.toUpperCase()}`;
    document.getElementById("lastUpdated").innerText = `Last updated: ${new Date().toLocaleTimeString()}`;
    document.getElementById("lastCheckedTime").innerText = new Date().toLocaleTimeString();

    await fetch(`update-status.php?status=${signal}&eta=${etaMinutes}`);
  

    // Routes API call
    const routeUrl = `https://routes.googleapis.com/directions/v2:computeRoutes`;

    const routeRes = await fetch(routeUrl, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-Goog-Api-Key": apiKey,
        "X-Goog-FieldMask": "routes.polyline.encodedPolyline"
      },
      body: JSON.stringify({
        origin: { address: source },
        destination: { address: destination },
        travelMode: "DRIVE"
      })
    });

    const routeData = await routeRes.json();

    if (routeData.routes && routeData.routes.length > 0) {
      const encodedPolyline = routeData.routes[0].polyline.encodedPolyline;
      const path = google.maps.geometry.encoding.decodePath(encodedPolyline);

      // Clear old polyline if exists
      if (currentRoutePolyline) {
        currentRoutePolyline.setMap(null);
      }

      currentRoutePolyline = new google.maps.Polyline({
        path,
        map,
        strokeColor: "#4285F4",
        strokeOpacity: 0.7,
        strokeWeight: 6
      });

      // 🔍 Auto-zoom to route
      const bounds = new google.maps.LatLngBounds();
      path.forEach((latLng) => bounds.extend(latLng));
      map.fitBounds(bounds);

    } else {
      console.error("No routes found in response");
      if (currentRoutePolyline) {
        currentRoutePolyline.setMap(null);
      }
    }
  } catch (error) {
    console.error("Traffic fetch failed", error);
    document.getElementById("trafficStatus").innerText = "Traffic fetch failed.";
  }
}

setInterval(() => {
  const src = document.getElementById("source").value;
  const dst = document.getElementById("destination").value;

  if (src && dst) {
    getTraffic();
    console.log("Auto-refreshed traffic at", new Date().toLocaleTimeString());
    
  }
}, 10000);