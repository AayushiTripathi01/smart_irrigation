<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$msg = "";

// ACTION: ADD NEW PLANT
if(isset($_POST['add_plant'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $species = mysqli_real_escape_string($conn, $_POST['species']);
    $min_m = mysqli_real_escape_string($conn, $_POST['min_moisture']);
    
    $conn->query("INSERT INTO plants (name, species, min_moisture) VALUES ('$name', '$species', $min_m)");
    $msg = "New plant added to the garden!";
}

// ACTION: DELETE PLANT
if(isset($_GET['delete'])){
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    $conn->query("DELETE FROM plants WHERE id=$id");
    header("Location: plants.php");
    exit();
}

// ACTION: SYNC THRESHOLD
if(isset($_GET['sync_id'])){
    $id = mysqli_real_escape_string($conn, $_GET['sync_id']);
    $plant_res = $conn->query("SELECT min_moisture FROM plants WHERE id=$id");
    if($plant_res->num_rows > 0){
        $target = $plant_res->fetch_assoc()['min_moisture'];
        $conn->query("UPDATE settings SET threshold=$target WHERE id=1");
        $msg = "System threshold synced to " . $target . "%!";
    }
}

$plants = $conn->query("SELECT * FROM plants ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AquaGlow | Plant Profiles</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --aqua: #00f2fe; --deep-blue: #4facfe; --danger: #ff4b2b;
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
        }

        .sidebar a {
            color: #94a3b8; text-decoration: none; padding: 15px 25px; margin-bottom: 10px; border-radius: 18px;
            display: flex; align-items: center; gap: 15px; transition: 0.3s;
        }
        .sidebar a.active { background: linear-gradient(135deg, var(--deep-blue), var(--aqua)); color: #020617; font-weight: 700; }
        .sidebar a:hover:not(.active) { background: rgba(0, 242, 254, 0.1); color: var(--aqua); }

        /* --- MAIN CONTENT --- */
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 50px; }

        /* --- SEARCH BAR --- */
        .search-container {
            margin-bottom: 40px;
            position: relative;
            max-width: 400px;
        }

        .search-bar {
            width: 100%;
            padding: 15px 20px 15px 50px;
            background: var(--glass);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 50px;
            color: white;
            font-size: 16px;
            outline: none;
            backdrop-filter: blur(10px);
            transition: 0.3s;
        }

        .search-bar:focus {
            border-color: var(--aqua);
            box-shadow: 0 0 20px rgba(0, 242, 254, 0.2);
        }

        .search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }

        /* --- LAYOUT --- */
        .layout-grid { display: grid; grid-template-columns: 1fr 2.5fr; gap: 40px; }

        .glass-panel {
            background: var(--glass); padding: 30px; border-radius: 30px; border: 1px solid rgba(255,255,255,0.05);
            backdrop-filter: blur(15px); height: fit-content;
        }

        input {
            width: 100%; padding: 12px; margin-bottom: 20px; background: rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; color: white; outline: none; box-sizing: border-box;
        }

        .btn-add {
            width: 100%; padding: 15px; border: none; border-radius: 12px;
            background: var(--aqua); color: #020617; font-weight: 700; cursor: pointer; transition: 0.3s;
        }

        /* --- PLANT CARDS --- */
        .plant-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px; align-content: start; }
        
        .plant-card {
            background: var(--glass); padding: 30px; border-radius: 30px; border: 1px solid rgba(255,255,255,0.05);
            text-align: center; transition: 0.3s; position: relative;
        }
        
        .delete-btn { position: absolute; top: 15px; right: 15px; text-decoration: none; color: #475569; font-size: 18px; }
        .delete-btn:hover { color: var(--danger); }

        .plant-icon { font-size: 45px; margin-bottom: 15px; display: block; }
        .plant-card h3 { margin: 0; color: white; font-size: 20px; }
        .plant-card p { font-size: 14px; color: #64748b; margin: 5px 0 20px; }
        
        .sync-link {
            display: inline-block; text-decoration: none; background: rgba(0, 242, 254, 0.1);
            color: var(--aqua); padding: 8px 20px; border-radius: 50px; font-size: 12px;
            font-weight: 700; border: 1px solid rgba(0, 242, 254, 0.3); transition: 0.3s;
        }
        .sync-link:hover { background: var(--aqua); color: #020617; box-shadow: 0 0 15px var(--aqua); }

        .success-msg { background: rgba(0, 255, 135, 0.1); color: #00ff87; padding: 15px; border-radius: 15px; margin-bottom: 25px; text-align: center; border: 1px solid rgba(0, 255, 135, 0.2); }
    </style>
</head>
<body>

    <aside class="sidebar">
        <h2>AquaGlow</h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="analytics.php">📈 Analytics</a>
        <a href="plants.php" class="active">🪴 Plants</a>
        <a href="settings.php">⚙️ Settings</a>
        <a href="logout.php" style="margin-top:auto; color:#fca5a5;">🚪 Logout</a>
    </aside>

    <main class="main-content">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <h1>Plant Profiles</h1>
                <p style="color: #64748b; margin-bottom: 40px;">Manage your digital garden collection.</p>
            </div>
            
            <div class="search-container">
                <span class="search-icon">🔍</span>
                <input type="text" id="plantSearch" class="search-bar" placeholder="Search plants or species..." onkeyup="filterPlants()">
            </div>
        </div>

        <?php if($msg) echo "<div class='success-msg'>$msg</div>"; ?>

        <div class="layout-grid">
            <div class="glass-panel">
                <h3 style="margin-top:0">Register New Plant</h3>
                <form method="POST">
                    <input type="text" name="name" placeholder="Nickname" required>
                    <input type="text" name="species" placeholder="Species" required>
                    <input type="number" name="min_moisture" placeholder="Ideal Moisture %" min="1" max="100" required>
                    <button type="submit" name="add_plant" class="btn-add">ADD TO GARDEN</button>
                </form>
            </div>

            <div class="plant-grid" id="plantGrid">
                <?php while($row = $plants->fetch_assoc()): ?>
                <div class="plant-card" data-name="<?php echo strtolower($row['name']); ?>" data-species="<?php echo strtolower($row['species']); ?>">
                    <a href="?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Remove this plant?')">×</a>
                    <span class="plant-icon">🌿</span>
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p><?php echo htmlspecialchars($row['species']); ?></p>
                    <a href="?sync_id=<?php echo $row['id']; ?>" class="sync-link">
                        SET AS TARGET: <?php echo $row['min_moisture']; ?>%
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </main>

    <script>
        // LIVE SEARCH FUNCTION
        function filterPlants() {
            let input = document.getElementById('plantSearch').value.toLowerCase();
            let cards = document.getElementsByClassName('plant-card');

            for (let i = 0; i < cards.length; i++) {
                let name = cards[i].getAttribute('data-name');
                let species = cards[i].getAttribute('data-species');
                
                if (name.includes(input) || species.includes(input)) {
                    cards[i].style.display = "";
                } else {
                    cards[i].style.display = "none";
                }
            }
        }
    </script>

</body>
</html>