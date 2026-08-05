<?php
// admin/menu-management.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

// Add new menu item with image upload support
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_item'])) {
    $name        = sanitize_input($_POST['name']);
    $category_id = (int)$_POST['category_id'];
    $price       = (float)$_POST['price'];
    $desc        = sanitize_input($_POST['description']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    // Default fallback image
    $image_filename = 'jollof.jpg'; 

    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp   = $_FILES['image']['tmp_name'];
        $file_name  = $_FILES['image']['name'];
        $file_ext   = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        $allowed_exts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (in_array($file_ext, $allowed_exts)) {
            // Generate a unique filename to prevent overwriting existing images
            $new_filename = time() . '_' . uniqid() . '.' . $file_ext;
            $upload_path  = __DIR__ . '/../assets/images/' . $new_filename;

            // Move the file from temp folder to assets/images/
            if (move_uploaded_file($file_tmp, $upload_path)) {
                $image_filename = $new_filename;
            } else {
                set_flash_message('danger', 'Failed to upload image. Using default image instead.');
            }
        } else {
            set_flash_message('danger', 'Invalid file type. Only JPG, PNG, WEBP, and GIF allowed.');
        }
    }

    if (!empty($name) && $price > 0) {
        $stmt = $pdo->prepare("INSERT INTO menu_items (category_id, name, description, price, image, is_featured, is_available) VALUES (:cat, :name, :desc, :price, :img, :feat, 1)");
        $stmt->execute([
            'cat'   => $category_id,
            'name'  => $name,
            'desc'  => $desc,
            'price' => $price,
            'img'   => $image_filename,
            'feat'  => $is_featured
        ]);
        set_flash_message('success', "New dish '$name' added successfully!");
    } else {
        set_flash_message('danger', 'Please provide a valid name and price.');
    }
    header("Location: menu-management.php");
    exit();
}

// Toggle availability
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_available'])) {
    $item_id = (int)$_POST['item_id'];
    $stmt = $pdo->prepare("UPDATE menu_items SET is_available = IF(is_available = 1, 0, 1) WHERE item_id = :id");
    $stmt->execute(['id' => $item_id]);
    set_flash_message('success', 'Availability updated.');
    header("Location: menu-management.php");
    exit();
}

// Delete item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_item'])) {
    $item_id = (int)$_POST['item_id'];
    $stmt = $pdo->prepare("DELETE FROM menu_items WHERE item_id = :id");
    $stmt->execute(['id' => $item_id]);
    set_flash_message('success', "Menu item deleted.");
    header("Location: menu-management.php");
    exit();
}

