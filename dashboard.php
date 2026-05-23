<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include("includes/db.php");

// Protect the page
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

// FETCH SYSTEM SETTINGS
$settings_query = $conn->query("SELECT * FROM settings WHERE id=1");
$s = ($settings_query) ? $settings_query->fetch_assoc() : ['mode' => 'MANUAL', 'threshold' => 50];

// ACTION: CLEAR HISTORY
if(isset($_POST['clear'])){
    $conn->query("DELETE FROM sensors");
    header("Location: dashboard.php");
    exit();
}

// ACTION: INSERT SENSOR DATA
if(isset($_POST['submit'])){
    $m = mysqli_real_escape_string($conn, $_POST['moisture']);
    $t = mysqli_real_escape_string($conn, $_POST['temperature']);

    if($s['mode'] == "AUTO"){
        $status = ($m < $s['threshold']) ? "ON" : "OFF";
    } else {
        $status = "OFF";
    }

    $conn->query("INSERT INTO sensors (moisture, temperature, pump_status) VALUES ($m, $t, '$status')");
}

// ACTION: MANUAL CONTROL
if(isset($_POST['manual_on'])){
    $conn->query("INSERT INTO sensors (moisture, temperature, pump_status) VALUES (0,0,'ON')");
}

if(isset($_POST['manual_off'])){
    $conn->query("INSERT INTO sensors (moisture, temperature, pump_status) VALUES (0,0,'OFF')");
}

