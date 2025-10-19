<?php
require_once 'includes/header.php';
?>

<div class="about-container">
    <div class="about-hero">
        <h1>About HomelyStores</h1>
        <p>Fresh Baked Goodness, Delivered with Love</p>
    </div>

    <div class="about-content">
        <section class="about-section">
            <div class="about-text">
                <h2>Our Story</h2>
                <p>Welcome to HomelyStores! We are passionate about bringing you the finest homemade baked goods, crafted with love and the highest quality ingredients. What started as a small home kitchen has grown into a trusted name for delicious cakes, cookies, and pastries.</p>
                <p>Every product we create is made fresh daily, ensuring that you receive only the best. From birthdays to weddings, from everyday treats to special celebrations, we're here to make your moments sweeter.</p>
            </div>
            <div class="about-image">
                <img src="assets/images/bakery-display.jpg" alt="Our Bakery" class="feature-img">
            </div>
        </section>

        <section class="owner-section">
            <h2>Meet the Owner</h2>
            <div class="owner-card">
                <div class="owner-image">
                    <img src="assets/images/alen-instapic.jpg" alt="Alen Kuriakose - Owner">
                </div>
                <div class="owner-info">
                    <h3>Alen Kuriakose</h3>
                    <p class="owner-title">Founder & Head Baker</p>
                    <p class="owner-bio">
                        With a passion for baking that started in childhood, Alen Kuriakose founded HomelyStores with a simple mission: to bring joy to people's lives through delicious, homemade baked goods. 
                    </p>
                    <p class="owner-bio">
                        "Every cake, every cookie, every pastry is made with the same love and care I would put into baking for my own family. That's the HomelyStores promise."
                    </p>
                    <p class="owner-quote">- Alen Kuriakose</p>
                </div>
            </div>
        </section>

        <section class="values-section">
            <h2>Our Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Made with Love</h3>
                    <p>Every product is crafted with passion and dedication to quality.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Fresh Ingredients</h3>
                    <p>We use only the finest, freshest ingredients in all our products.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Baked Daily</h3>
                    <p>Everything is baked fresh every day to ensure maximum quality.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3>Fast Delivery</h3>
                    <p>Quick and reliable delivery to bring freshness to your doorstep.</p>
                </div>
            </div>
        </section>

        <section class="story-section">
            <h2>Why Choose Us?</h2>
            <div class="story-content">
                <div class="story-item">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <h4>Quality Guaranteed</h4>
                        <p>We maintain the highest standards of quality in every product we create.</p>
                    </div>
                </div>
                <div class="story-item">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <h4>Custom Orders Welcome</h4>
                        <p>Have a special request? We love creating custom cakes and treats for your unique occasions.</p>
                    </div>
                </div>
                <div class="story-item">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <h4>Affordable Pricing</h4>
                        <p>Premium quality doesn't have to come with a premium price tag.</p>
                    </div>
                </div>
                <div class="story-item">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <h4>Customer Satisfaction</h4>
                        <p>Your happiness is our success. We're committed to making your experience delightful.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<style>
.about-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem 1rem;
}

.about-hero {
    text-align: center;
    padding: 3rem 1rem;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    border-radius: 12px;
    margin-bottom: 3rem;
}

.about-hero h1 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.about-hero p {
    font-size: 1.2rem;
    opacity: 0.95;
}

.about-content {
    background: white;
    border-radius: 12px;
    padding: 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.about-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    margin-bottom: 4rem;
    align-items: center;
}

.about-text h2 {
    color: var(--primary-color);
    margin-bottom: 1.5rem;
    font-size: 2rem;
}

.about-text p {
    line-height: 1.8;
    color: var(--text-color);
    margin-bottom: 1rem;
}

.about-image img {
    width: 100%;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.owner-section {
    margin-bottom: 4rem;
}

.owner-section h2 {
    text-align: center;
    color: var(--primary-color);
    margin-bottom: 2rem;
    font-size: 2rem;
}

.owner-card {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 3rem;
    align-items: center;
    background: linear-gradient(135deg, #fff8f0, #ffffff);
    padding: 2rem;
    border-radius: 12px;
    border: 2px solid var(--border-color);
}

.owner-image {
    text-align: center;
}

.owner-image img {
    width: 100%;
    max-width: 300px;
    height: 300px;
    object-fit: cover;
    border-radius: 50%;
    border: 5px solid var(--primary-color);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.owner-info h3 {
    color: var(--primary-color);
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.owner-title {
    color: var(--secondary-color);
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
}

.owner-bio {
    line-height: 1.8;
    color: var(--text-color);
    margin-bottom: 1rem;
}

.owner-quote {
    font-style: italic;
    color: var(--primary-color);
    font-weight: 600;
    margin-top: 1.5rem;
}

.values-section {
    margin-bottom: 4rem;
}

.values-section h2 {
    text-align: center;
    color: var(--primary-color);
    margin-bottom: 2rem;
    font-size: 2rem;
}

.values-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}

.value-card {
    text-align: center;
    padding: 2rem;
    background: white;
    border-radius: 12px;
    border: 2px solid var(--border-color);
    transition: all 0.3s;
}

.value-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    border-color: var(--primary-color);
}

.value-icon {
    font-size: 3rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.value-card h3 {
    color: var(--primary-color);
    margin-bottom: 0.5rem;
    font-size: 1.3rem;
}

.value-card p {
    color: var(--text-color);
    line-height: 1.6;
}

.story-section h2 {
    text-align: center;
    color: var(--primary-color);
    margin-bottom: 2rem;
    font-size: 2rem;
}

.story-content {
    display: grid;
    gap: 1.5rem;
}

.story-item {
    display: flex;
    gap: 1.5rem;
    padding: 1.5rem;
    background: #fff8f0;
    border-radius: 8px;
    border-left: 4px solid var(--primary-color);
}

.story-item i {
    color: var(--primary-color);
    font-size: 1.5rem;
    flex-shrink: 0;
}

.story-item h4 {
    color: var(--primary-color);
    margin-bottom: 0.5rem;
    font-size: 1.2rem;
}

.story-item p {
    color: var(--text-color);
    line-height: 1.6;
}

@media (max-width: 768px) {
    .about-section,
    .owner-card {
        grid-template-columns: 1fr;
    }
    
    .about-hero h1 {
        font-size: 2rem;
    }
    
    .owner-image img {
        max-width: 250px;
        height: 250px;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
