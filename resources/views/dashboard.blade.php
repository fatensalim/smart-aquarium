<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AquaSmart Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <<link rel="stylesheet" href="{{ asset('dashboard.css') }}">
    <style>
    </style>
</head>
<body>

<div class="page">

    {{-- ── Header ── --}}
    <header>

        <div class="logo">
            <div class="logo-icon">🐠</div>
            <div>
                <h1>AquaSmart</h1>
                <p>Monitoring &amp; Control System</p>
            </div>
        </div>
        <div class="conn-pill connecting" id="connPill">
            <span class="conn-dot"></span>
            <span id="connStatus">Connecting…</span>
        </div>
    </header>

    <div id="alertBox" class="alert-box hidden"></div>

    {{-- ── Sticky nav ── --}}
    <div class="sticky-nav">
        <div class="nav-inner">
            <a class="nav-btn" href="#temperature">🌡️ Temperature</a>
            <a class="nav-btn" href="#ph">🧪 pH Level</a>
            <a class="nav-btn" href="#turbidity">🌊 Turbidity</a>
            <a class="nav-btn" href="#aerator">💨 Aerator</a>
            <a class="nav-btn" href="#feeder">🐟 Feeder</a>
        </div>
    </div>

    {{-- ══════════════════════════════════ AERATOR + FEEDER ══════════════════════════════════ --}}
    <div id="aerator" class="section-anchor">
        <div class="section-header">
            <div class="section-icon aer">💨</div>
            <div>
                <div class="section-title">Aerator &amp; Feeder</div>
                <div class="section-sub">Automated control systems</div>
            </div>
        </div>

        <div class="lower-grid">

            <div class="panel" id="feeder">
                <h3>💨 Aerator System</h3>
                <div class="aerator-wrap">
                    <div class="aerator-ring off" id="aeratorRing">
                        <span id="aeratorEmoji">💤</span>
                    </div>
                    <div style="flex:1">
                        <div class="aerator-status off" id="aeratorStatus">OFF</div>
                        <div class="aerator-meta">Fuzzy Score: <strong id="aeratorScore">--</strong></div>
                        <div class="fuzzy-track">
                            <div class="fuzzy-fill" id="fuzzyFill" style="width:0%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="panel">
                <h3>🐟 Fish Feeder</h3>
                <button class="feed-btn" id="feedBtn" onclick="feedFish(event)">
                    <span>🐠</span> Dispense Feed
                </button>
                <div class="last-fed-box">
                    <strong>Last Fed</strong>
                    <span id="lastFed">{{ $lastFed->created_at ?? 'Never' }}</span>
                </div>
            </div>

        </div>
    </div>

    <hr class="section-divider">

    {{-- ══════════════════════════════════ TEMPERATURE ══════════════════════════════════ --}}
    <div id="temperature" class="section-anchor">
        <div class="section-header">
            <div class="section-icon temp">🌡️</div>
            <div>
                <div class="section-title">Temperature</div>
                <div class="section-sub">Optimal range 22°C – 28°C</div>
            </div>
        </div>

        <div class="stat-row">
            <div class="stat-card">
                <label>Current</label>
                <div class="stat-val c-temp"><span id="liveTemp">--</span><span class="stat-unit">°C</span></div>
                <div id="tempBadge" class="badge badge-ok">⏳ Waiting</div>
            </div>
            <div class="stat-card">
                <label>Session Min</label>
                <div class="stat-val" style="color:#7062dc"><span id="minTemp">--</span><span class="stat-unit">°C</span></div>
                <div class="stat-note">Since page load</div>
            </div>
            <div class="stat-card">
                <label>Session Max</label>
                <div class="stat-val" style="color:#7062dc"><span id="maxTemp">--</span><span class="stat-unit">°C</span></div>
                <div class="stat-note">Since page load</div>
            </div>
            <div class="stat-card">
                <label>Session Avg</label>
                <div class="stat-val" style="color:#7062dc"><span id="avgTemp">--</span><span class="stat-unit">°C</span></div>
                <div class="stat-note">Average</div>
            </div>
        </div>

        <div class="charts-grid">
            <div class="chart-card">
                <h3>📈 Live Trend</h3>
                <p>Last 20 readings</p>
                <div class="chart-wrap"><canvas id="tempLine"></canvas></div>
            </div>
            <div class="chart-card">
                <h3>📊 Sample History</h3>
                <div class="chart-wrap"><canvas id="tempBar"></canvas></div>
            </div>
            <div class="chart-card">
                <h3>🌡️ Safety Gauge</h3>
                <p>Range 15°C – 35°C · safe zone 22–28°C</p>
                <div style="text-align:center;font-size:26px;font-weight:600;color:#7062dc;margin:4px 0 10px">
                    <span id="tempGaugeVal">--</span>°C
                </div>
                <div class="temp-gauge-bar">
                    <div class="temp-gauge-fill"></div>
                    <div class="temp-gauge-ptr" id="tempGaugePtr" style="left:50%"></div>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:11px;color:#64748b">
                    <span>15°C</span><span style="color:#10b981">22–28 ✓</span><span>35°C</span>
                </div>
                <div style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#475569;margin:14px 0 6px">Recent readings</div>
                <div class="history-list" id="tempHistory">
                    <div class="history-item" style="color:#1c4886;justify-content:center">Waiting…</div>
                </div>
            </div>
        </div>
    </div>

    <hr class="section-divider">

    {{-- ══════════════════════════════════ pH ══════════════════════════════════ --}}
    <div id="ph" class="section-anchor">
        <div class="section-header">
            <div class="section-icon ph">🧪</div>
            <div>
                <div class="section-title">pH Level</div>
                <div class="section-sub">Acidity &amp; alkalinity · safe range 6.5 – 8.0</div>
            </div>
        </div>

        <div class="stat-row">
            <div class="stat-card">
                <label>Current pH</label>
                <div class="stat-val c-ph"><span id="livePH">--</span></div>
                <div id="phBadge" class="badge badge-ok">⏳ Waiting</div>
            </div>
            <div class="stat-card">
                <label>Session Min</label>
                <div class="stat-val" style="color:#16a34a"><span id="minPH">--</span></div>
                <div class="stat-note">Most acidic</div>
            </div>
            <div class="stat-card">
                <label>Session Max</label>
                <div class="stat-val" style="color:#16a34a"><span id="maxPH">--</span></div>
                <div class="stat-note">Most alkaline</div>
            </div>
            <div class="stat-card">
                <label>Session Avg</label>
                <div class="stat-val" style="color:#16a34a"><span id="avgPH">--</span></div>
                <div class="stat-note">Average</div>
            </div>
        </div>

        <div class="charts-grid">
            <div class="chart-card">
                <h3>📈 Live Trend</h3>
                <p>Last 20 readings</p>
                <div class="chart-wrap"><canvas id="phLine"></canvas></div>
            </div>
            <div class="chart-card">
                <h3>📊 Sample History</h3>
                <div class="chart-wrap"><canvas id="phBar"></canvas></div>
            </div>
            <div class="chart-card">
                <h3>🌈 pH Spectrum</h3>
                <p>Where your reading sits on the pH scale</p>
                <div style="text-align:center;font-size:26px;font-weight:600;color:#16a34a;margin:4px 0 8px">
                    <span id="phSpectrumVal">--</span>
                </div>
                <div class="spectrum-bar">
                    <div class="spectrum-ptr" id="phSpectrumPtr" style="left:50%"></div>
                </div>
                <div class="spectrum-labels">
                    <span>0</span><span>3.5</span><span>7</span><span>10.5</span><span>14</span>
                </div>
                <div class="ph-classes">
                    <div class="ph-box ph-box-acid">🔴 &lt;6.5<div class="ph-box-lbl">Too acidic</div></div>
                    <div class="ph-box ph-box-safe">🟢 6.5–8.0<div class="ph-box-lbl">Safe ✓</div></div>
                    <div class="ph-box ph-box-alk">🔵 &gt;8.0<div class="ph-box-lbl">Too alkaline</div></div>
                </div>
                <div style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#475569;margin:14px 0 6px">Recent readings</div>
                <div class="history-list" id="phHistory">
                    <div class="history-item" style="color:#475569;justify-content:center">Waiting…</div>
                </div>
            </div>
        </div>
    </div>

    <hr class="section-divider">

    {{-- ══════════════════════════════════ TURBIDITY ══════════════════════════════════ --}}
    <div id="turbidity" class="section-anchor">
        <div class="section-header">
            <div class="section-icon tur">🌊</div>
            <div>
                <div class="section-title">Turbidity</div>
                <div class="section-sub">Water clarity · clear &lt;40 NTU · cloudy 40–60 · dirty &gt;60</div>
            </div>
        </div>

        <div class="stat-row">
            <div class="stat-card">
                <label>Current</label>
                <div class="stat-val c-tur"><span id="liveTur">--</span><span class="stat-unit"> NTU</span></div>
                <div id="turBadge" class="badge badge-ok">⏳ Waiting</div>
            </div>
            <div class="stat-card">
                <label>Session Min</label>
                <div class="stat-val" style="color:#2563eb"><span id="minTur">--</span></div>
                <div class="stat-note">Clearest reading</div>
            </div>
            <div class="stat-card">
                <label>Session Max</label>
                <div class="stat-val" style="color:#2563eb"><span id="maxTur">--</span></div>
                <div class="stat-note">Dirtiest reading</div>
            </div>
            <div class="stat-card">
                <label>Session Avg</label>
                <div class="stat-val c-tur"><span id="avgTur">--</span></div>
                <div class="stat-note">Average</div>
            </div>
        </div>

        <div class="charts-grid">
            <div class="chart-card">
                <h3>📈 Live Trend</h3>
                <p>Last 20 readings</p>
                <div class="chart-wrap"><canvas id="turLine"></canvas></div>
            </div>
            <div class="chart-card">
                <h3>📊 Sample History</h3>
                <div class="chart-wrap"><canvas id="turBar"></canvas></div>
            </div>
            <div class="chart-card">
                <h3>🌊 Clarity Gauge</h3>
                <p>Range 0–50 NTU</p>
                <div style="text-align:center;font-size:26px;font-weight:600;color:#2563eb;margin:4px 0 10px">
                    <span id="turGaugeVal">--</span> <span style="font-size:14px;font-weight:400">NTU</span>
                </div>
                <div class="tur-gauge-bar">
                    <div class="tur-gauge-fill" id="turGaugeFill" style="width:0%"></div>
                    <div class="tur-gauge-ptr" id="turGaugePtr" style="left:0%"></div>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:11px;color:#64748b">
                    <span style="color:#4ade80">0 Clear</span><span style="color:#f59e0b">40 Cloudy</span><span style="color:#ef4444">60+ Dirty</span>
                </div>
                <div style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#475569;margin:14px 0 6px">Recent readings</div>
                <div class="history-list" id="turHistory">
                    <div class="history-item" style="color:#475569;justify-content:center">Waiting…</div>
                </div>
            </div>
        </div>
    </div>


