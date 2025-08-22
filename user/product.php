<?php
session_start();
require_once('../config/db.php');

// Handle add to cart via AJAX POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    $size = $_POST['size'] ?? '';
    $color = $_POST['color'] ?? '';
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    if ($quantity <= 0) $quantity = 1;

    // Initialize cart session array if not set
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Unique key for product + size + color combination
    $cart_key = $product_id . '_' . $size . '_' . $color;

    if (!isset($_SESSION['cart'][$cart_key])) {
        $_SESSION['cart'][$cart_key] = [
            'product_id' => $product_id,
            'size' => $size,
            'color' => $color,
            'quantity' => $quantity
        ];
    } else {
        $_SESSION['cart'][$cart_key]['quantity'] += $quantity;
    }

    // Calculate total quantity in cart
    $cart_count = array_sum(array_column($_SESSION['cart'], 'quantity'));

    echo json_encode(['status' => 'success', 'cart_count' => $cart_count]);
    exit;
}

// Fetch filter values from GET
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$subcategory = $_GET['subcategory'] ?? '';
$size_filter = $_GET['size'] ?? '';
$color_filter = $_GET['color'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';

$where = [];
$params = [];

if ($search) {
    $where[] = "(name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($category) {
    $where[] = "category = ?";
    $params[] = $category;
}
if ($subcategory) {
    $where[] = "subcategory = ?";
    $params[] = $subcategory;
}
if ($size_filter) {
    $where[] = "size LIKE ?";
    $params[] = "%$size_filter%";
}
if ($color_filter) {
    $where[] = "color LIKE ?";
    $params[] = "%$color_filter%";
}
if ($min_price !== '') {
    $where[] = "price >= ?";
    $params[] = $min_price;
}
if ($max_price !== '') {
    $where[] = "price <= ?";
    $params[] = $max_price;
}

$whereSQL = $where ? "WHERE " . implode(" AND ", $where) : "";

$stmt = $pdo->prepare("SELECT * FROM products $whereSQL ORDER BY created_at DESC");
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate cart count for header
$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Shop Shoes - Mejor Shoes House</title>

 
</head>
<body>
<link rel="stylesheet" href="style.css">
<header>
    <div>Mejor Shoes House - Shop Shoes Online</div>
    <a href="cart.php" class="cart-link" title="View Cart">
        🛒 <span id="cart-count"><?= $cart_count ?></span>
    </a>
</header>

<div class="container">

<form class="filter-form" method="GET" action="product.php" id="filterForm">
    <input type="text" name="search" placeholder="Search products..." value="<?= htmlspecialchars($search) ?>" />
    <select id="cat" name="category" required>
        <option value="">All Categories</option>
        <option value="Men" <?= $category=='Men'?'selected':'' ?>>Men</option>
        <option value="Women" <?= $category=='Women'?'selected':'' ?>>Women</option>
        <option value="Kids" <?= $category=='Kids'?'selected':'' ?>>Kids</option>
    </select>
    <select id="subcat" name="subcategory">
        <option value="">All Subcategories</option>
        <!-- Subcategories populated dynamically -->
    </select>
    <input type="text" name="size" placeholder="Size" value="<?= htmlspecialchars($size_filter) ?>" />
    <input type="text" name="color" placeholder="Color" value="<?= htmlspecialchars($color_filter) ?>" />
    <input type="number" name="min_price" placeholder="Min Price" value="<?= htmlspecialchars($min_price) ?>" min="0" step="0.01" />
    <input type="number" name="max_price" placeholder="Max Price" value="<?= htmlspecialchars($max_price) ?>" min="0" step="0.01" />
    <button type="submit">Filter</button>
</form>

<div class="products-grid">
<?php if (count($products) === 0): ?>
    <p class="no-products">No products found matching your criteria.</p>
<?php else: ?>
    <?php foreach ($products as $p): ?>
    <div class="product-card">
    <div class="product-image-wrapper">
    <img src="../uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" />
    <?php if (!empty($p['discount_price']) && $p['discount_price'] < $p['price']): ?>
        <div class="discount-tag">
            <?= round((($p['price'] - $p['discount_price']) / $p['price']) * 100) ?>% OFF
        </div>
    <?php endif; ?>
</div>

        <div class="product-info">
            <h3><?= htmlspecialchars($p['name']) ?></h3>
            <p><strong>Category:</strong> <?= htmlspecialchars($p['category']) ?> - <?= htmlspecialchars($p['subcategory']) ?></p>
            <?php if (!empty($p['discount_price']) && $p['discount_price'] < $p['price']): ?>
    <p>
        <strong>Price:</strong>
        <span style="text-decoration: line-through; color: #888;">Rs. <?= number_format($p['price'], 2) ?></span>
        <span style="color: green; font-weight: bold;">Rs. <?= number_format($p['discount_price'], 2) ?></span>
        <span style="color: red;">(<?= round((($p['price'] - $p['discount_price']) / $p['price']) * 100) ?>% Off)</span>
    </p>
<?php else: ?>
    <p><strong>Price:</strong> Rs. <?= number_format($p['price'], 2) ?></p>
<?php endif; ?>

           <p> <button type="button" class="btn view-desc-btn" onclick="toggleDescription(<?= $p['id'] ?>)">View Description</button>
<div id="desc_<?= $p['id'] ?>" class="product-description" style="display: none; margin-top: 10px;">
    <p><?= nl2br(htmlspecialchars($p['description'])) ?></p>
</div></p>


            <label for="size_<?= $p['id'] ?>">Select Size:</label>
            <select id="size_<?= $p['id'] ?>" name="size">
                <option value="">Select size</option>
                <?php
                $sizes = array_filter(array_map('trim', explode(',', $p['size'])));
                foreach ($sizes as $size_option) {
                    echo '<option value="' . htmlspecialchars($size_option) . '">' . htmlspecialchars($size_option) . '</option>';
                }
                ?>
            </select>

            <label for="color_<?= $p['id'] ?>">Select Color:</label>
            <select id="color_<?= $p['id'] ?>" name="color">
                <option value="">Select color</option>
                <?php
                $colors = array_filter(array_map('trim', explode(',', $p['color'])));
                foreach ($colors as $color_option) {
                    echo '<option value="' . htmlspecialchars($color_option) . '">' . htmlspecialchars($color_option) . '</option>';
                }
                ?>
            </select>

            <button class="btn" onclick="addToCart(<?= $p['id'] ?>)">Add to Cart</button>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>

</div>

<script>
// Subcategories per category
const subs = {
    Men: ["Sneakers", "Loafers", "Boots", "Oxfords", "Brogues", "Derbies", "Monk Straps", "Moccasins", "Slip-ons", "Running shoes", "Gym/Training shoes", "Football shoes", "Hiking boots", "Khussa", "Peshawari Chappal", "Kolhapuri Sandals", "Chelsea boots", "Combat boots", "Ankle boots", "flip-flops", "slides", "comfort sandals"],
    Women: ["Heels", "Flats", "Boots", "Sandals", "Stilettos", "Block heels", "Wedges", "Kitten heels", "Ballerinas", "Loafers", "Slip-ons", "Canvas shoes", "Khussa", "Kolhapuri sandals", "Fancy slippers", "Ankle boots", "High boots", "Strappy sandals", "Slides"],
  Kids: ["School Shoes", "Casual Slip-ons","Cartoon-themed shoes","Sandals/Slippers", "Sports Shoes"]
};

function updateSubcats(selectCat, selectSub) {
  selectSub.innerHTML = '<option value="">All Subcategories</option>';
  const selectedCat = selectCat.value;
  const selectedSubcat = <?= json_encode($subcategory) ?>;
  if (subs[selectedCat]) {
    subs[selectedCat].forEach(sub => {
      const opt = document.createElement("option");
      opt.value = sub;
      opt.textContent = sub;
      if (sub === selectedSubcat) opt.selected = true;
      selectSub.appendChild(opt);
    });
  }
}

const catEl = document.getElementById('cat');
const subEl = document.getElementById('subcat');
catEl.addEventListener('change', () => updateSubcats(catEl, subEl));
updateSubcats(catEl, subEl);  // populate on page load

function addToCart(productId) {
    const sizeSelect = document.getElementById('size_' + productId);
    const colorSelect = document.getElementById('color_' + productId);
    const size = sizeSelect ? sizeSelect.value : '';
    const color = colorSelect ? colorSelect.value : '';

    if (!size) {
        alert('Please select a size.');
        return;
    }
    if (!color) {
        alert('Please select a color.');
        return;
    }

    let qtyStr = prompt("How many items do you want to add?", "1");
    let qty = parseInt(qtyStr);
    if (isNaN(qty) || qty < 1) qty = 1;

    const data = new URLSearchParams();
    data.append('product_id', productId);
    data.append('size', size);
    data.append('color', color);
    data.append('quantity', qty);

    fetch('product.php', {
        method: 'POST',
        body: data,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(res => {
        if (res.status === 'success') {
            document.getElementById('cart-count').textContent = res.cart_count;
            alert('Added to cart!');
        } else {
            alert('Failed to add to cart.');
        }
    })
    .catch(() => alert('Error adding to cart.'));
}function toggleDescription(productId) {
    const descDiv = document.getElementById('desc_' + productId);
    if (descDiv.style.display === 'none') {
        descDiv.style.display = 'block';
    } else {
        descDiv.style.display = 'none';
    }
}

</script>

</body>
</html>
