<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $country = trim($_POST['country']);
    $city = trim($_POST['city']);
    $password = $_POST['password'];

    // Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_ends_with($email, '@gmail.com')) {
        $msg = "Email must be a valid Gmail address.";
    } elseif (!preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}$/', $password)) {
        $msg = "Password must have 1 capital letter, 1 number & 1 symbol.";
    } else {
        // Check if user exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->rowCount() > 0) {
            $msg = "Username or Email already exists!";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, first_name, last_name, country, city) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$username, $email, $hashed, $first_name, $last_name, $country, $city])) {
                $msg = "User added successfully!";
            } else {
                $msg = "Failed to add user.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New User</title>
    <style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

:root {
  --primary-color: #6c5ce7;
  --primary-dark: #5649c0;
  --secondary-color: #a29bfe;
  --accent-color: #fd79a8;
  --dark-color: #2d3436;
  --light-color: #f5f6fa;
  --success-color: #00b894;
  --warning-color: #fdcb6e;
  --danger-color: #d63031;
  --shadow-sm: 0 1px 3px rgba(0,0,0,0.12);
  --shadow-md: 0 4px 6px rgba(0,0,0,0.1);
  --shadow-lg: 0 10px 20px rgba(0,0,0,0.1);
  --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
}

body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #f5f7fa 0%, #dfe6e9 100%);
  min-height: 100vh;
  padding: 20px;
  margin: 0;
  color: var(--dark-color);
}

.form-box {
  max-width: 500px;
  margin: 40px auto;
  background: rgba(255, 255, 255, 0.95);
  padding: 40px;
  border-radius: 16px;
  box-shadow: var(--shadow-lg);
  backdrop-filter: blur(5px);
  border: 1px solid rgba(255, 255, 255, 0.3);
  transform: translateY(0);
  transition: var(--transition);
  position: relative;
  overflow: hidden;
}

.form-box:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 30px rgba(108, 92, 231, 0.2);
}

.form-box::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 5px;
  background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
}

h2 {
  text-align: center;
  color: var(--primary-dark);
  margin-bottom: 30px;
  font-size: 2rem;
  position: relative;
  display: inline-block;
  width: 100%;
}

h2::after {
  content: '';
  position: absolute;
  bottom: -10px;
  left: 50%;
  transform: translateX(-50%);
  width: 80px;
  height: 4px;
  background: var(--accent-color);
  border-radius: 2px;
}

input {
  width: 100%;
  padding: 15px;
  margin: 15px 0;
  border-radius: 8px;
  border: 2px solid #e0e0e0;
  font-size: 1rem;
  transition: var(--transition);
  background: rgba(245, 245, 245, 0.7);
}

input:focus {
  outline: none;
  border-color: var(--primary-color);
  box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.2);
  background: white;
  transform: translateY(-2px);
}

button {
  width: 100%;
  padding: 15px;
  margin: 20px 0 10px;
  border-radius: 8px;
  background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
  color: white;
  font-weight: 600;
  font-size: 1rem;
  border: none;
  cursor: pointer;
  transition: var(--transition);
  position: relative;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(108, 92, 231, 0.4);
  text-transform: uppercase;
  letter-spacing: 1px;
}

button:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(108, 92, 231, 0.6);
}

button:active {
  transform: translateY(1px);
}

button::after {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(
    90deg,
    transparent,
    rgba(255, 255, 255, 0.2),
    transparent
  );
  transition: 0.5s;
}

button:hover::after {
  left: 100%;
}

.msg {
  color: var(--danger-color);
  font-weight: 600;
  text-align: center;
  padding: 10px;
  border-radius: 5px;
  margin: 15px 0;
  background: rgba(214, 48, 49, 0.1);
  border-left: 4px solid var(--danger-color);
  animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
}

.success-msg {
  color: var(--success-color);
  border-left-color: var(--success-color);
  background: rgba(0, 184, 148, 0.1);
  animation: none;
}

@keyframes shake {
  0%, 100% { transform: translateX(0); }
  10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
  20%, 40%, 60%, 80% { transform: translateX(5px); }
}

/* Floating animation for form */
@keyframes float {
  0% { transform: translateY(0px); }
  50% { transform: translateY(-10px); }
  100% { transform: translateY(0px); }
}

/* Responsive design */
@media (max-width: 600px) {
  .form-box {
    padding: 30px 20px;
    margin: 20px auto;
  }
  
  h2 {
    font-size: 1.5rem;
  }
  
  input, button {
    padding: 12px;
  }
}

/* Ripple effect for button */
.ripple {
  position: absolute;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.7);
  transform: scale(0);
  animation: ripple 0.6s linear;
  pointer-events: none;
}

@keyframes ripple {
  to {
    transform: scale(4);
    opacity: 0;
  }
}
    </style>
</head>
<body>

<div class="form-box">
    <h2>Add New User</h2>
    <?php if ($msg): ?>
        <p class="msg"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email (@gmail.com only)" required>
        <input type="text" name="first_name" placeholder="First Name" required>
        <input type="text" name="last_name" placeholder="Last Name" required>
        <input type="text" name="country" placeholder="Country" required>
        <input type="text" name="city" placeholder="City" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Add User</button>
    </form>
</div>
<script>
// Ripple effect for buttons
document.querySelectorAll('button').forEach(button => {
  button.addEventListener('click', function(e) {
    e.preventDefault();
    const rect = this.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    
    const ripple = document.createElement('span');
    ripple.className = 'ripple';
    ripple.style.left = `${x}px`;
    ripple.style.top = `${y}px`;
    this.appendChild(ripple);
    
    setTimeout(() => {
      ripple.remove();
    }, 600);
    
    // Add temporary active state
    this.classList.add('active');
    setTimeout(() => {
      this.classList.remove('active');
    }, 200);
  });
});

// Add floating animation to form
const formBox = document.querySelector('.form-box');
if (formBox) {
  formBox.style.animation = 'float 6s ease-in-out infinite';
}

// Enhanced input focus effects
document.querySelectorAll('input').forEach(input => {
  input.addEventListener('focus', function() {
    this.parentNode.classList.add('focused');
  });
  
  input.addEventListener('blur', function() {
    this.parentNode.classList.remove('focused');
  });
});
</script>
</body>
</html>
