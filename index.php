<?php
// index.php
require_once __DIR__ . '/includes/header.php';

try {
    $stmt = $pdo->query("SELECT * FROM menu_items WHERE is_featured = 1 AND is_available = 1 LIMIT 4");
    $featured_items = $stmt->fetchAll();
} catch (PDOException $e) {
    $featured_items = [];
}
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="glass-card hero-card hero-card-flex">
        <div class="hero-text">
            <h1 class="hero-title">Delicious Catering For Every Occasion</h1>
            <p class="hero-subtitle">
                Authentic Ghanaian cuisine, crafted with passion for your special events and daily orders.
            </p>
            <div class="hero-actions">
                <a href="menu.php" class="btn-primary">Explore Our Menu</a>
                <a href="book-catering.php" class="btn-primary btn-secondary">Book Catering</a>
            </div>
        </div>
        <div class="hero-carousel" id="heroCarousel">
            <img src="assets/images/jollof.JPEG1.png" alt="Jollof Rice" class="floating-carousel-img active">
            <!-- <img src="assets/images/jollof.JPEG2.png" alt="Waakye" class="floating-carousel-img"> -->
            <img src="assets/images/jollof.JPEG4.png" alt="Banku" class="floating-carousel-img">
            <img src="assets/images/jollof.JPEG5.png" alt="Kenkey" class="floating-carousel-img">
            <img src="assets/images/jollof.JPEG6.png" alt="Fufu" class="floating-carousel-img">
        </div>
    </div>
</section>

<!-- Today's Specials / Featured Meals -->
<section class="section-padding">
    <h2 class="section-title">Today's Specials</h2>
    
    <div class="cards-grid">
        <?php if (!empty($featured_items)): ?>
            <?php foreach ($featured_items as $item): ?>
                <div class="glass-card menu-card">
                    <img src="assets/images/<?= htmlspecialchars($item['image']) ?>" 
                         alt="<?= htmlspecialchars($item['name']) ?>" 
                         class="menu-card-img">
                    
                    <h3 class="menu-card-title"><?= htmlspecialchars($item['name']) ?></h3>
                    <p class="menu-card-desc"><?= htmlspecialchars($item['description']) ?></p>
                    
                    <div class="menu-card-footer">
                        <span class="price-tag"><?= format_currency($item['price']) ?></span>
                        <a href="order-food.php?item_id=<?= $item['item_id'] ?>" class="btn-primary btn-sm">Order Now</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center">No featured items found in database.</p>
        <?php endif; ?>
    </div>
</section>

<!-- Services Overview -->
<section class="section-padding">
    <div class="glass-card">
        <h2 class="section-title">Why Choose Adehye?</h2>
        <div class="features-grid">
            <div>
                <i class="fa-solid fa-utensils feature-icon"></i>
                <h4>Fresh Ingredients</h4>
                <p>Sourced daily from local farmers.</p>
            </div>
            <div>
                <i class="fa-solid fa-truck-fast feature-icon"></i>
                <h4>Fast Delivery</h4>
                <p>Hot & fresh right to your doorstep.</p>
            </div>
            <div>
                <i class="fa-solid fa-award feature-icon"></i>
                <h4>Expert Chefs</h4>
                <p>Master chefs in local & continentals.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>