</div>{{-- end .page --}}

<script>
/* ────────────────────────────────────────────────
   Shared helpers
──────────────────────────────────────────────── */
const $ = id => document.getElementById(id);

function setBadge(id, state, text) {
    const el = $(id);
    el.className = 'badge badge-' + state;
    el.textContent = text;
}

function nowMY() {
    return new Date().toLocaleTimeString('en-MY', { timeZone: 'Asia/Kuala_Lumpur' });
}

function addHistory(listId, label, colorClass, valText) {
    const list = $(listId);
    const waiting = list.querySelector('[style*="center"]');
    if (waiting) waiting.remove();
    const d = document.createElement('div');
    d.className = 'history-item';
    d.innerHTML = `<span>${label} ${nowMY()}</span><span class="history-val ${colorClass}">${valText}</span>`;
    list.prepend(d);
    if (list.children.length > 8) list.lastChild.remove();
}

/* ────────────────────────────────────────────────
   Chart defaults
──────────────────────────────────────────────── */
Chart.defaults.color = '#64748b';
Chart.defaults.borderColor = 'rgba(255,255,255,0.06)';

function makeLineChart(canvasId, color) {
    const labels = [], values = [];
    const chart = new Chart($(canvasId), {
        type: 'line',
        data: {
            labels,
            datasets: [{
                data: values,
                borderColor: color,
                backgroundColor: color + '15',
                borderWidth: 2, pointRadius: 3, pointBackgroundColor: color,
                fill: true, tension: 0.4
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { color: 'rgba(255,255,255,0.05)' } },
                y: { grid: { color: 'rgba(255,255,255,0.05)' } }
            }
        }
    });
    return { chart, labels, values };
}

