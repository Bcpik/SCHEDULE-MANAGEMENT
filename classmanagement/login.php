<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        try {
            $query = "SELECT id, name, email, password, role FROM users WHERE email = :email";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $user = $stmt->fetch();

            if ($user) {
                $hashedPassword = hash('sha256', $password);
                
                if ($user['password'] === $hashedPassword) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['login_time'] = time();

                    header('Location: index.php');
                    exit();
                } else {
                    $error = 'Invalid email or password. Please try again.';
                }
            } else {
                $error = 'Invalid email or password. Please try again.';
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    } else {
        $error = 'Please enter both email and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Class Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        
        :root {
            --primary: #16a34a;
            --primary-dark: #15803d;
            --light-green: #f0fdf4;
            --light-green-2: #dcfce7;
        }
        
        body { 
            background: linear-gradient(180deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%);
            overflow-x: hidden;
            position: relative;
            margin: 0;
            padding: 0;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 50%, rgba(22, 163, 74, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(74, 222, 128, 0.1) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            position: relative;
            z-index: 10;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 24px;
            padding: 48px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.08), 0 0 1px rgba(22, 163, 74, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(22, 163, 74, 0.05);
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-logo {
            width: 96px;
            height: 96px;
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 36px;
            box-shadow: 0 12px 32px rgba(22, 163, 74, 0.25);
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .login-logo i {
            color: white;
            font-size: 48px;
        }

        .login-title {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-title h1 {
            font-size: 32px;
            font-weight: 800;
            color: #1f2937;
            margin-bottom: 8px;
            letter-spacing: -0.8px;
        }

        .login-title p {
            font-size: 15px;
            color: #6b7280;
            font-weight: 500;
        }

        .input-group {
            margin-bottom: 24px;
        }

        .input-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 15px;
            color: #1f2937;
            background: white;
            transition: all 0.2s;
            outline: none;
            min-height: 52px;
            font-family: 'Inter', sans-serif;
        }

        .form-input:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.1);
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 20px;
        }

        .input-icon-right {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 20px;
            cursor: pointer;
            transition: color 0.2s;
        }

        .input-icon-right:hover {
            color: #16a34a;
        }

        .login-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            font-size: 14px;
            color: #374151;
        }

        .remember-me input[type="checkbox"] {
            width: 20px;
            height: 20px;
            border: 2px solid #d1d5db;
            border-radius: 4px;
            accent-color: #16a34a;
            cursor: pointer;
        }

        .forgot-link {
            font-size: 14px;
            color: #16a34a;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s;
        }

        .forgot-link:hover {
            color: #15803d;
            text-decoration: underline;
        }

        .signin-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 28px;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);
            min-height: 56px;
            font-family: 'Inter', sans-serif;
        }

        .signin-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(22, 163, 74, 0.4);
        }

        .security-badges {
            display: flex;
            justify-content: center;
            gap: 24px;
            padding-top: 28px;
            border-top: 1px solid #f3f4f6;
        }

        .badge {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: #6b7280;
        }

        .badge i {
            color: #16a34a;
            font-size: 14px;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 12px;
            border-left: 4px solid;
            margin-bottom: 24px;
            font-weight: 500;
            font-size: 14px;
            animation: slideDown 0.3s ease;
            display: none;
        }

        .alert.show {
            display: block;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-danger {
            background-color: rgba(220, 38, 38, 0.1);
            color: #7f1d1d;
            border-left-color: #dc2626;
        }

        .alert-success {
            background-color: rgba(34, 197, 94, 0.1);
            color: #166534;
            border-left-color: #22c55e;
        }

        .hidden { display: none !important; }

        @media (max-width: 480px) {
            .login-card {
                padding: 36px 24px;
                border-radius: 20px;
            }

            .login-logo {
                width: 88px;
                height: 88px;
                margin-bottom: 28px;
                border-radius: 20px;
            }

            .login-logo i {
                font-size: 44px;
            }

            .login-title h1 {
                font-size: 28px;
            }

            .form-input {
                height: 50px;
                padding: 12px 14px 12px 44px;
                font-size: 14px;
                border-radius: 12px;
            }

            .signin-btn {
                height: 50px;
                padding: 14px 16px;
                font-size: 14px;
                border-radius: 12px;
            }

            .security-badges {
                gap: 12px;
            }

            .badge {
                font-size: 11px;
            }
        }
    </style>
</head>
<body>
    <div class="login-page">
        <div class="login-card">
            <div class="login-logo">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>

            <div class="login-title">
                <h1>Class Management System</h1>
                <p>Sign in to manage your classes</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger show" role="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form id="signinForm" method="POST">
                <div class="input-group">
                    <label class="input-label">Email Address</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" class="form-input" id="email" name="email" placeholder="Enter your email" required autofocus>
                    </div>
                </div>

                <div class="input-group">
                    <label class="input-label">Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" class="form-input" id="password" name="password" placeholder="Enter your password" required>
                        <i class="fas fa-eye input-icon-right" onclick="togglePassword()"></i>
                    </div>
                </div>

                <div class="login-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>
                    <a href="#" class="forgot-link">Forgot password?</a>
                </div>

                <button type="submit" class="signin-btn">
                    <i class="fas fa-arrow-right-to-bracket"></i> Sign In
                </button>
            </form>

            <div class="security-badges">
                <div class="badge">
                    <i class="fa-solid fa-lock"></i>
                    <span>256-bit SSL</span>
                </div>
                <div class="badge">
                    <i class="fa-solid fa-shield"></i>
                    <span>Secure Login</span>
                </div>
                <div class="badge">
                    <i class="fa-solid fa-user-shield"></i>
                    <span>Privacy Protected</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const icon = event.target;
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Auto-hide success messages
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                if (alert.classList.contains('alert-success')) {
                    setTimeout(() => {
                        alert.style.transition = 'opacity 0.3s ease-out';
                        alert.style.opacity = '0';
                        setTimeout(() => alert.classList.remove('show'), 300);
                    }, 5000);
                }
            });
        });
    </script>
</body>
</html>
