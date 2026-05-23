<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaGlow | Future of Farming</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --aqua: #00f2fe;
            --deep-blue: #4facfe;
            --dark-bg: #020617;
            --glass: rgba(255, 255, 255, 0.05);
            --text-bright: #ffffff;
            --text-dim: #cbd5e1;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: var(--dark-bg);
            color: var(--text-bright);
            overflow-x: hidden;
        }

       
        .ocean-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(180deg, rgba(2, 6, 23, 0.8) 0%, rgba(2, 6, 23, 0.95) 100%),
                        url('images/bg.jpeg'); 
            background-size: cover;
            background-position: center;
            z-index: -1;
        }

        .bubble {
            position: absolute;
            bottom: -50px;
            background: rgba(0, 242, 254, 0.15);
            border-radius: 50%;
            animation: rise 15s infinite ease-in;
            filter: blur(1px);
        }

        /* Glass Navbar */
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            backdrop-filter: blur(20px);
            background: rgba(2, 6, 23, 0.7);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 24px;
            font-weight: 800;
            color: var(--aqua);
            text-decoration: none;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .nav-links a {
            color: var(--text-bright);
            text-decoration: none;
            margin-left: 30px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .nav-links a:hover { color: var(--aqua); text-shadow: 0 0 15px var(--aqua); }

        /* HERO SECTION */
        .hero {
            height: 85vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 0 20px;
        }

        .hero h1 {
            font-size: clamp(45px, 9vw, 85px);
            font-weight: 800;
            margin: 0;
            background: linear-gradient(to bottom, #ffffff 40%, var(--aqua) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.1;
            filter: drop-shadow(0 5px 15px rgba(0,0,0,0.5));
        }

        /* STAT PILLS */
        .stats {
            display: flex;
            gap: 15px;
            margin-top: 40px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .stat-pill {
            padding: 12px 28px;
            background: rgba(15, 23, 42, 0.8); /* Solid dark back for sunlight */
            border: 2px solid var(--aqua); 
            border-radius: 50px;
            font-size: 15px;
            font-weight: 600;
            color: var(--aqua);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        /* FEATURE SECTION */
        .wave-container {
            position: relative;
            background: rgba(2, 6, 23, 0.9); /* Solidified for better contrast */
            padding: 120px 10%;
            border-radius: 100% 100% 0 0 / 40px 40px 0 0;
            border-top: 2px solid var(--aqua);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-top: 60px;
        }

        .card {
            background: rgba(255, 255, 255, 0.03);
            padding: 45px;
            border-radius: 35px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: 0.4s ease;
        }

        .card:hover {
            border-color: var(--aqua);
            background: rgba(255, 255, 255, 0.07);
            transform: translateY(-10px);
        }

        .card h3 { color: var(--aqua); margin-bottom: 15px; }
        .card p { color: var(--text-dim); line-height: 1.6; }

        @keyframes rise {
            0% { transform: translateY(0) scale(1); opacity: 0; }
            20% { opacity: 0.6; }
            100% { transform: translateY(-100vh) scale(1.5); opacity: 0; }
        }
    </style>
</head>
<body>

    <div class="ocean-bg">
        <div class="bubble" style="left: 10%; width: 40px; height: 40px; animation-duration: 12s;"></div>
        <div class="bubble" style="left: 30%; width: 20px; height: 20px; animation-duration: 18s; animation-delay: 2s;"></div>
        <div class="bubble" style="left: 70%; width: 60px; height: 60px; animation-duration: 15s; animation-delay: 5s;"></div>
        <div class="bubble" style="left: 90%; width: 30px; height: 30px; animation-duration: 20s;"></div>
    </div>

    <nav class="nav">
        <a href="#" class="logo">AQUA<span style="color:white">GLOW</span></a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </div>
    </nav>

    <header class="hero">
        <h1>Smarter Farming <br> Starts Here.</h1>
        <div class="stats">
            <span class="stat-pill">📍 500+ Farms</span>
            <span class="stat-pill">💧 30% Water Saved</span>
            <span class="stat-pill">🧠 AI Driven</span>
        </div>
    </header>

    <div class="wave-container">
        <h2 style="text-align:center; font-size: 32px; font-weight: 800;">The Future of Irrigation</h2>
        <div class="grid">
            <div class="card">
                <div style="font-size: 40px; margin-bottom: 15px;">🌊</div>
                <h3>Live Monitoring</h3>
                <p>Track your soil health from the cloud with sub-second latency. No more guesswork.</p>
            </div>
            <div class="card">
                <div style="font-size: 40px; margin-bottom: 15px;">🤖</div>
                <h3>Smart Decisions</h3>
                <p>Our AI predicts weather patterns to ensure your crops get water only when they need it.</p>
            </div>
            <div class="card">
                <div style="font-size: 40px; margin-bottom: 15px;">⚡</div>
                <h3>Full Automation</h3>
                <p>Complete hardware-to-software integration. Plug it in, and let the ocean flow.</p>
            </div>
        </div>
    </div>

</body>
</html>