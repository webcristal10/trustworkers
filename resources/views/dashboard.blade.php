<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trustworkers Analytics</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js">

async function loadInsights() {
    try {
        const res = await fetch(api('/api/analytics/insights'));
        const data = await res.json();

        const container = document.getElementById('smartInsights');

        if (!container) return;

        container.innerHTML = '';

        data.forEach(item => {

            let bg = '#0f172a';
            let border = '#1e293b';
            let glow = 'rgba(59,130,246,.15)';
            let icon = '📊';

            if (item.level === 'success') {
                bg = 'rgba(34,197,94,.08)';
                border = 'rgba(34,197,94,.25)';
                glow = 'rgba(34,197,94,.15)';
                icon = '🚀';
            }

            if (item.level === 'warning') {
                bg = 'rgba(245,158,11,.08)';
                border = 'rgba(245,158,11,.25)';
                glow = 'rgba(245,158,11,.15)';
                icon = '⚠️';
            }

            if (item.level === 'danger') {
                bg = 'rgba(239,68,68,.08)';
                border = 'rgba(239,68,68,.25)';
                glow = 'rgba(239,68,68,.15)';
                icon = '🔥';
            }

            const card = document.createElement('div');

            card.style.background = bg;
            card.style.border = `1px solid ${border}`;
            card.style.borderRadius = '18px';
            card.style.padding = '18px';
            card.style.boxShadow = `0 10px 40px ${glow}`;
            card.style.backdropFilter = 'blur(12px)';
            card.style.transition = '.25s ease';

            card.innerHTML = `
                <div style="
                    display:flex;
                    align-items:center;
                    justify-content:space-between;
                    margin-bottom:12px;
                ">
                    <div style="
                        font-size:14px;
                        color:#cbd5e1;
                        font-weight:600;
                    ">
                        ${item.title}
                    </div>

                    <div style="font-size:22px;">
                        ${icon}
                    </div>
                </div>

                <div style="
                    color:white;
                    font-size:15px;
                    line-height:1.6;
                    margin-bottom:12px;
                ">
                    ${item.message}
                </div>

                <div style="
                    color:#94a3b8;
                    font-size:12px;
                    border-top:1px solid rgba(255,255,255,.06);
                    padding-top:10px;
                ">
                    AI-powered optimization insight
                </div>
            `;

            container.appendChild(card);
        });

    } catch (e) {
        console.error(e);
    }
}

loadInsights();
setInterval(loadInsights, 5000);


</script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js">

async function loadInsights() {
    try {
        const res = await fetch(api('/api/analytics/insights'));
        const data = await res.json();

        const container = document.getElementById('smartInsights');

        if (!container) return;

        container.innerHTML = '';

        data.forEach(item => {

            let bg = '#0f172a';
            let border = '#1e293b';
            let glow = 'rgba(59,130,246,.15)';
            let icon = '📊';

            if (item.level === 'success') {
                bg = 'rgba(34,197,94,.08)';
                border = 'rgba(34,197,94,.25)';
                glow = 'rgba(34,197,94,.15)';
                icon = '🚀';
            }

            if (item.level === 'warning') {
                bg = 'rgba(245,158,11,.08)';
                border = 'rgba(245,158,11,.25)';
                glow = 'rgba(245,158,11,.15)';
                icon = '⚠️';
            }

            if (item.level === 'danger') {
                bg = 'rgba(239,68,68,.08)';
                border = 'rgba(239,68,68,.25)';
                glow = 'rgba(239,68,68,.15)';
                icon = '🔥';
            }

            const card = document.createElement('div');

            card.style.background = bg;
            card.style.border = `1px solid ${border}`;
            card.style.borderRadius = '18px';
            card.style.padding = '18px';
            card.style.boxShadow = `0 10px 40px ${glow}`;
            card.style.backdropFilter = 'blur(12px)';
            card.style.transition = '.25s ease';

            card.innerHTML = `
                <div style="
                    display:flex;
                    align-items:center;
                    justify-content:space-between;
                    margin-bottom:12px;
                ">
                    <div style="
                        font-size:14px;
                        color:#cbd5e1;
                        font-weight:600;
                    ">
                        ${item.title}
                    </div>

                    <div style="font-size:22px;">
                        ${icon}
                    </div>
                </div>

                <div style="
                    color:white;
                    font-size:15px;
                    line-height:1.6;
                    margin-bottom:12px;
                ">
                    ${item.message}
                </div>

                <div style="
                    color:#94a3b8;
                    font-size:12px;
                    border-top:1px solid rgba(255,255,255,.06);
                    padding-top:10px;
                ">
                    AI-powered optimization insight
                </div>
            `;

            container.appendChild(card);
        });

    } catch (e) {
        console.error(e);
    }
}

