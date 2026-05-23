<?php
session_start();
include("includes/db.php");

$error = "";

// 1. Handle Login Logic
if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    $res = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$pass'");
    
    if($res->num_rows > 0){
        $row = $res->fetch_assoc();
        $_SESSION['user'] = $row['name'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaGlow | Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --aqua: #00f2fe;
            --deep-blue: #4facfe;
            --glass: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #020617;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            color: white;
        }

        
        .ocean-bg {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.9) 0%, rgba(2, 6, 23, 1) 100%),
                        url('images/bg.jpeg') no-repeat center center;
            background-size: cover;
            z-index: 1; 
            pointer-events: none; 
        }

        .bubble {
            position: absolute;
            bottom: -50px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: rise 15s infinite ease-in;
        }

        @keyframes rise {
            0% { transform: translateY(0) scale(1); opacity: 0; }
            20% { opacity: 0.5; }
            100% { transform: translateY(-110vh) scale(1.5); opacity: 0; }
        }

    
        .auth-container {
            width: 100%;
            max-width: 400px;
            padding: 20px;
            position: relative;
            z-index: 999; /* HIGHEST Z-INDEX */
            animation: fadeIn 0.8s ease-out;
        }

        .auth-card {
            background: var(--glass);
            backdrop-filter: blur(25px);
            padding: 50px 40px;
            border-radius: 30px;
            border: 1px solid var(--glass-border);
            text-align: center;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }

        h2 {
            margin-bottom: 30px;
            font-weight: 600;
            color: var(--aqua);
        }

        /* Error Styling */
        .error-msg {
            background: rgba(239, 68, 68, 0.15);
            color: #fca5a5;
            padding: 10px;
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 20px;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        /* Success Message from Registration */
        .success-msg {
            background: rgba(16, 185, 129, 0.15);
            color: #6ee7b7;
            padding: 10px;
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 20px;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        input {
            width: 100%;
            padding: 14px;
            margin-bottom: 20px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid var(--glass-border);
            border-radius: 15px;
            color: white;
            outline: none;
            box-sizing: border-box;
            font-size: 16px;
            transition: 0.3s;
        }

        input:focus {
            border-color: var(--aqua);
            background: rgba(255, 255, 255, 0.05);
            box-shadow: 0 0 15px rgba(0, 242, 254, 0.2);
        }

        button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 15px;
            background: linear-gradient(135deg, var(--deep-blue), var(--aqua));
            color: #020617;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 242, 254, 0.4);
        }

        p { font-size: 14px; color: #94a3b8; margin-top: 25px; }
        a { color: var(--aqua); text-decoration: none; font-weight: 600; }
        a:hover { text-decoration: underline; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <div class="ocean-bg">
        <div class="bubble" style="left: 10%; width: 40px; height: 40px; animation-duration: 12s;"></div>
        <div class="bubble" style="left: 70%; width: 60px; height: 60px; animation-duration: 15s;"></div>
        <div class="bubble" style="left: 90%; width: 30px; height: 30px; animation-duration: 20s;"></div>
    </div>

    <div class="auth-container">
        <div class="auth-card">
            <h2>Welcome Back</h2>

            <?php if($error != ""): ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'registered'): ?>
                <div class="success-msg">Account created! Please sign in.</div>
            <?php endif; ?>

            <form method="POST">
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Sign In</button>
            </form>

            <p>Don't have an account? <a href="register.php">Register</a></p>
            <p style="margin-top: 15px;"><a href="index.php" style="color: #64748b; font-weight: 400; font-size: 12px;">← Back to Home</a></p>
        </div>
    </div>

</body>
</html>