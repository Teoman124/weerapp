<!DOCTYPE html>
<html>

<head>
    <title>Weer Kaart</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map {
            height: 500px;
            width: 100%;
        }
    </style>
</head>

<body>
    <div style="padding: 20px;">
        <input type="text" id="city" placeholder="Voer een stad in...">
        <button onclick="searchCity()">Zoeken</button>
    </div>
    <h1>Weer Kaart</h1>
    <div id="map"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const map = L.map('map').setView([52.1, 5.1], 7);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);
    </script>
</body>

</html>

<script>
    let marker = null;

    async function searchCity() {
        const city = document.getElementById('city').value;

        const response = await fetch(`/api/weather/${city}`);
        const data = await response.json();

        console.log(data); // Bekijk in DevTools

        // Verwijder oude marker
        if (marker) {
            map.removeLayer(marker);
        }

        // Nieuwe marker plaatsen
        marker = L.marker([data.coord.lat, data.coord.lon]).addTo(map);
        marker.bindPopup(`<strong>${data.name}</strong>`).openPopup();

        // Zoom naar locatie
        map.setView([data.coord.lat, data.coord.lon], 10);
    }
</script>