function makeBarChart(canvasId, defColor, colorFn) {
    const labels = [], values = [];
    const chart = new Chart($(canvasId), {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                data: values,
                backgroundColor: [],
                borderColor: defColor,
                borderWidth: 1, borderRadius: 4
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { color: 'rgba(255,255,255,0.05)' } },
                y: { grid: { color: 'rgba(255,255,255,0.05)' } }
            }
        }
    });
    return { chart, labels, values, colorFn };
}

function pushData({ chart, labels, values, colorFn }, time, val) {
    labels.push(time); values.push(val);
    if (labels.length > 20) { labels.shift(); values.shift(); }
    if (colorFn) chart.data.datasets[0].backgroundColor = values.map(colorFn);
    chart.update();
}

/* ────────────────────────────────────────────────
   Temperature
──────────────────────────────────────────────── */
let tempMin = Infinity, tempMax = -Infinity, tempSum = 0, tempCount = 0;
const tempLine = makeLineChart('tempLine', '#7062dc');
const tempBar  = makeBarChart('tempBar', '#31277d', v =>
    v < 20 || v > 30 ? '#31277d' : v < 22 || v > 28 ? '#31277d' : '#31277d'
);

function onTemp(v) {
    if (v > 32) {
        showAlert("Temperature too high: " + v.toFixed(2) + "°C");
    }

    $('liveTemp').textContent = v.toFixed(2);
    if      (v < 20 || v > 30) setBadge('tempBadge','bad','⚠ Danger zone');
    else if (v < 22 || v > 28) setBadge('tempBadge','warn','⚡ Slightly off');
    else                        setBadge('tempBadge','ok','✓ Optimal');

    // gauge
    $('tempGaugeVal').textContent = v.toFixed(2);
    const pct = Math.max(0, Math.min(100, ((v - 15) / 20) * 100));
    $('tempGaugePtr').style.left = pct + '%';

    // stats
    tempMin = Math.min(tempMin, v); tempMax = Math.max(tempMax, v);
    tempSum += v; tempCount++;
    $('minTemp').textContent = tempMin.toFixed(2);
    $('maxTemp').textContent = tempMax.toFixed(2);
    $('avgTemp').textContent = (tempSum / tempCount).toFixed(2);

    const icon = v < 20||v>30 ? '🔴' : v<22||v>28 ? '🟡' : '🟢';
    addHistory('tempHistory', icon, 'c-temp', v.toFixed(2)+'°C');
    const t = nowMY();
    pushData(tempLine, t, v);
    pushData(tempBar, t, v);
}

