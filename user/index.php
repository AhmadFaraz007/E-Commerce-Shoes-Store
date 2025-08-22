<?php
session_start();
require_once '../config/db.php';

$unread_count = 0;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
    $stmt->execute([$_SESSION['user_id']]);
    $unread_count = $stmt->fetchColumn();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mejor Shoes House - Premium Footwear Collection</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Add any styles if needed */
        .user-actions a.msg-icon {
            margin-left: 10px;
            color: #333;
            font-size: 18px;
            text-decoration: none;
            vertical-align: middle;
        }
        .user-actions a.msg-icon:hover {
            color: #6c5ce7;
        }



    </style>
</head>
<body>
<link rel="stylesheet" href="index.css">
<nav>
<div class="header">
    <a href="notifications.php" class="notification-icon">
        🔔
        <?php if ($unread_count > 0): ?>
            <span class="badge"><?= $unread_count ?></span>
        <?php endif; ?>
    </a>
</div>

<div class="logo">
    <img src="../assets/images/2.png" alt="Major Logo">
    
</div>


    
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="#products-section">Products</a></li>
        <li><a id="contactUsBtn">Contact</a></li>
    </ul>
    
    <div class="user-actions">
        <?php if (isset($_SESSION['username'])): ?>
            <a href="profile.php"><i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION['username']) ?></a>
            <!-- Messages icon link to user messages page -->
            <a href="user_messages.php" class="msg-link" title="Messages">✉️</a>
            <a href="logout.php" class="btn-outline">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php" class="btn-outline">Register</a>
        <?php endif; ?>
    </div>
</nav>

<?php if (!empty($_SESSION['contact_success'])): ?>
    <div class="flash-message flash-success">
        <?= htmlspecialchars($_SESSION['contact_success']) ?>
    </div>
    <?php unset($_SESSION['contact_success']); ?>
<?php elseif (!empty($_SESSION['contact_error'])): ?>
    <div class="flash-message flash-error">
        <?= htmlspecialchars($_SESSION['contact_error']) ?>
    </div>
    <?php unset($_SESSION['contact_error']); ?>
<?php endif; ?>

<section class="hero">
   
    
    <div class="hero-content">
        <h1>WELCOME TO MAJOR SHOES HOUSE</h1>
        <p>Your One-Stop Online Shoe Store for Quality and Style</p>
        <div class="hero-btns">
            <a href="#products-section" class="btn btn-primary">Shop Now</a>
            <a href="#products-section" class="btn btn-secondary">View Products</a>
        </div>
    </div>
</section>

<section class="products-container">
    <div class="section-title">
        <h2>Our Products</h2>
    </div>
    
    <div class="products-grid" id="products-section">
        <?php
        $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
        while ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
        ?>
            <div class="product-card">
                <div class="product-img">
                    <img src="../uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                </div>
                
                <div class="product-info">
                    <h3 class="product-title"><?= htmlspecialchars($product['name']) ?></h3>
                    <p class="product-price">Rs. <?= number_format($product['price']) ?></p>
                    <a href="product.php?id=<?= $product['id'] ?>" class="view-btn">View Product</a>
                </div>
            </div>
        <?php } ?>
    </div>
</section>

<!-- Contact Modal -->
<div class="modal" id="contactModal">
    <div class="modal-content">
        <span class="close-modal" id="closeModal">&times;</span>
        <h2 class="modal-title">Get In Touch</h2>
        
        <form action="contact_submit.php" method="POST">
            <div class="form-group">
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="message">Your Message</label>
                <textarea id="message" name="message" class="form-control" required></textarea>
            </div>
            
            <button type="submit" class="submit-btn">Send Message</button>
        </form>
    </div>
</div>

<script>
    // Modal functionality
    const modal = document.getElementById("contactModal");
    const contactBtn = document.getElementById("contactUsBtn");
    const closeBtn = document.getElementById("closeModal");
    
    contactBtn.addEventListener("click", () => {
        modal.style.display = "flex";
        document.body.style.overflow = "hidden";
    });
    
    closeBtn.addEventListener("click", () => {
        modal.style.display = "none";
        document.body.style.overflow = "auto";
    });
    
    window.addEventListener("click", (e) => {
        if (e.target === modal) {
            modal.style.display = "none";
            document.body.style.overflow = "auto";
        }
    });
    
    // Auto-play hero video
    document.addEventListener("DOMContentLoaded", () => {
        const heroVideo = document.querySelector(".hero-video");
        if (heroVideo) {
            heroVideo.play();
        }
    });// Notification badge update function
function updateNotificationCount() {
    fetch('notifications_count.php')
        .then(res => res.json())
        .then(data => {
            const badge = document.querySelector('.notification-icon .badge');
            if (data.unread_count > 0) {
                if (badge) {
                    badge.textContent = data.unread_count;
                } else {
                    // Create badge span if not exists
                    const span = document.createElement('span');
                    span.classList.add('badge');
                    span.textContent = data.unread_count;
                    document.querySelector('.notification-icon').appendChild(span);
                }
            } else {
                if (badge) {
                    badge.remove();
                }
            }
        })
        .catch(console.error);
}

// Products update function
function updateProducts() {
    fetch('get_products.php')
        .then(res => res.json())
        .then(products => {
            const container = document.getElementById('products-section');
            container.innerHTML = '';

            if (products.length === 0) {
                container.innerHTML = '<p>No products found.</p>';
                return;
            }

            products.forEach(product => {
                const productCard = document.createElement('div');
                productCard.classList.add('product-card');

                productCard.innerHTML = `
                    <div class="product-img">
                        <img src="../uploads/${product.image}" alt="${product.name}">
                    </div>
                    <div class="product-info">
                        <h3 class="product-title">${product.name}</h3>
                        <p class="product-price">Rs. ${Number(product.price).toLocaleString()}</p>
                        <a href="product.php?id=${product.id}" class="view-btn">View Product</a>
                    </div>
                `;

                container.appendChild(productCard);
            });
        })
        .catch(console.error);
}

// Initial calls
updateNotificationCount();
updateProducts();

// Poll every 10 seconds
setInterval(() => {
    updateNotificationCount();
    updateProducts();
}, 10000);

const hero = document.querySelector('.hero');
const images = [
    "url('../assets/images/1.jpg')",
    "url('../assets/images/8.jpeg')",
    "url('../assets/images/9.jpeg')"
];
let index = 0;

function changeBackground() {
    hero.style.backgroundImage = `linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), ${images[index]}`;
    index = (index + 1) % images.length;
}

// Change background every 5 seconds
setInterval(changeBackground, 5000);

// Initial call
changeBackground();
</script>


</body>
</html>
