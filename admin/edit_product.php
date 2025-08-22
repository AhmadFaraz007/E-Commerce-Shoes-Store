<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$id = intval($_GET['id']);

// Get existing product
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: products.php");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $category = $_POST['category'] ?? '';
    $subcategory = $_POST['subcategory'] ?? '';
    $price = floatval($_POST['price'] ?? 0);
    $discount_price = isset($_POST['discount_price']) ? floatval($_POST['discount_price']) : null;
    $size = $_POST['size'] ?? '';
    $color = $_POST['color'] ?? '';
    $description = $_POST['description'] ?? '';

    // Handle image upload if new image is uploaded
    $imageName = $product['image'];
    if (!empty($_FILES['image']['name'])) {
        $imageTmp = $_FILES['image']['tmp_name'];
        $imageName = uniqid() . "_" . basename($_FILES['image']['name']);
        $imagePath = "../uploads/" . $imageName;
        move_uploaded_file($imageTmp, $imagePath);

        // Delete old image
        $oldImagePath = "../uploads/" . $product['image'];
        if (file_exists($oldImagePath)) {
            unlink($oldImagePath);
        }
    }

    // Update query including discount_price and subcategory
    $stmt = $pdo->prepare("UPDATE products SET name=?, category=?, subcategory=?, price=?, discount_price=?, size=?, color=?, image=?, description=? WHERE id=?");
    $stmt->execute([$name, $category, $subcategory, $price, $discount_price, $size, $color, $imageName, $description, $id]);

    header("Location: products.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Edit Product - Mejor Shoes House</title>
    <link rel="stylesheet" href="edit_product.css">
       
    <script>
        function showSubcategories(category, selectedSubcat = '') {
          const subs = {
    Men: ["Sneakers", "Loafers", "Boots", "Oxfords", "Brogues", "Derbies", "Monk Straps", "Moccasins", "Slip-ons", "Running shoes", "Gym/Training shoes", "Football shoes", "Hiking boots", "Khussa", "Peshawari Chappal", "Kolhapuri Sandals", "Chelsea boots", "Combat boots", "Ankle boots", "flip-flops", "slides", "comfort sandals"],
    Women: ["Heels", "Flats", "Boots", "Sandals", "Stilettos", "Block heels", "Wedges", "Kitten heels", "Ballerinas", "Loafers", "Slip-ons", "Canvas shoes", "Khussa", "Kolhapuri sandals", "Fancy slippers", "Ankle boots", "High boots", "Strappy sandals", "Slides"],
  Kids: ["School Shoes", "Casual Slip-ons","Cartoon-themed shoes","Sandals/Slippers", "Sports Shoes"]
};
const subcats = {
                Men: ["Formal", "Casual", "Sneakers"],
                Women: ["Heels", "Flats", "Sandals"],
                Kids: ["School", "Play", "Sneakers"]
            };
            let subcatSelect = document.getElementById("subcategory");
            subcatSelect.innerHTML = "";
            if(subcats[category]) {
                subcats[category].forEach(sub => {
                    let option = document.createElement("option");
                    option.value = sub;
                    option.text = sub;
                    if(sub === selectedSubcat) option.selected = true;
                    subcatSelect.appendChild(option);
                });
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Initialize subcategory select based on current category and subcategory
            const currentCategory = document.querySelector('select[name="category"]').value;
            const currentSubcategory = "<?= htmlspecialchars($product['subcategory']) ?>";
            showSubcategories(currentCategory, currentSubcategory);

            // Attach onchange event
            document.querySelector('select[name="category"]').addEventListener('change', function() {
                showSubcategories(this.value);
            });

            // Ripple effect for buttons
            document.querySelectorAll('button').forEach(button => {
                button.addEventListener('click', function(e) {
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
                });
            });
        });
    </script>
</head>
<body>

<h2>Edit Product</h2>

<form method="POST" enctype="multipart/form-data">
    <label>Name:</label>
    <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

    <label>Category:</label>
    <select name="category" required>
        <option value="">Select Category</option>
        <option value="Men" <?= $product['category'] === 'Men' ? 'selected' : '' ?>>Men</option>
        <option value="Women" <?= $product['category'] === 'Women' ? 'selected' : '' ?>>Women</option>
        <option value="Kids" <?= $product['category'] === 'Kids' ? 'selected' : '' ?>>Kids</option>
    </select>

    <label>Subcategory:</label>
    <select name="subcategory" id="subcategory" required>
        <!-- Options populated by JS -->
    </select>

    <label>Original Price:</label>
    <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($product['price']) ?>" required>

    <label>Discount Price (optional):</label>
    <input type="number" name="discount_price" step="0.01" value="<?= htmlspecialchars($product['discount_price']) ?>">

    <label>Size:</label>
    <input type="text" name="size" value="<?= htmlspecialchars($product['size']) ?>" required>

    <label>Color:</label>
    <input type="text" name="color" value="<?= htmlspecialchars($product['color']) ?>" required>

    <label>Description:</label>
    <textarea name="description" rows="4"><?= htmlspecialchars($product['description']) ?></textarea>

    <label>Current Image:</label><br>
    <img src="../uploads/<?= htmlspecialchars($product['image']) ?>" alt="Product Image">

    <label>Replace Image:</label>
    <input type="file" name="image">

    <br><br>
    <button type="submit">Update Product</button>
</form>

</body>
</html>