window.showAlert = function(msg) {
    const box = document.getElementById('alertBox');

    const item = document.createElement('div');
    item.className = 'alert-item';
    item.textContent = "⚠️ " + msg;

    box.appendChild(item);
    box.classList.remove('hidden');

    setTimeout(() => {
        item.remove();

        // hide container if empty
        if (box.children.length === 0) {
            box.classList.add('hidden');
        }
    }, 4000);
};

/* ────────────────────────────────────────────────
   pH
──────────────────────────────────────────────── */
let phMin = Infinity, phMax = -Infinity, phSum = 0, phCount = 0;
const phLine = makeLineChart('phLine', '#16a34a');
const phBar  = makeBarChart('phBar', '#16a34a', v =>
    v < 6 || v > 8.5 ? '#16a34a' : v < 6.5 || v > 8 ? '#16a34a' : '#16a34a'
);

function onPH(v) {
    if (v < 6.5 || v > 8.5) {
        showAlert("pH unsafe: " + v.toFixed(2));
    }

    $('livePH').textContent = v.toFixed(2);
    if      (v < 6 || v > 8.5) setBadge('phBadge','bad','⚠ Unsafe pH');
    else if (v < 6.5 || v > 8) setBadge('phBadge','warn','⚡ Borderline');
    else                        setBadge('phBadge','ok','✓ Normal');

    // spectrum
    $('phSpectrumVal').textContent = v.toFixed(2);
    $('phSpectrumPtr').style.left = Math.max(0, Math.min(100, (v / 14) * 100)) + '%';

    phMin = Math.min(phMin, v); phMax = Math.max(phMax, v);
    phSum += v; phCount++;
    $('minPH').textContent = phMin.toFixed(2);
    $('maxPH').textContent = phMax.toFixed(2);
    $('avgPH').textContent = (phSum / phCount).toFixed(2);

    const icon = v<6.5 ? '🔴' : v>8 ? '🔵' : '🟢';
    addHistory('phHistory', icon, 'c-ph', 'pH '+v.toFixed(2));
    const t = nowMY();
    pushData(phLine, t, v);
    pushData(phBar, t, v);
}

/* ────────────────────────────────────────────────
   Turbidity
──────────────────────────────────────────────── */
let turMin = Infinity, turMax = -Infinity, turSum = 0, turCount = 0;
const turLine = makeLineChart('turLine', '#2563eb');
const turBar  = makeBarChart('turBar', '#20428c', v =>
    v > 25 ? '#20428c' : v > 10 ? '#20428c' : '#20428c'
);

