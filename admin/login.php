<?php
session_start();
require_once '../config/db.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    

    // Fetch admin from database
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    /*
    // DEBUG - uncomment if you want to test
    echo "Password entered: '" . $password . "'<br>";
    echo "Length: " . strlen($password) . "<br>";

    if ($admin) {
        echo "Hash: " . $admin['password'] . "<br>";
        if (password_verify($password, $admin['password'])) {
            echo "Password verified!";
        } else {
            echo "❌ Password incorrect";
        }
    } else {
        echo "❌ Admin not found";
    }
    exit;  // STOP here for debugging
    */

    if ($admin && password_verify($password, $admin['password'])) {
        // Successful login - set session variables
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];

        // Redirect to dashboard
        header("Location: dashboard.php");
        exit;
    } else {
        $msg = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - Mejor Shoes House</title>
    <style>
/* Premium Admin Login CSS */
:root {
  --primary: #6c5ce7;
  --primary-dark: #5649c0;
  --secondary: #fd79a8;
  --dark: #2d3436;
  --light: #f4f4f4;
  --success: #00b894;
  --warning: #fdcb6e;
  --danger: #d63031;
  --info: #0984e3;
  --text: #333;
  --border: rgba(0, 0, 0, 0.1);
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes float {
  0% { transform: translateY(0px); }
  50% { transform: translateY(-10px); }
  100% { transform: translateY(0px); }
}

body {
  font-family: 'Poppins', sans-serif;
  background: url('https://images.unsplash.com/photo-1556740738-b6a63e27c4df?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80') no-repeat center center fixed;
  background-size: cover;
  margin: 0;
  padding: 0;
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  color: var(--text);
  position: relative;
}

body::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.6);
  z-index: -1;
}

.login-container {
  width: 100%;
  max-width: 450px;
  padding: 0 20px;
  animation: fadeIn 0.8s ease;
}

.login-box {
  background: rgba(255, 255, 255, 0.95);
  padding: 40px;
  border-radius: 15px;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  transition: all 0.3s ease;
  text-align: center;
}

.login-box:hover {
  transform: translateY(-5px);
  box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
}

.login-box h2 {
  color: var(--dark);
  margin-bottom: 30px;
  font-size: 2rem;
  font-weight: 600;
  position: relative;
  padding-bottom: 15px;
}

.login-box h2::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 80px;
  height: 3px;
  background: var(--primary);
  border-radius: 3px;
}

.form-group {
  margin-bottom: 25px;
  position: relative;
  text-align: left;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-weight: 500;
  color: var(--dark);
  font-size: 0.95rem;
}

.form-group input {
  width: 100%;
  padding: 14px 20px;
  border-radius: 8px;
  border: 1px solid var(--border);
  background: rgba(255, 255, 255, 0.8);
  font-family: 'Poppins', sans-serif;
  font-size: 0.95rem;
  transition: all 0.3s ease;
}

.form-group input:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.2);
  background: white;
}

.form-group i {
  position: absolute;
  right: 15px;
  top: 40px;
  color: #aaa;
  font-size: 1.1rem;
}

button[type="submit"] {
  background: var(--primary);
  color: white;
  border: none;
  padding: 16px;
  border-radius: 8px;
  cursor: pointer;
  width: 100%;
  font-weight: 600;
  font-size: 1rem;
  margin-top: 10px;
  transition: all 0.3s ease;
  letter-spacing: 0.5px;
  text-transform: uppercase;
  box-shadow: 0 4px 15px rgba(108, 92, 231, 0.3);
  display: flex;
  align-items: center;
  justify-content: center;
}

button[type="submit"]:hover {
  background: var(--primary-dark);
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(108, 92, 231, 0.4);
}

button[type="submit"] i {
  margin-right: 10px;
  font-size: 1.1rem;
}

.msg {
  color: var(--danger);
  font-weight: 500;
  text-align: center;
  padding: 15px;
  background: rgba(214, 48, 49, 0.1);
  border-radius: 8px;
  margin-bottom: 25px;
  border-left: 4px solid var(--danger);
  animation: fadeIn 0.5s ease;
}

.brand-logo {
  margin-bottom: 30px;
  animation: float 4s ease-in-out infinite;
}

.brand-logo img {
  max-width: 120px;
  height: auto;
}

.forgot-link {
  display: block;
  margin-top: 20px;
  text-align: center;
  color: #666;
  font-size: 0.9rem;
  text-decoration: none;
  transition: all 0.3s ease;
}

.forgot-link:hover {
  color: var(--primary);
}

/* Responsive Adjustments */
@media (max-width: 576px) {
  .login-box {
    padding: 30px 20px;
  }
  
  .login-box h2 {
    font-size: 1.6rem;
  }
  
  .form-group input {
    padding: 12px 15px;
  }
  
  button[type="submit"] {
    padding: 14px;
  }
}
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-box">
        <div class="brand-logo">
            <!-- Add your logo here -->
            <img src="../uploads/logo.png" alt="Mejor Shoes House">
        </div>
        
        <h2>Admin Login</h2>
        
        <?php if ($msg): ?>
            <p class="msg"><?= htmlspecialchars($msg) ?></p>
        <?php endif; ?>
        
        <form method="POST" autocomplete="off">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Enter your email" required>
                <i class="fas fa-envelope"></i>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Enter your password" required>
                <i class="fas fa-lock"></i>
            </div>
            
            <button type="submit">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
            
           
        </form>
    </div>
</div>

</body>
</html>
