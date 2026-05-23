<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include("includes/db.php");

// Protect page
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

// Handle Settings Update
$message = "";
if(isset($_POST['update_settings'])){
    $mode = mysqli_real_escape_string($conn, $_POST['mode']);
    $threshold = mysqli_real_escape_string($conn, $_POST['threshold']);
    
    // Check if settings exist, otherwise insert
    $check = $conn->query("SELECT * FROM settings WHERE id=1");
    if($check->num_rows > 0){
        $conn->query("UPDATE settings SET mode='$mode', threshold=$threshold WHERE id=1");
    } else {
        $conn->query("INSERT INTO settings (id, mode, threshold) VALUES (1, '$mode', $threshold)");
    }
    $message = "Settings updated successfully!";
}

// Fetch current settings
$res = $conn->query("SELECT * FROM settings WHERE id=1");
$s = ($res->num_rows > 0) ? $res->fetch_assoc() : ['mode' => 'MANUAL', 'threshold' => 50];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AquaGlow | Settings</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --aqua: #00f2fe; --deep-blue: #4facfe; --success: #00ff87;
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
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 50px; }

        .settings-card {
            max-width: 600px; background: var(--glass); padding: 40px; border-radius: 35px;
            border: 1px solid rgba(255, 255, 255, 0.05); backdrop-filter: blur(20px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }

        h1 { font-size: 32px; font-weight: 700; margin-bottom: 10px; }
        .subtitle { color: #64748b; margin-bottom: 40px; display: block; }

        .form-group { margin-bottom: 30px; }
        label { display: block; color: #94a3b8; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }

        select, input {
            width: 100%; padding: 15px; background: rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.1);
            border-radius: 15px; color: white; font-size: 16px; outline: none; transition: 0.3s;
        }
        select:focus, input:focus { border-color: var(--aqua); box-shadow: 0 0 15px rgba(0, 242, 254, 0.2); }

        .btn-save {
            width: 100%; padding: 18px; border: none; border-radius: 18px;
            background: linear-gradient(135deg, var(--deep-blue), var(--aqua));
            color: #020617; font-size: 16px; font-weight: 700; cursor: pointer; transition: 0.3s;
        }
        .btn-save:hover { transform: scale(1.02); box-shadow: 0 10px 30px rgba(0, 242, 254, 0.4); }

        .success-msg {
            background: rgba(0, 255, 135, 0.1); color: var(--success); padding: 15px;
            border-radius: 12px; margin-bottom: 25px; border: 1px solid rgba(0, 255, 135, 0.2);
            font-size: 14px; text-align: center;
        }

        .info-box {
            margin-top: 30px; padding: 20px; background: rgba(255,255,255,0.02); border-radius: 15px;
            font-size: 13px; color: #64748b; line-height: 1.6;
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <h2>AquaGlow</h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="analytics.php">📈 Analytics</a>
        <a href="settings.php" class="active">⚙️ Settings</a>
        <a href="plants.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'plants.php' ? 'active' : ''; ?>">🪴 Plants</a>
        <a href="logout.php" style="margin-top:auto; color:#fca5a5;">🚪 Logout</a>
    </aside>

    <main class="main-content">
        <h1>System Configuration</h1>
        <span class="subtitle">Tune your irrigation logic and automation rules.</span>

        <div class="settings-card">
            <?php if($message != ""): ?>
                <div class="success-msg">✓ <?php echo $message; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Operation Mode</label>
                    <select name="mode">
                        <option value="AUTO" <?php if($s['mode'] == 'AUTO') echo 'selected'; ?>>Automatic (Sensor Driven)</option>
                        <option value="MANUAL" <?php if($s['mode'] == 'MANUAL') echo 'selected'; ?>>Manual (User Controlled)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Moisture Threshold (%)</label>
                    <input type="number" name="threshold" value="<?php echo $s['threshold']; ?>" min="0" max="100">
                    <p style="font-size:11px; color:#475569; margin-top:8px;">
                        The pump will activate automatically when moisture falls below this value.
                    </p>
                </div>

                <button type="submit" name="update_settings" class="btn-save">SAVE CONFIGURATION</button>
            </form>

            <div class="info-box">
                <b>💡 Pro Tip:</b> For most tropical plants, a threshold of <b>40-50%</b> is ideal. 
                In <b>Auto Mode</b>, the system checks the soil every time new sensor data is received.
            </div>
        </div>
    </main>

</body>
</html>