function onTur(v) {
    if (v > 80) {
        showAlert("Turbidity too high: " + v.toFixed(2) + " NTU");
    }

    $('liveTur').textContent = v.toFixed(2);
    if      (v > 60) setBadge('turBadge','bad','⚠ Very dirty');
    else if (v > 40) setBadge('turBadge','warn','⚡ Slightly cloudy');
    else             setBadge('turBadge','ok','✓ Clear');

    // gauge (0–50 NTU scale)
    $('turGaugeVal').textContent = v.toFixed(2);
    const pct = Math.max(0, Math.min(100, (v / 100) * 100));
    $('turGaugeFill').style.width = pct + '%';
    $('turGaugePtr').style.left   = pct + '%';

    turMin = Math.min(turMin, v); turMax = Math.max(turMax, v);
    turSum += v; turCount++;
    $('minTur').textContent = turMin.toFixed(2);
    $('maxTur').textContent = turMax.toFixed(2);
    $('avgTur').textContent = (turSum / turCount).toFixed(2);

    const icon = v>60 ? '🔴' : v>40 ? '🟡' : '🟢';
    addHistory('turHistory', icon, 'c-tur', v.toFixed(2)+' NTU');
    const t = nowMY();
    pushData(turLine, t, v);
    pushData(turBar, t, v);
}

/* ────────────────────────────────────────────────
   Aerator
──────────────────────────────────────────────── */
function onAerator(data) {
    const status = data.status ?? '--';
    const score  = parseFloat(data.score ?? 0);
    const isOn   = status === 'ON';

    $('aeratorStatus').textContent  = status;
    $('aeratorStatus').className    = 'aerator-status ' + (isOn ? 'on' : 'off');
    $('aeratorScore').textContent   = score;
    $('aeratorEmoji').textContent   = isOn ? '🌊' : '💤';
    $('aeratorRing').className      = 'aerator-ring ' + (isOn ? 'on' : 'off');
    $('fuzzyFill').style.width      = Math.min(100, Math.round(score * 100)) + '%';
}

/* ────────────────────────────────────────────────
   Feeder
──────────────────────────────────────────────── */
function feedFish(e) {
    if (e) e.preventDefault();
    const btn = $('feedBtn');
    btn.classList.add('feeding');
    btn.innerHTML = '<span>✅</span> Feeding…';
    btn.disabled = true;

    fetch('/feed')
        .then(r => r.json())
        .then(() => {
            $('lastFed').textContent = new Date().toLocaleString('en-MY', { timeZone: 'Asia/Kuala_Lumpur' });
        })
        .catch(err => console.log(err))
        .finally(() => {
            setTimeout(() => {
                btn.classList.remove('feeding');
                btn.innerHTML = '<span>🐠</span> Dispense Feed';
                btn.disabled = false;
            }, 2000);
        });
}

function onFeeder(data) {
    if (data.time) {
        $('lastFed').textContent = data.time;
    }

     const btn = $('feedBtn');
    btn.classList.add('feeding');
    btn.innerHTML = '<span>✅</span> Feeding…';
    btn.disabled = true;

    // show alert on screen
    showAlert("🐟 Fish is being fed!");

    // reset button after 2 seconds
    setTimeout(() => {
        btn.classList.remove('feeding');
        btn.innerHTML = '<span>🐠</span> Dispense Feed';
        btn.disabled = false;
    }, 2000);
}

/* ────────────────────────────────────────────────
   MQTT
──────────────────────────────────────────────── */
const pill   = $('connPill');
const status = $('connStatus');

const client = mqtt.connect('wss://thinxiot3.ump.edu.my:443/mqtt', {
    username: 'umpfk',
    password: 'ump%fkiot4335'
});

client.on('connect', () => {
    pill.className   = 'conn-pill';
    status.textContent = 'Connected';

    client.subscribe('faten/aquarium/temperature');
    client.subscribe('faten/aquarium/ph');
    client.subscribe('faten/aquarium/turbidity');
    client.subscribe('faten/aquarium/aerator');
    client.subscribe('faten/aquarium/feeder');
});

client.on('error', () => {
    pill.className    = 'conn-pill error';
    status.textContent = 'Connection error';
});

client.on('offline', () => {
    pill.className    = 'conn-pill connecting';
    status.textContent = 'Reconnecting…';
});

client.on('message', (topic, message) => {
    try {
        const data = JSON.parse(message.toString());
        if      (topic.includes('temperature')) onTemp(parseFloat(data.value));
        else if (topic.includes('ph'))          onPH(parseFloat(data.value));
        else if (topic.includes('turbidity'))   onTur(parseFloat(data.value));
        else if (topic.includes('aerator'))     onAerator(data);
        else if (topic.includes('feeder'))      onFeeder(data);
    } catch(e) {}
});
</script>

</body>
</html>
