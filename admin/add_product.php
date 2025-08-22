<?php
include __DIR__ . '/../config/db.php';

$message = '';

// rest of your code...


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $subcategory = $_POST['subcategory'];
    $description = $_POST['description'];
    $price = floatval($_POST['price']);
    $discount_price = isset($_POST['discount_price']) && $_POST['discount_price'] !== '' ? floatval($_POST['discount_price']) : null;
    $size = $_POST['size'];
    $color = $_POST['color'];

    // Handle image upload
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $newfn = uniqid() . "_" . $image;
    move_uploaded_file($tmp_name, "../uploads/" . $newfn);

    // Insert into database
    $stmt = $pdo->prepare("INSERT INTO products (name, category, subcategory, description, price, discount_price, size, color, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $category, $subcategory, $description, $price, $discount_price, $size, $color, $newfn]);

    $message = "Product added successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="add_product.css">
    <script>
        function showSubcategories(category) {
  const subcats = {
    Men: ["Sneakers", "Loafers", "Boots", "Oxfords", "Brogues", "Derbies", "Monk Straps", "Moccasins", "Slip-ons", "Running shoes", "Gym/Training shoes", "Football shoes", "Hiking boots", "Khussa", "Peshawari Chappal", "Kolhapuri Sandals", "Chelsea boots", "Combat boots", "Ankle boots", "flip-flops", "slides", "comfort sandals"],
    Women: ["Heels", "Flats", "Boots", "Sandals", "Stilettos", "Block heels", "Wedges", "Kitten heels", "Ballerinas", "Loafers", "Slip-ons", "Canvas shoes", "Khussa", "Kolhapuri sandals", "Fancy slippers", "Ankle boots", "High boots", "Strappy sandals", "Slides"],
    Kids: ["School Shoes", "Casual Slip-ons","Cartoon-themed shoes","Sandals/Slippers", "Sports Shoes"]
  };

  let subcatSelect = document.getElementById("subcategory");
  subcatSelect.innerHTML = "";

  if (category in subcats) {
    subcats[category].forEach(sub => {
      let option = document.createElement("option");
      option.value = sub;
      option.text = sub;
      subcatSelect.appendChild(option);
    });
  }
}

    </script>
</head>
<body>
    <h2>Add New Product</h2>

    <?php if ($message): ?>
        <p style="color: green;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Product Name:</label>
        <input type="text" name="name" required><br><br>

        <label>Category:</label>
        <select name="category" onchange="showSubcategories(this.value)" required>
            <option value="">Select Category</option>
            <option value="Men">Men</option>
            <option value="Women">Women</option>
            <option value="Kids">Kids</option>
        </select><br><br>

        <label>Subcategory:</label>
        <select name="subcategory" id="subcategory" required></select><br><br>

        <label>Description:</label>
        <textarea name="description" required></textarea><br><br>

        <label>Original Price:</label>
        <input type="number" name="price" step="0.01" required><br><br>

        <label>Discount Price (optional):</label>
        <input type="number" name="discount_price" step="0.01"><br><br>

        <label>Size:</label>
        <input type="text" name="size" required><br><br>

        <label>Color:</label>
        <input type="text" name="color" required><br><br>

        <label>Product Image:</label>
        <input type="file" name="image" accept="image/*" required><br><br>

        <button type="submit">Add Product</button>
    </form>
</body>
</html>
