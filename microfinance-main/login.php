<?php
session_start();
require_once 'config/db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login_action'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Check if user exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Verify password
    if ($user && password_verify($password, $user['password'])) {
        // Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        
        // Redirect to dashboard (assuming dashboard is in a subfolder)
        header("Location: dashboard/dashboard.php"); 
        exit;
    } else {
        $error = "Invalid email or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Microfinance</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="img/logo.png">
</head>
<body>
    <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
        <i data-lucide="sun" class="sun-icon"></i>
        <i data-lucide="moon" class="moon-icon"></i>
    </button>

    <div class="container">
        <div class="auth-card">
            <div class="logo-section">
                <a href="index.php" class="logo-wrapper" style="text-decoration: none; cursor: pointer; display: flex; flex-direction: column; align-items: center;">
                    <img src="img/logo.png" alt="Logo" class="logo">
                    <span class="logo-text">Microfinance</span>
                </a>
            </div>

            <div class="form-wrapper active" id="loginForm">
                <div class="form-header">
                    <h1 class="form-title">Welcome back</h1>
                    <p class="form-subtitle">Sign in to continue to your account</p>
                </div>

                <?php if($error): ?>
                    <div style="background-color: #fee2e2; color: #dc2626; padding: 10px; border-radius: 6px; margin-bottom: 15px; text-align: center; font-size: 0.9rem;">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form class="form" method="POST" action="login.php">
                    <input type="hidden" name="login_action" value="1">
                    
                    <div class="input-group">
                        <label for="loginEmail" class="input-label">Email</label>
                        <div class="input-wrapper">
                            <i data-lucide="mail" class="input-icon"></i>
                            <input type="email" name="email" id="loginEmail" class="input-field" placeholder="name@company.com" required>
                        </div>
                    </div>

                    <div class="input-group">
                        <div class="label-row">
                            <label for="loginPassword" class="input-label">Password</label>
                        </div>
                        <div class="input-wrapper">
                            <i data-lucide="lock" class="input-icon"></i>
                            <input type="password" name="password" id="loginPassword" class="input-field" placeholder="Enter your password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <span>Sign in</span>
                        <i data-lucide="arrow-right" class="btn-icon"></i>
                    </button>
                </form>

                <div class="form-footer">
                    <p class="footer-text">
                        Don't have an account?
                        <button class="link" onclick="alert('Registration is disabled for this demo. Use admin@company.com / admin123')">Sign up</button>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <script>
        lucide.createIcons();
        // Simple theme toggle script
        const themeToggle = document.getElementById('themeToggle');
        themeToggle.addEventListener('click', () => {
            document.body.classList.toggle('dark-theme');
        });
    </script>
</body>
</html>