// FETCH LATEST DATA & HISTORY
$data_res = $conn->query("SELECT * FROM sensors ORDER BY id DESC LIMIT 1");
$data = ($data_res) ? $data_res->fetch_assoc() : null;
$history = $conn->query("SELECT * FROM sensors ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaGlow | Smart Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --aqua: #00f2fe;
            --deep-blue: #4facfe;
            --danger: #ff4b2b;
            --success: #00ff87;
            --sidebar-width: 280px;
            --glass: rgba(255, 255, 255, 0.03);
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
        
            background: linear-gradient(rgba(2, 6, 23, 0.85), rgba(2, 6, 23, 0.95)), 
                        url('images/bg.jpeg') no-repeat center center fixed;
            background-size: cover;
            color: white;
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* --- NEON SIDEBAR --- */
        .sidebar {
            width: var(--sidebar-width);
            background: rgba(2, 8, 20, 0.7);
            backdrop-filter: blur(30px);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            box-sizing: border-box;
            z-index: 100;
        }

        /*  LOGO DESIGN */
        .sidebar h2 {
            font-size: 26px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 50px;
            text-transform: uppercase;
            letter-spacing: 5px;
            background: linear-gradient(135deg, #00f2fe 0%, #4facfe 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 0 12px rgba(0, 242, 254, 0.6));
            position: relative;
        }

        .sidebar h2::after {
            content: '';
            display: block;
            width: 50px;
            height: 3px;
            background: var(--aqua);
            margin: 10px auto 0;
            border-radius: 10px;
            box-shadow: 0 0 15px var(--aqua);
        }

        .sidebar a {
            position: relative;
            color: #94a3b8;
            text-decoration: none;
            padding: 15px 25px;
            margin-bottom: 15px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 500;
            font-size: 15px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .sidebar a:hover {
            color: var(--aqua);
            background: rgba(0, 242, 254, 0.08);
            transform: translateX(10px);
        }

        .sidebar a.active {
            color: #020617;
            background: linear-gradient(135deg, var(--deep-blue), var(--aqua));
            box-shadow: 0 10px 25px rgba(0, 242, 254, 0.4);
            font-weight: 700;
        }

        .sidebar a.logout-link {
            margin-top: auto;
            color: #fca5a5;
            background: rgba(239, 68, 68, 0.05);
            border: 1px solid rgba(239, 68, 68, 0.1);
        }

        .sidebar a.logout-link:hover {
            background: var(--danger);
            color: white;
            transform: scale(1.02);
        }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 50px;
            max-width: calc(100vw - var(--sidebar-width));
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 50px;
        }

        .topbar h1 { margin: 0; font-size: 32px; font-weight: 700; }
        .subtitle { color: #64748b; font-size: 16px; margin-top: 5px; }

        /* --- DATA CARDS --- */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            padding: 35px;
            border-radius: 35px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: 0.4s;
            position: relative;
        }

        .card:hover {
            border-color: var(--aqua);
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .card h4 { margin: 0; color: #64748b; font-size: 13px; text-transform: uppercase; letter-spacing: 2px; }
        .card .value { font-size: 48px; font-weight: 800; margin: 20px 0; display: block; }
        
        .on { color: var(--success); text-shadow: 0 0 20px rgba(0, 255, 135, 0.4); }
        .off { color: var(--danger); text-shadow: 0 0 20px rgba(255, 75, 43, 0.4); }

        .progress-bar {
            height: 8px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            overflow: hidden;
            margin-top: 15px;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--deep-blue), var(--aqua));
            box-shadow: 0 0 15px var(--aqua);
            transition: width 1.5s ease-in-out;
        }

        /* --- ACTIONS SECTION --- */
        .action-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 30px;
            margin-bottom: 50px;
        }

        .glass-panel {
            background: var(--glass);
            padding: 35px;
            border-radius: 35px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .glass-panel h3 { margin-top: 0; font-size: 20px; margin-bottom: 25px; color: var(--aqua); }

        input {
            width: 100%;
            padding: 15px;
            margin-bottom: 20px;
            background: rgba(0,0,0,0.4);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 15px;
            color: white;
            box-sizing: border-box;
            outline: none;
            font-family: inherit;
        }
        input:focus { border-color: var(--aqua); background: rgba(0,0,0,0.2); }

        .btn-update {
            width: 100%;
            padding: 15px;
            background: var(--aqua);
            border: none;
            border-radius: 15px;
            color: #020617;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-update:hover { transform: scale(1.02); box-shadow: 0 0 20px var(--aqua); }

        .btn-pump {
            flex: 1;
            padding: 18px;
            border-radius: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            border: 2px solid transparent;
        }

        .btn-on { background: rgba(0, 255, 135, 0.05); color: var(--success); border-color: var(--success); }
        .btn-off { background: rgba(255, 75, 43, 0.05); color: var(--danger); border-color: var(--danger); }
        
        .btn-on:hover { background: var(--success); color: #020617; }
        .btn-off:hover { background: var(--danger); color: white; }

        /* --- LOGS TABLE --- */
        .history-section {  
            background: var(--glass);
            padding: 35px;
            border-radius: 35px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 20px; color: #64748b; font-size: 13px; text-transform: uppercase; border-bottom: 1px solid rgba(255,255,255,0.1); }
        td { padding: 20px; font-size: 15px; border-bottom: 1px solid rgba(255,255,255,0.03); }
        tr:hover td { background: rgba(255, 255, 255, 0.02); }

        .clear-btn {
            background: transparent;
            border: 1px solid #334155;
            color: #64748b;
            padding: 8px 18px;
            border-radius: 12px;
            font-size: 12px;
            cursor: pointer;
            transition: 0.3s;
        }
        .clear-btn:hover { border-color: var(--danger); color: var(--danger); }

    </style>
</head>
<body>

    <aside class="sidebar">
        <h2>AquaGlow</h2>
        <a href="dashboard.php" class="active">📊 Dashboard</a>
        <a href="analytics.php">📈 Analytics</a>
        <a href="settings.php">⚙️ Settings</a>
        <a href="plants.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'plants.php' ? 'active' : ''; ?>">🪴 Plants</a>
        
        <a href="logout.php" class="logout-link">🚪 Logout</a>
    </aside>

    <main class="main-content">
        
        <header class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p class="subtitle">Welcome back, <b><?php echo htmlspecialchars($_SESSION['user']); ?></b></p>
            </div>
            <div style="background: rgba(0, 242, 254, 0.05); border: 1px solid var(--aqua); padding: 10px 25px; border-radius: 50px;">
                <span style="color:var(--aqua)">●</span> <?php echo $s['mode']; ?> MODE
            </div>
        </header>

        <section class="cards">
            <div class="card">
                <h4>💧 Soil Moisture</h4>
                <span class="value"><?php echo $data['moisture'] ?? '0'; ?>%</span>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo $data['moisture'] ?? 0; ?>%"></div>
                </div>
            </div>

            <div class="card">
                <h4>🌡 Temperature</h4>
                <span class="value"><?php echo $data['temperature'] ?? '0'; ?>°C</span>
                <p style="margin:0; font-size: 12px; color: #475569;">Sensor: Active</p>
            </div>

            <div class="card">
                <h4>🚿 Pump Status</h4>
                <span class="value <?php echo (isset($data['pump_status']) && $data['pump_status']=='ON') ? 'on' : 'off'; ?>">
                    <?php echo $data['pump_status'] ?? 'OFF'; ?>
                </span>
                <p style="margin:0; font-size: 12px; color: #475569;">Threshold: <?php echo $s['threshold']; ?>%</p>
            </div>
        </section>

        <div class="action-grid">
            <div class="glass-panel">
                <h3>Manual Override</h3>
                <form method="POST" style="display:flex; gap:20px;">
                    <button name="manual_on" class="btn-pump btn-on">ACTIVATE PUMP</button>
                    <button name="manual_off" class="btn-pump btn-off">SHUTDOWN PUMP</button>
                </form>
            </div>

            <div class="glass-panel">
                <h3>Sensor Feed</h3>
                <form method="POST">
                    <div style="display:flex; gap:10px;">
                        <input type="number" name="moisture" placeholder="Moisture %" required>
                        <input type="number" name="temperature" placeholder="Temp °C" required>
                    </div>
                    <button name="submit" class="btn-update">UPDATE SYSTEM</button>
                </form>
            </div>
        </div>

        <section class="history-section">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h3 style="margin:0">Activity History</h3>
                <form method="POST">
                    <button type="submit" name="clear" class="clear-btn" onclick="return confirm('Clear all data?')">Wipe History</button>
                </form>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Soil Moisture</th>
                        <th>Temperature</th>
                        <th>Pump</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($history && $history->num_rows > 0): ?>
                        <?php while($row = $history->fetch_assoc()): ?>
                        <tr>
                            <td style="color:var(--aqua); font-weight:700;"><?php echo $row['moisture']; ?>%</td>
                            <td><?php echo $row['temperature']; ?>°C</td>
                            <td style="color: <?php echo ($row['pump_status']=='ON') ? 'var(--success)' : 'var(--danger)'; ?>">
                                <?php echo $row['pump_status']; ?>
                            </td>
                            <td style="color: #475569; font-size: 13px;"><?php echo date('M d, Y | H:i', strtotime($row['created_at'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align:center; padding: 40px; color:#475569;">No data logs available.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

    </main>

</body>
</html>