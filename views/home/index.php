<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="hero">
    <div class="hero-content">
        <h1>Fresh Baked Goodness</h1>
        <p>Delicious homemade cakes, cookies, and pastries delivered to your doorstep</p>
        <a href="products.php" class="btn btn-primary">Browse Products</a>
    </div>
</section>

<section class="featured-categories">
    <h2>Our Categories</h2>
    <div class="category-grid">
        <?php foreach ($categories as $category): ?>
            <a href="products.php?category=<?php echo $category['id']; ?>" class="category-card">
                <div class="category-icon">
                    <i class="fas fa-cookie"></i>
                </div>
                <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                <p><?php echo htmlspecialchars($category['description']); ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="featured-products">
    <h2>Featured Products</h2>
    <div class="product-grid">
        <?php foreach ($featuredProducts as $product): ?>
            <div class="product-card">
                <?php if ($product['image_url']): ?>
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         class="product-image">
                <?php else: ?>
                    <div class="product-image-placeholder">
                        <i class="fas fa-cookie"></i>
                    </div>
                <?php endif; ?>

                <div class="product-info">
                    <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></p>
                    <p class="product-price">₹<?php echo number_format($product['price'], 2); ?> per kg</p>
                    
                    <?php if (isLoggedIn() && !isAdmin()): ?>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">
                            Order Now
                        </a>
                    <?php elseif (!isLoggedIn()): ?>
                        <a href="login.php" class="btn btn-primary">Login to Order</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="view-all">
        <a href="products.php" class="btn btn-primary">View All Products</a>
    </div>
</section>

<section class="features">
    <div class="feature">
        <div class="feature-icon">
            <i class="fas fa-cookie-bite"></i>
        </div>
        <h3>Fresh Baked Daily</h3>
        <p>All our products are freshly baked every day using the finest ingredients</p>
    </div>
    <div class="feature">
        <div class="feature-icon">
            <i class="fas fa-truck"></i>
        </div>
        <h3>Fast Delivery</h3>
        <p>We ensure quick delivery to maintain the freshness of our products</p>
    </div>
    <div class="feature">
        <div class="feature-icon">
            <i class="fas fa-star"></i>
        </div>
        <h3>Quality Assured</h3>
        <p>We maintain the highest standards of quality in all our products</p>
    </div>
</section>

<style>
.hero {
    background: linear-gradient(rgba(92, 51, 23, 0.7), rgba(92, 51, 23, 0.7)), url('assets/images/hero-background.jpg');
    background-size: cover;
    background-position: bottom;
    background-attachment: fixed;
    color: white;
    text-align: center;
    padding: 6rem 2rem;
    margin: -2rem -1rem 2rem;
}

.hero-content {
    max-width: 800px;
    margin: 0 auto;
}

.hero h1 {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.hero p {
    font-size: 1.2rem;
    margin-bottom: 2rem;
}

.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin: 2rem 0;
}

.category-card {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    text-align: center;
    text-decoration: none;
    color: var(--text-color);
    transition: transform 0.3s;
}

.category-card:hover {
    transform: translateY(-5px);
}

.category-icon {
    font-size: 3rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin: 4rem 0;
    text-align: center;
}

.feature {
    padding: 2rem;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.feature-icon {
    font-size: 2.5rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.featured-categories,
.featured-products {
    margin: 4rem 0;
}

.featured-categories h2,
.featured-products h2 {
    text-align: center;
    color: var(--primary-color);
    margin-bottom: 2rem;
}

.view-all {
    text-align: center;
    margin-top: 2rem;
}

@media (max-width: 768px) {
    .hero {
        padding: 4rem 1rem;
    }

    .hero h1 {
        font-size: 2rem;
    }

    .hero p {
        font-size: 1rem;
    }

    .category-grid,
    .features {
        grid-template-columns: 1fr;
    }
}
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>