loadInsights();
setInterval(loadInsights, 5000);


</script>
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


async function loadInsights() {
    try {
        const res = await fetch(api('/api/analytics/insights'));
        const data = await res.json();

        const container = document.getElementById('smartInsights');

        if (!container) return;

        container.innerHTML = '';

        data.forEach(item => {

            let bg = '#0f172a';
            let border = '#1e293b';
            let glow = 'rgba(59,130,246,.15)';
            let icon = '📊';

            if (item.level === 'success') {
                bg = 'rgba(34,197,94,.08)';
                border = 'rgba(34,197,94,.25)';
                glow = 'rgba(34,197,94,.15)';
                icon = '🚀';
            }

            if (item.level === 'warning') {
                bg = 'rgba(245,158,11,.08)';
                border = 'rgba(245,158,11,.25)';
                glow = 'rgba(245,158,11,.15)';
                icon = '⚠️';
            }

            if (item.level === 'danger') {
                bg = 'rgba(239,68,68,.08)';
                border = 'rgba(239,68,68,.25)';
                glow = 'rgba(239,68,68,.15)';
                icon = '🔥';
            }

            const card = document.createElement('div');

            card.style.background = bg;
            card.style.border = `1px solid ${border}`;
            card.style.borderRadius = '18px';
            card.style.padding = '18px';
            card.style.boxShadow = `0 10px 40px ${glow}`;
            card.style.backdropFilter = 'blur(12px)';
            card.style.transition = '.25s ease';

            card.innerHTML = `
                <div style="
                    display:flex;
                    align-items:center;
                    justify-content:space-between;
                    margin-bottom:12px;
                ">
                    <div style="
                        font-size:14px;
                        color:#cbd5e1;
                        font-weight:600;
                    ">
                        ${item.title}
                    </div>

                    <div style="font-size:22px;">
                        ${icon}
                    </div>
                </div>

                <div style="
                    color:white;
                    font-size:15px;
                    line-height:1.6;
                    margin-bottom:12px;
                ">
                    ${item.message}
                </div>

                <div style="
                    color:#94a3b8;
                    font-size:12px;
                    border-top:1px solid rgba(255,255,255,.06);
                    padding-top:10px;
                ">
                    AI-powered optimization insight
                </div>
            `;

            container.appendChild(card);
        });

    } catch (e) {
        console.error(e);
    }
}

