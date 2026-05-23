<?php
include("includes/db.php");

$error = ""; 

if(isset($_POST['register'])){
    // Sanitize inputs for security
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    // 1. Check if email already exists to prevent Fatal Errors
    $checkEmail = $conn->query("SELECT * FROM users WHERE email='$email'");
    
    if($checkEmail->num_rows > 0) {
        $error = "This email is already registered. <a href='login.php' style='color:#00f2fe; text-decoration:none; font-weight:bold;'>Login here</a>";
    } else {
        // 2. If not, proceed with registration
        $query = "INSERT INTO users (name,email,password) VALUES ('$name','$email','$pass')";
        if($conn->query($query)){
            // Redirect to login with a success flag
            header("Location: login.php?msg=registered");
            exit();
        } else {
            $error = "Database Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaGlow | Join the Future</title>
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

        /* Animated Bubble Background */
        .ocean-bg {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.9) 0%, rgba(2, 6, 23, 1) 100%),
                        url('images/bg.jpeg') no-repeat center center;
            background-size: cover;
            z-index: -1;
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

        /* Registration Card */
        .auth-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
            animation: slideUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
            position: relative;
            z-index: 10;
        }

        .auth-card {
            background: var(--glass);
            backdrop-filter: blur(25px) saturate(150%);
            padding: 40px 35px;
            border-radius: 30px;
            border: 1px solid var(--glass-border);
            text-align: center;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }

        h2 {
            margin-bottom: 25px;
            font-weight: 600;
            color: var(--aqua);
            text-shadow: 0 0 10px rgba(0, 242, 254, 0.3);
        }

        /* Error Message Styling */
        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            color: #fca5a5;
            padding: 12px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 20px;
            border: 1px solid rgba(239, 68, 68, 0.2);
            line-height: 1.4;
        }

        input {
            width: 100%;
            padding: 14px;
            margin-bottom: 18px;
            background: rgba(0, 0, 0, 0.25);
            border: 1px solid var(--glass-border);
            border-radius: 15px;
            color: white;
            outline: none;
            box-sizing: border-box;
            transition: 0.3s;
            font-size: 15px;
        }

        input:focus {
            border-color: var(--aqua);
            background: rgba(255, 255, 255, 0.08);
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
            margin-top: 10px;
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 242, 254, 0.4);
            filter: brightness(1.1);
        }

        p { font-size: 14px; color: #cbd5e1; margin-top: 25px; }
        a { color: var(--aqua); text-decoration: none; font-weight: 600; }
        a:hover { text-decoration: underline; }

        @keyframes slideUp { 
            from { opacity: 0; transform: translateY(50px); } 
            to { opacity: 1; transform: translateY(0); } 
        }
    </style>
</head>
<body>

    <div class="ocean-bg">
        <div class="bubble" style="left: 10%; width: 35px; height: 35px; animation-duration: 12s;"></div>
        <div class="bubble" style="left: 40%; width: 20px; height: 20px; animation-duration: 18s; animation-delay: 2s;"></div>
        <div class="bubble" style="left: 75%; width: 55px; height: 55px; animation-duration: 15s; animation-delay: 4s;"></div>
    </div>

    <div class="auth-container">
        <div class="auth-card">
            <h2>Create Account</h2>

            <?php if($error != ""): ?>
                <div class="alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="register">Get Started</button>
            </form>

            <p>Already have an account? <a href="login.php">Login</a></p>
            <p style="margin-top: 15px;">
                <a href="index.php" style="color: #94a3b8; font-weight: 400; font-size: 12px;">← Back to Home</a>
            </p>
        </div>
    </div>

</body>
</html>