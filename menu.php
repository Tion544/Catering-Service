<?php
// menu.php
require_once __DIR__ . '/includes/header.php';

try {
    $stmt = $pdo->query("SELECT * FROM menu_items WHERE is_available = 1 ORDER BY category_id ASC");
    $all_items = $stmt->fetchAll();
} catch (PDOException $e) {
    $all_items = [];
}
?>

<section class="section-padding">
    <h2 class="section-title">Our Full Menu</h2>

    <div class="cards-grid">
        <?php if (!empty($all_items)): ?>
            <?php foreach ($all_items as $item): ?>
                <div class="glass-card menu-card">
                    <img src="assets/images/<?= htmlspecialchars($item['image']) ?>" 
                         alt="<?= htmlspecialchars($item['name']) ?>" 
                         class="menu-card-img">
                    
                    <h3 class="menu-card-title"><?= htmlspecialchars($item['name']) ?></h3>
                    <p class="menu-card-desc"><?= htmlspecialchars($item['description']) ?></p>
                    
                    <div class="menu-card-footer">
                        <span class="price-tag"><?= format_currency($item['price']) ?></span>
                        <a href="order-food.php?item_id=<?= $item['item_id'] ?>" class="btn-primary btn-sm">Order Food</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No menu items available at this time.</p>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>