loadInsights();
setInterval(loadInsights, 5000);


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

        .journey-card {
            background: radial-gradient(circle at top left, rgba(34,197,94,0.16), transparent 35%),
                        linear-gradient(145deg, #020617, #0f172a);
            border: 1px solid rgba(34,197,94,0.22);
            border-radius: 16px;
            padding: 18px;
            margin-bottom: 14px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.28);
        }

        .journey-head {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
            margin-bottom: 14px;
        }

        .journey-title {
            font-size: 14px;
            color: #e2e8f0;
            font-weight: 700;
        }

        .journey-meta {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 4px;
        }

        .journey-badge {
            font-size: 11px;
            padding: 5px 9px;
            border-radius: 999px;
            background: rgba(34,197,94,0.12);
            color: #86efac;
            border: 1px solid rgba(34,197,94,0.25);
            white-space: nowrap;
        }

        .journey-badge.hot {
            background: rgba(239,68,68,0.14);
            color: #fca5a5;
            border-color: rgba(239,68,68,0.3);
        }

        .journey-timeline {
            display: grid;
            gap: 9px;
        }

        .journey-step {
            display: grid;
            grid-template-columns: 18px 1fr;
            gap: 10px;
            align-items: flex-start;
            color: #cbd5e1;
            font-size: 13px;
        }

        .journey-dot {
            width: 9px;
            height: 9px;
            margin-top: 5px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 16px rgba(34,197,94,0.75);
        }

        .journey-step small {
            display: block;
            color: #64748b;
            margin-top: 3px;
            font-size: 11px;
        }

        .journey-empty {
            color: #94a3b8;
            font-size: 13px;
            padding: 12px 0;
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


<div class="box" style="margin-top:20px;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:15px;">
        <div>
            <h3 style="margin:0;">AI Conversion Insights</h3>
            <p style="margin-top:6px;color:#94a3b8;font-size:13px;">
                Real-time business intelligence & conversion optimization
            </p>
        </div>

        <div style="
            background:linear-gradient(135deg,#22c55e,#16a34a);
            color:white;
            padding:8px 14px;
            border-radius:999px;
            font-size:12px;
            font-weight:600;
            box-shadow:0 10px 30px rgba(34,197,94,.25);
        ">
            LIVE AI ANALYSIS
        </div>
    </div>

    <div id="smartInsights" style="
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
        gap:16px;
    "></div>
</div>


<div class="box" style="margin-top:20px;">
    <h3>Visitor Journey Intelligence</h3>
    <p style="margin-top:-5px;color:#94a3b8;font-size:13px;">
        See what visitors did before converting  pages, sections, clicks and lead actions.
    </p>
    <div id="journey-list"></div>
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


async function loadJourneys() {
    const res = await fetch(api('/api/analytics/visitor-journeys'));
    const data = await res.json();

    const wrap = document.getElementById('journey-list');
    if (!wrap) return;

    wrap.innerHTML = '';

    if (!data.length) {
        wrap.innerHTML = '<div class="journey-empty">No visitor journey data yet.</div>';
        return;
    }

    data.slice(0, 8).forEach(session => {
        const card = document.createElement('div');
        card.className = 'journey-card';

        const converted = session.converted ? 'Converted Lead' : 'Browsing';
        const badgeClass = session.converted ? 'journey-badge hot' : 'journey-badge';

        const steps = (session.journey || []).slice(-8).map(step => {
            const label = step.element_text || step.section || step.page_path || step.type;
            const meta = [step.type, step.page_path, step.section ? 'Section: ' + step.section : null]
                .filter(Boolean)
                .join('  ');

            return `
                <div class="journey-step">
                    <span class="journey-dot"></span>
                    <div>
                        ${label || 'Unknown activity'}
                        <small>${meta}</small>
                    </div>
                </div>
            `;
        }).join('');

        card.innerHTML = `
            <div class="journey-head">
                <div>
                    <div class="journey-title">Visitor ${String(session.visitor_uuid || '').slice(0, 8) || session.session_id}</div>
                    <div class="journey-meta">
                        ${session.landing_page_path || 'Unknown landing'}  ${session.event_count} events  ${session.lead_count} leads
                    </div>
                </div>
                <span class="${badgeClass}">${converted}</span>
            </div>
            <div class="journey-timeline">
                ${steps || '<div class="journey-empty">No activity steps found.</div>'}
            </div>
        `;

        wrap.appendChild(card);
    });
}

loadJourneys();
setInterval(loadJourneys, 10000);




async function loadInsights() {
    try {
        const res = await fetch(api('/api/analytics/insights'));
        const data = await res.json();

        const container = document.getElementById('smartInsights');

        if (!container) return;

        container.innerHTML = '';

        data.forEach(item => {

            let bg = '#0f172a';
            let border = '#1e293b';
            let glow = 'rgba(59,130,246,.15)';
            let icon = '📊';

            if (item.level === 'success') {
                bg = 'rgba(34,197,94,.08)';
                border = 'rgba(34,197,94,.25)';
                glow = 'rgba(34,197,94,.15)';
                icon = '🚀';
            }

            if (item.level === 'warning') {
                bg = 'rgba(245,158,11,.08)';
                border = 'rgba(245,158,11,.25)';
                glow = 'rgba(245,158,11,.15)';
                icon = '⚠️';
            }

            if (item.level === 'danger') {
                bg = 'rgba(239,68,68,.08)';
                border = 'rgba(239,68,68,.25)';
                glow = 'rgba(239,68,68,.15)';
                icon = '🔥';
            }

            const card = document.createElement('div');

            card.style.background = bg;
            card.style.border = `1px solid ${border}`;
            card.style.borderRadius = '18px';
            card.style.padding = '18px';
            card.style.boxShadow = `0 10px 40px ${glow}`;
            card.style.backdropFilter = 'blur(12px)';
            card.style.transition = '.25s ease';

            card.innerHTML = `
                <div style="
                    display:flex;
                    align-items:center;
                    justify-content:space-between;
                    margin-bottom:12px;
                ">
                    <div style="
                        font-size:14px;
                        color:#cbd5e1;
                        font-weight:600;
                    ">
                        ${item.title}
                    </div>

                    <div style="font-size:22px;">
                        ${icon}
                    </div>
                </div>

                <div style="
                    color:white;
                    font-size:15px;
                    line-height:1.6;
                    margin-bottom:12px;
                ">
                    ${item.message}
                </div>

                <div style="
                    color:#94a3b8;
                    font-size:12px;
                    border-top:1px solid rgba(255,255,255,.06);
                    padding-top:10px;
                ">
                    AI-powered optimization insight
                </div>
            `;

            container.appendChild(card);
        });

    } catch (e) {
        console.error(e);
    }
}

loadInsights();
setInterval(loadInsights, 5000);


</script>

</body>
</html>