try {
    // Fixed: Changed c.name to c.category_name to match your exact database structure
    $stmt = $pdo->query("SELECT m.*, c.category_name FROM menu_items m LEFT JOIN categories c ON m.category_id = c.category_id ORDER BY m.item_id DESC");
    $menu_items = $stmt->fetchAll();
    
    $categories = $pdo->query("SELECT * FROM categories")->fetchAll();
} catch (PDOException $e) {
    $menu_items = [];
    $categories = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Management - Adehye Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="dashboard-wrapper">
    <aside class="sidebar" id="adminPageSidebar">
        <div style="display:flex; align-items:center; gap:0.65rem; margin-bottom:0.5rem;">
            <img src="../assets/images/logo.png" alt="Adehye Catering Logo" style="height:38px;">
            <h2 style="margin:0;">Adehye Admin</h2>
        </div>
        <p>Role: <?= htmlspecialchars(ucwords(str_replace('_', ' ', $_SESSION['user_role']))) ?></p>
        <hr style="border-color: rgba(255,255,255,0.2); margin: 1rem 0;">
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
            <li><a href="menu-management.php" class="active"><i class="fa-solid fa-utensils"></i> Menu Items</a></li>
            <li><a href="orders-management.php"><i class="fa-solid fa-receipt"></i> Food Orders</a></li>
            <li><a href="bookings-management.php"><i class="fa-solid fa-calendar-check"></i> Catering Bookings</a></li>
            <li><a href="enquiries-management.php"><i class="fa-solid fa-envelope"></i> Enquiries</a></li>
            <li><a href="users-management.php"><i class="fa-solid fa-users"></i> Staff Users</a></li>
            <li><a href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i> View Website</a></li>
            <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dashboard-content">
        <button type="button" class="admin-page-toggle" id="adminPageToggle" aria-label="Toggle menu"><i class="fa-solid fa-bars"></i></button>
        <?php display_flash_message(); ?>
        <h2>Menu Management</h2>
        <br>

        <!-- Add Dish Form -->
        <div class="glass-card" style="margin-bottom: 2rem;">
            <h3>Add New Dish</h3>
            <!-- Note enctype="multipart/form-data" for handling file uploads -->
            <form method="POST" enctype="multipart/form-data" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:1rem; margin-top:1rem;">
                <div>
                    <label>Dish Name</label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g. Red Red">
                </div>
                <div>
                    <label>Category</label>
                    <select name="category_id" class="form-control" required>
    <option value="">-- Select Category --</option>
    <?php foreach ($categories as $cat): ?>
        <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
    <?php endforeach; ?>
</select>
                </div>
                <div>
                    <label>Price (GHS)</label>
                    <input type="number" step="0.01" name="price" class="form-control" required placeholder="35.00">
                </div>
                <div>
                    <label>Description</label>
                    <input type="text" name="description" class="form-control" placeholder="Brief details...">
                </div>
                <div>
                    <label>Dish Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div style="display:flex; align-items:center; gap:0.5rem; margin-top:1.5rem;">
                    <input type="checkbox" name="is_featured" id="feat" value="1">
                    <label for="feat">Feature on Homepage</label>
                </div>
                <div style="grid-column: 1 / -1;">
                    <button type="submit" name="add_item" class="btn-primary">Add Dish</button>
                </div>
            </form>
        </div>

        <!-- Menu Table -->
        <div class="glass-card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:0.5rem;">
                <h3 style="margin:0;">Current Menu Items</h3>
                <div style="position:relative; min-width:220px;">
                    <i class="fa-solid fa-magnifying-glass" style="position:absolute; left:0.9rem; top:50%; transform:translateY(-50%); color:var(--text-muted, #8a765a); font-size:0.85rem;"></i>
                    <input type="text" id="menuSearchInput" class="form-control" placeholder="Search dishes..." style="padding-left:2.2rem;">
                </div>
            </div>
            <div class="table-responsive">
                <table class="glass-table" id="menuTable">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Featured</th>
                            <th>Available</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($menu_items as $item): ?>
                            <tr>
                                <td>
                                    <img src="../assets/images/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                </td>
                                <td>#<?= $item['item_id'] ?></td>
                                <td><?= htmlspecialchars($item['name']) ?></td>
                                <td><?= htmlspecialchars($item['category_name'] ?: 'General') ?></td>
                                <td><?= format_currency($item['price']) ?></td>
                                <td><?= $item['is_featured'] ? 'Yes' : 'No' ?></td>
                                <td>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="item_id" value="<?= $item['item_id'] ?>">
                                        <button type="submit" name="toggle_available" class="badge <?= $item['is_available'] ? 'badge-completed' : 'badge-cancelled' ?>" style="border:none; cursor:pointer;">
                                            <?= $item['is_available'] ? 'Available' : 'Hidden' ?>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <form method="POST" onsubmit="return confirm('Delete this menu item?');" style="display:inline;">
                                        <input type="hidden" name="item_id" value="<?= $item['item_id'] ?>">
                                        <button type="submit" name="delete_item" class="btn-primary" style="background:#c62828; padding:0.3rem 0.6rem; font-size:0.8rem;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script src="../assets/js/main.js"></script>
<script src="../assets/js/admin.js"></script>
<script>
    (function () {
        var input = document.getElementById('menuSearchInput');
        var table = document.getElementById('menuTable');
        if (!input || !table) return;
        input.addEventListener('input', function () {
            var q = input.value.trim().toLowerCase();
            table.querySelectorAll('tbody tr').forEach(function (row) {
                row.style.display = row.textContent.toLowerCase().indexOf(q) !== -1 ? '' : 'none';
            });
        });
    })();
</script>
</body>
</html>