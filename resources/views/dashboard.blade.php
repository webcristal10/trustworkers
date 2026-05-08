<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trustworkers Analytics</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
fetch('/api/visitor-locations')
    .then(res => res.json())
    .then(data => {
        data.forEach(loc => {
            if (!loc.lat || !loc.lng) return;

            L.circleMarker([loc.lat, loc.lng], {
                radius: 6,
                color: '#00ff9f',
                fillOpacity: 0.8
            })
            .addTo(map)
            .bindPopup(loc.city || 'Unknown');
        });
    });
</script>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #0f172a;
            color: #fff;
        }

        .layout {
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background: #020617;
            height: 100vh;
            padding: 20px;
        }

        .logo {
            font-size: 20px;
            font-weight: bold;
            color: #22c55e;
            margin-bottom: 40px;
        }

        .menu a {
            display: block;
            padding: 10px;
            color: #94a3b8;
            text-decoration: none;
        }

        .menu a:hover {
            color: #22c55e;
        }

        /* Main */
        .main {
            flex: 1;
            padding: 20px;
        }

        /* Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .card {
            background: #020617;
            padding: 20px;
            border-radius: 12px;
        }

        .card h3 {
            margin: 0;
            font-size: 14px;
            color: #94a3b8;
        }

        .card p {
            font-size: 22px;
            margin: 10px 0 0;
            color: #22c55e;
        }

        /* Grid */
        .grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .box {
            background: #020617;
            padding: 20px;
            border-radius: 12px;
        }

        canvas {
            width: 100% !important;
        }
        .card {
    background: linear-gradient(145deg, #020617, #020617);
    border: 1px solid rgba(34,197,94,0.2);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 30px rgba(34,197,94,0.2);
}
    </style>
</head>

<body>

<div class="layout">

    <div class="sidebar">
        <div class="logo">Trustworkers</div>

        <div class="menu">
            <a href="#">Dashboard</a>
            <a href="#">Analytics</a>
            <a href="#">Leads</a>
        </div>
    </div>

    <div class="main">

        <!-- Top Cards -->
        <div class="cards">
            <div class="card">
                <h3>Visitors</h3>
                <p id="visitors">0</p>
            </div>

            <div class="card">
                <h3>Active Users</h3>
                <p id="active">0</p>
            </div>

            <div class="card">
                <h3>Leads</h3>
                <p id="leads">0</p>
            </div>

            <div class="card">
                <h3>Conversion %</h3>
                <p id="conversion">0%</p>
            </div>
        </div>

        <!-- Charts -->
        <div class="grid">
            <div class="box">
    <h3>Live Activity</h3>
    <ul id="activity" style="list-style:none; padding:0;"></ul>
</div>

            <div class="box">
                <h3>Conversion Funnel</h3>
                <canvas id="funnelChart"></canvas>
            </div>

            <div class="box">
                <h3>Top Sections</h3>
                <canvas id="sectionChart"></canvas>
            </div>

        </div>
<div class="box" style="margin-top:20px;">
    <h3>Visitor Locations</h3>
    <div id="map" style="height:300px; border-radius:12px; overflow:hidden;"></div>
</div>
    </div>

</div>

<script>

const websiteId = new URLSearchParams(window.location.search).get('website_id') || 1;

function api(path) {
    return `${path}?website_id=${websiteId}`;
}

async function loadOverview() {
    const res = await fetch(api('/api/analytics/overview'));
    const data = await res.json();

    document.getElementById('visitors').innerText = data.total_visitors;
    document.getElementById('active').innerText = data.active_users;
    document.getElementById('leads').innerText = data.total_leads;
    document.getElementById('conversion').innerText = data.conversion_rate + '%';
}

async function loadFunnel() {
    const res = await fetch(api('/api/analytics/conversion-funnel'));
    const data = await res.json();

    new Chart(document.getElementById('funnelChart'), {
        type: 'bar',
        data: {
            labels: data.map(i => i.step),
            datasets: [{
                label: 'Funnel',
                data: data.map(i => i.total),
                backgroundColor: '#22c55e'
            }]
        }
    });
}

async function loadSections() {
    const res = await fetch(api('/api/analytics/top-sections'));
    const data = await res.json();

    new Chart(document.getElementById('sectionChart'), {
        type: 'bar',
        data: {
            labels: data.map(i => i.section_key),
            datasets: [{
                label: 'Views',
                data: data.map(i => i.total),
                backgroundColor: '#4ade80'
            }]
        }
    });
}

loadOverview();
loadFunnel();
loadSections();

// live refresh
setInterval(loadOverview, 3000);


async function loadActivity() {
    const res = await fetch(api('/api/analytics/live-activity'));
    const data = await res.json();

    const list = document.getElementById('activity');
    list.innerHTML = '';

    data.forEach(item => {
        const li = document.createElement('li');
        li.style.padding = "8px 0";
        li.style.borderBottom = "1px solid #1e293b";

        li.innerText = `${item.event_name} → ${item.page_path}`;
        list.appendChild(li);
    });
}

loadActivity();
setInterval(loadActivity, 3000);
let visitorMap = null;
let visitorMarkers = [];

async function loadMap() {
    if (!visitorMap) {
        visitorMap = L.map('map').setView([20, 0], 2);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png')
            .addTo(visitorMap);
    }

    visitorMarkers.forEach(marker => marker.remove());
    visitorMarkers = [];

    const res = await fetch('/api/visitor-locations');
    const data = await res.json();

    data.forEach(loc => {
        if (!loc.lat || !loc.lng) return;

        const marker = L.circleMarker([loc.lat, loc.lng], {
            radius: 7,
            color: '#22c55e',
            fillColor: '#22c55e',
            fillOpacity: 0.85
        })
        .addTo(visitorMap)
        .bindPopup(`${loc.city || 'Unknown'}, ${loc.country || ''}`);

        visitorMarkers.push(marker);
    });
}

loadMap();
setInterval(loadMap, 5000);


</script>

</body>
</html>
