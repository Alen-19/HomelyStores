<?php
require_once 'auth_check.php';

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
            $name = trim($_POST['name']);
            $description = trim($_POST['description']);

            if (empty($name)) {
                $error_message = "Category name is required";
            } else {
                if ($_POST['action'] === 'add') {
                    $stmt = mysqli_prepare($conn, "INSERT INTO categories (name, description) VALUES (?, ?)");
                    mysqli_stmt_bind_param($stmt, "ss", $name, $description);
                } else {
                    $id = $_POST['id'];
                    $stmt = mysqli_prepare($conn, "UPDATE categories SET name=?, description=? WHERE id=?");
                    mysqli_stmt_bind_param($stmt, "ssi", $name, $description, $id);
                }

                if (mysqli_stmt_execute($stmt)) {
                    $success_message = "Category " . ($_POST['action'] === 'add' ? "added" : "updated") . " successfully";
                } else {
                    $error_message = "Error: " . mysqli_error($conn);
                }
            }
        } elseif ($_POST['action'] === 'delete' && isset($_POST['id'])) {
            $id = $_POST['id'];
            // Check if category has products
            $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM products WHERE category_id = $id");
            $count = mysqli_fetch_assoc($result)['count'];

            if ($count > 0) {
                $error_message = "Cannot delete category: it contains products";
            } else {
                if (mysqli_query($conn, "DELETE FROM categories WHERE id = $id")) {
                    $success_message = "Category deleted successfully";
                } else {
                    $error_message = "Error deleting category";
                }
            }
        }
    }
}

// Get all categories
$categories = mysqli_query($conn, "SELECT c.*, COUNT(p.id) as product_count 
                                 FROM categories c 
                                 LEFT JOIN products p ON c.id = p.category_id 
                                 GROUP BY c.id 
                                 ORDER BY c.name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - HomelyStores</title>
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
                <a href="products.php">
                    <i class="fas fa-cookie"></i> Products
                </a>
                <a href="categories.php" class="active">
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
                <h1>Manage Categories</h1>
                <button class="btn btn-primary" onclick="showAddForm()">Add New Category</button>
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

            <!-- Add/Edit Category Form -->
            <div id="categoryForm" class="admin-form" style="display: none;">
                <h2 id="formTitle">Add New Category</h2>
                <form method="POST">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="categoryId" value="">

                    <div class="form-group">
                        <label for="name">Category Name:</label>
                        <input type="text" id="name" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description:</label>
                        <textarea id="description" name="description"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Save Category</button>
                    <button type="button" class="btn" onclick="hideForm()">Cancel</button>
                </form>
            </div>

            <!-- Categories Table -->
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Products</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($category = mysqli_fetch_assoc($categories)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($category['name']); ?></td>
                            <td><?php echo htmlspecialchars($category['description']); ?></td>
                            <td><?php echo $category['product_count']; ?></td>
                            <td>
                                <button class="btn btn-small" onclick="editCategory(<?php echo htmlspecialchars(json_encode($category)); ?>)">
                                    Edit
                                </button>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                                    <button type="submit" class="btn btn-small" onclick="return confirm('Are you sure you want to delete this category?')">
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
            document.getElementById('formTitle').textContent = 'Add New Category';
            document.getElementById('formAction').value = 'add';
            document.getElementById('categoryId').value = '';
            document.getElementById('categoryForm').style.display = 'block';
            // Reset form
            document.getElementById('name').value = '';
            document.getElementById('description').value = '';
        }

        function editCategory(category) {
            document.getElementById('formTitle').textContent = 'Edit Category';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('categoryId').value = category.id;
            document.getElementById('name').value = category.name;
            document.getElementById('description').value = category.description;
            document.getElementById('categoryForm').style.display = 'block';
        }

        function hideForm() {
            document.getElementById('categoryForm').style.display = 'none';
        }
    </script>
</body>
</html>