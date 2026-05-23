<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include("includes/db.php");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

// Fetch 20 entries for charts
$result = $conn->query("SELECT * FROM (SELECT * FROM sensors ORDER BY id DESC LIMIT 20) AS sub ORDER BY id ASC");
$moisture = []; $temperature = []; $labels = [];
while($row = $result->fetch_assoc()){
    $moisture[] = $row['moisture'];
    $temperature[] = $row['temperature'];
    $labels[] = date('H:i', strtotime($row['created_at']));
}

// SUMMARY DATA
$avgMoisture = $conn->query("SELECT AVG(moisture) as avg FROM sensors")->fetch_assoc()['avg'];
$avgTemp = $conn->query("SELECT AVG(temperature) as avg FROM sensors")->fetch_assoc()['avg'];
$total = $conn->query("SELECT COUNT(*) as total FROM sensors")->fetch_assoc()['total'];
$pumpOn = $conn->query("SELECT COUNT(*) as total FROM sensors WHERE pump_status='ON'")->fetch_assoc()['total'];
$last = $conn->query("SELECT * FROM sensors ORDER BY id DESC LIMIT 1")->fetch_assoc();

// INSIGHT LOGIC
$insight = ($avgMoisture < 50) ? "Soil mostly dry. Irrigation frequently needed." : "Soil moisture is stable and healthy.";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AquaGlow | Deep Analytics</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --aqua: #00f2fe; --deep-blue: #4facfe; --danger: #ff4b2b; --success: #00ff87;
            --sidebar-width: 280px; --glass: rgba(255, 255, 255, 0.03);
        }

        body {
            margin: 0; font-family: 'Poppins', sans-serif;
            background: linear-gradient(rgba(2, 6, 23, 0.85), rgba(2, 6, 23, 0.95)), url('images/bg.jpeg') no-repeat center center fixed;
            background-size: cover; color: white; display: flex; min-height: 100vh;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: var(--sidebar-width); background: rgba(2, 8, 20, 0.7); backdrop-filter: blur(30px);
            border-right: 1px solid rgba(255, 255, 255, 0.05); padding: 40px 20px;
            display: flex; flex-direction: column; position: fixed; height: 100vh; box-sizing: border-box;
        }

        .sidebar h2 {
            font-size: 26px; font-weight: 800; text-align: center; margin-bottom: 50px; text-transform: uppercase; letter-spacing: 5px;
            background: linear-gradient(135deg, #00f2fe, #4facfe); -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 0 10px rgba(0, 242, 254, 0.5));
        }

        .sidebar a {
            color: #94a3b8; text-decoration: none; padding: 15px 25px; margin-bottom: 10px; border-radius: 18px;
            display: flex; align-items: center; gap: 15px; transition: 0.3s;
        }
        .sidebar a.active { background: linear-gradient(135deg, var(--deep-blue), var(--aqua)); color: #020617; font-weight: 700; }
        .sidebar a:hover:not(.active) { background: rgba(0, 242, 254, 0.1); color: var(--aqua); transform: translateX(5px); }

        /* --- MAIN CONTENT --- */
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 40px; box-sizing: border-box; }

        .section-title { font-size: 28px; font-weight: 700; margin-bottom: 5px; }
        .subtitle { color: #64748b; margin-bottom: 30px; display: block; }

        /* --- STAT CARDS GRID --- */
        .grid-stats {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;
        }

        .card {
            background: var(--glass); padding: 25px; border-radius: 25px; border: 1px solid rgba(255,255,255,0.05);
            backdrop-filter: blur(10px); transition: 0.3s;
        }
        .card:hover { transform: translateY(-5px); border-color: var(--aqua); }
        .card h4 { margin: 0; font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 1px; }
        .card p { font-size: 24px; font-weight: 700; margin: 10px 0 0; color: white; }

        /* --- INSIGHTS & LAST ACTIVITY --- */
        .grid-info {
            display: grid; grid-template-columns: 1.5fr 1fr; gap: 20px; margin-bottom: 30px;
        }

        .insight-card { border-left: 4px solid var(--aqua); }
        .activity-card span { display: block; font-size: 13px; color: #94a3b8; margin-top: 5px; }

        /* --- GRAPHS --- */
        .grid-graphs { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .graph-card { background: var(--glass); padding: 25px; border-radius: 30px; border: 1px solid rgba(255,255,255,0.05); }
        .graph-card h3 { margin-top: 0; font-size: 16px; color: var(--aqua); margin-bottom: 20px; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <h2>AquaGlow</h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="analytics.php" class="active">📈 Analytics</a>
        <a href="settings.php">⚙️ Settings</a>
        <a href="plants.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'plants.php' ? 'active' : ''; ?>">🪴 Plants</a>
        <a href="logout.php" style="margin-top:auto; color:#fca5a5;">🚪 Logout</a>
    </aside>

    <main class="main-content">
        <h1 class="section-title">System Analytics</h1>
        <span class="subtitle">Real-time performance metrics and historical data.</span>

        <div class="grid-stats">
            <div class="card">
                <h4>Avg Moisture</h4>
                <p><?php echo round($avgMoisture, 1); ?>%</p>
            </div>
            <div class="card">
                <h4>Avg Temp</h4>
                <p><?php echo round($avgTemp, 1); ?>°C</p>
            </div>
            <div class="card">
                <h4>Readings</h4>
                <p><?php echo $total; ?></p>
            </div>
            <div class="card">
                <h4>Pump Active</h4>
                <p><?php echo $pumpOn; ?> <small style="font-size:12px; font-weight:400;">times</small></p>
            </div>
        </div>

        <div class="grid-info">
            <div class="card insight-card">
                <h4>System Insights</h4>
                <p style="font-size: 18px; color: var(--aqua);"><?php echo $insight; ?></p>
            </div>
            <div class="card activity-card">
                <h4>Last Activity</h4>
                <p style="font-size: 16px;">
                    M: <?php echo $last['moisture'] ?? '--'; ?>% | T: <?php echo $last['temperature'] ?? '--'; ?>°C
                </p>
                <span>Logged at: <?php echo $last['created_at'] ?? 'No data'; ?></span>
            </div>
        </div>

        <div class="grid-graphs">
            <div class="graph-card">
                <h3>💧 Moisture Trend</h3>
                <canvas id="moistureChart"></canvas>
            </div>
            <div class="graph-card">
                <h3>🌡 Temperature Trend</h3>
                <canvas id="tempChart"></canvas>
            </div>
        </div>
    </main>

    <script>
        const labels = <?php echo json_encode($labels); ?>;
        const config = (color) => ({
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#64748b' } },
                x: { grid: { display: false }, ticks: { color: '#64748b' } }
            }
        });

        new Chart(document.getElementById('moistureChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    data: <?php echo json_encode($moisture); ?>,
                    borderColor: '#00f2fe',
                    backgroundColor: 'rgba(0, 242, 254, 0.1)',
                    fill: true, tension: 0.4, borderWidth: 3
                }]
            },
            options: config('#00f2fe')
        });

        new Chart(document.getElementById('tempChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    data: <?php echo json_encode($temperature); ?>,
                    borderColor: '#ff4b2b',
                    backgroundColor: 'rgba(255, 75, 43, 0.1)',
                    fill: true, tension: 0.4, borderWidth: 3
                }]
            },
            options: config('#ff4b2b')
        });
    </script>
</body>
</html>