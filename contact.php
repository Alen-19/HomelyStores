<?php
require_once 'includes/header.php';
?>

<div class="contact-container">
    <div class="contact-hero">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you!</p>
    </div>

    <div class="contact-content">
        <div class="contact-info-section">
            <div class="contact-info-card">
                <div class="info-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="info-details">
                    <h3>Visit Us</h3>
                    <p>Kerala, India</p>
                </div>
            </div>

            <div class="contact-info-card">
                <div class="info-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <div class="info-details">
                    <h3>Call Us</h3>
                    <p><a href="tel:+918921169877">+91 8921169877</a></p>
                </div>
            </div>

            <div class="contact-info-card">
                <div class="info-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="info-details">
                    <h3>Email Us</h3>
                    <p><a href="mailto:alenkuriakose29@gmail.com">alenkuriakose29@gmail.com</a></p>
                </div>
            </div>

            <div class="contact-info-card">
                <div class="info-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="info-details">
                    <h3>Working Hours</h3>
                    <p>Monday - Saturday: 9:00 AM - 8:00 PM</p>
                    <p>Sunday: 10:00 AM - 6:00 PM</p>
                </div>
            </div>
        </div>

        <div class="owner-contact-section">
            <h2>Meet Our Founder</h2>
            <div class="owner-contact-card">
                <div class="owner-contact-image">
                    <img src="assets/images/alen-instapic.jpg" alt="Alen Kuriakose">
                </div>
                <div class="owner-contact-info">
                    <h3>Alen Kuriakose</h3>
                    <p class="owner-contact-title">Founder & Head Baker</p>
                    <p class="owner-contact-bio">
                        Feel free to reach out directly for custom orders, special requests, or just to say hello! 
                        I personally oversee every order to ensure you get the best quality products.
                    </p>
                    <div class="owner-contact-details">
                        <p><i class="fas fa-envelope"></i> alenkuriakose29@gmail.com</p>
                        <p><i class="fas fa-phone"></i> +91 8921169877</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.contact-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem 1rem;
}

.contact-hero {
    text-align: center;
    padding: 3rem 1rem;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    border-radius: 12px;
    margin-bottom: 3rem;
}

.contact-hero h1 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.contact-hero p {
    font-size: 1.2rem;
    opacity: 0.95;
}

.contact-content {
    display: grid;
    gap: 3rem;
}

.contact-info-section {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.contact-info-card {
    background: white;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    border: 2px solid var(--border-color);
    transition: all 0.3s;
    min-height: 180px;
}

.contact-info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    border-color: var(--primary-color);
}

.info-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-size: 1.5rem;
    flex-shrink: 0;
    margin-bottom: 1rem;
}

.info-details {
    width: 100%;
}

.info-details h3 {
    color: var(--primary-color);
    margin-bottom: 0.5rem;
    font-size: 1.2rem;
}

.info-details p {
    color: var(--text-color);
    line-height: 1.6;
    word-break: break-word;
}

.info-details a {
    color: var(--primary-color);
    text-decoration: none;
    transition: color 0.3s;
}

.info-details a:hover {
    color: var(--secondary-color);
    text-decoration: underline;
}

.owner-contact-section {
    margin-top: 2rem;
}

.owner-contact-section h2 {
    text-align: center;
    color: var(--primary-color);
    margin-bottom: 2rem;
    font-size: 2rem;
}

.owner-contact-card {
    background: linear-gradient(135deg, #fff8f0, #ffffff);
    padding: 3rem;
    border-radius: 12px;
    display: grid;
    grid-template-columns: 200px 1fr;
    gap: 3rem;
    align-items: center;
    border: 2px solid var(--border-color);
}

.owner-contact-image img {
    width: 200px;
    height: 200px;
    object-fit: cover;
    border-radius: 50%;
    border: 4px solid var(--primary-color);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.owner-contact-info h3 {
    color: var(--primary-color);
    font-size: 1.8rem;
    margin-bottom: 0.5rem;
}

.owner-contact-title {
    color: var(--secondary-color);
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 1rem;
}

.owner-contact-bio {
    color: var(--text-color);
    line-height: 1.8;
    margin-bottom: 1.5rem;
}

.owner-contact-details {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.owner-contact-details p {
    color: var(--primary-color);
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.owner-contact-details i {
    width: 20px;
}

@media (max-width: 768px) {
    .contact-hero h1 {
        font-size: 2rem;
    }
    
    .owner-contact-card {
        grid-template-columns: 1fr;
        text-align: center;
        padding: 2rem;
    }
    
    .owner-contact-image img {
        margin: 0 auto;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
