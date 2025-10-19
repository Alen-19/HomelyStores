<?php
require_once 'auth_check.php';

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
            $name = trim($_POST['name']);
            $category_id = $_POST['category_id'];
            $description = trim($_POST['description']);
            $price = floatval($_POST['price']);
            $stock_kg = floatval($_POST['stock_kg']);

            // Validate input
            if (empty($name) || empty($description) || $price <= 0 || $stock_kg <= 0) {
                $error_message = "All fields are required and price/stock must be greater than 0";
            } else {
                // Handle file upload
                $image_url = '';
                if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                    $filename = $_FILES['image']['name'];
                    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

                    if (in_array($ext, $allowed)) {
                        $new_filename = uniqid() . '.' . $ext;
                        $upload_path = '../assets/images/products/' . $new_filename;
                        
                        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                            $image_url = 'assets/images/products/' . $new_filename;
                        }
                    }
                }

                if ($_POST['action'] === 'add') {
                    $stmt = mysqli_prepare($conn, "INSERT INTO products (category_id, name, description, price, stock_kg, image_url) VALUES (?, ?, ?, ?, ?, ?)");
                    mysqli_stmt_bind_param($stmt, "issdds", $category_id, $name, $description, $price, $stock_kg, $image_url);
                } else {
                    $id = $_POST['id'];
                    if ($image_url) {
                        $stmt = mysqli_prepare($conn, "UPDATE products SET category_id=?, name=?, description=?, price=?, stock_kg=?, image_url=? WHERE id=?");
                        mysqli_stmt_bind_param($stmt, "issddsi", $category_id, $name, $description, $price, $stock_kg, $image_url, $id);
                    } else {
                        $stmt = mysqli_prepare($conn, "UPDATE products SET category_id=?, name=?, description=?, price=?, stock_kg=? WHERE id=?");
                        mysqli_stmt_bind_param($stmt, "issddi", $category_id, $name, $description, $price, $stock_kg, $id);
                    }
                }

                if (mysqli_stmt_execute($stmt)) {
                    $success_message = "Product " . ($_POST['action'] === 'add' ? "added" : "updated") . " successfully";
                } else {
                    $error_message = "Error: " . mysqli_error($conn);
                }
            }
        } elseif ($_POST['action'] === 'delete' && isset($_POST['id'])) {
            $id = $_POST['id'];
            if (mysqli_query($conn, "DELETE FROM products WHERE id = $id")) {
                $success_message = "Product deleted successfully";
            } else {
                $error_message = "Error deleting product";
            }
        }
    }
}

// Get categories for dropdown
$categories = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name");

// Get all products
$products = mysqli_query($conn, "SELECT p.*, c.name as category_name 
                                FROM products p 
                                LEFT JOIN categories c ON p.category_id = c.id 
                                ORDER BY p.name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - HomelyStores</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="admin-container">
        <aside class="admin-sidebar">
            <div class="admin-sidebar-header">
                <h2>Admin Panel</h2>
            </div>
            <nav class="admin-nav">
                <a href="dashboard.php">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="products.php" class="active">
                    <i class="fas fa-cookie"></i> Products
                </a>
                <a href="categories.php">
                    <i class="fas fa-tags"></i> Categories
                </a>
                <a href="orders.php">
                    <i class="fas fa-shopping-bag"></i> Orders
                </a>
                <a href="customers.php">
                    <i class="fas fa-users"></i> Customers
                </a>
                <a href="revenue.php">
                    <i class="fas fa-chart-line"></i> Revenue
                </a>
                <a href="../logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </aside>

        <main class="admin-main">
            <header class="admin-header">
                <h1>Manage Products</h1>
                <button class="btn btn-primary" onclick="showAddForm()">Add New Product</button>
            </header>

            <?php if ($success_message): ?>
                <div class="message message-success">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="message message-error">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <!-- Add/Edit Product Form -->
            <div id="productForm" class="admin-form" style="display: none;">
                <h2 id="formTitle">Add New Product</h2>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="productId" value="">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Product Name:</label>
                            <input type="text" id="name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="category_id">Category:</label>
                            <select id="category_id" name="category_id" required>
                                <?php while ($category = mysqli_fetch_assoc($categories)): ?>
                                    <option value="<?php echo $category['id']; ?>">
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" required></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="price">Price per kg (₹):</label>
                            <input type="number" id="price" name="price" step="0.01" min="0" required>
                        </div>

                        <div class="form-group">
                            <label for="stock_kg">Stock (kg):</label>
                            <input type="number" id="stock_kg" name="stock_kg" step="0.1" min="0" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="image">Product Image:</label>
                        <input type="file" id="image" name="image" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-primary">Save Product</button>
                    <button type="button" class="btn" onclick="hideForm()">Cancel</button>
                </form>
            </div>

            <!-- Products Table -->
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price/kg</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($product = mysqli_fetch_assoc($products)): ?>
                        <tr>
                            <td>
                                <?php if ($product['image_url']): ?>
                                    <img src="../<?php echo $product['image_url']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" width="50">
                                <?php else: ?>
                                    <span>No image</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                            <td>₹<?php echo number_format($product['price'], 2); ?></td>
                            <td><?php echo $product['stock_kg']; ?> kg</td>
                            <td>
                                <button class="btn btn-small" onclick="editProduct(<?php echo htmlspecialchars(json_encode($product)); ?>)">
                                    Edit
                                </button>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                    <button type="submit" class="btn btn-small" onclick="return confirm('Are you sure you want to delete this product?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </main>
    </div>

    <script>
        function showAddForm() {
            document.getElementById('formTitle').textContent = 'Add New Product';
            document.getElementById('formAction').value = 'add';
            document.getElementById('productId').value = '';
            document.getElementById('productForm').style.display = 'block';
            // Reset form
            document.getElementById('name').value = '';
            document.getElementById('description').value = '';
            document.getElementById('price').value = '';
            document.getElementById('stock_kg').value = '';
        }

        function editProduct(product) {
            document.getElementById('formTitle').textContent = 'Edit Product';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('productId').value = product.id;
            document.getElementById('name').value = product.name;
            document.getElementById('category_id').value = product.category_id;
            document.getElementById('description').value = product.description;
            document.getElementById('price').value = product.price;
            document.getElementById('stock_kg').value = product.stock_kg;
            document.getElementById('productForm').style.display = 'block';
        }

        function hideForm() {
            document.getElementById('productForm').style.display = 'none';
        }
    </script>
</body>
</html>