<?php
$pageTitle = 'Contact Us';
$pageDescription = 'Get in touch with PlasticPollutions at Pentecost University. Send us your questions, suggestions, or partnership inquiries.';
require_once __DIR__ . '/includes/header.php';

$puLat = 5.6101;
$puLng = -0.2813;
$puAddress = 'Pentecost University, Sowutuom, Accra, Ghana';
?>

<header class="page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Have questions or want to get involved? We'd love to hear from you.</p>
    </div>
</header>

<section class="content-block">
    <div class="container">
        <div class="contact-grid">
            <div>
                <h2>Get In Touch</h2>
                <p>Whether you want to volunteer, partner with us, or simply learn more about our work, our team is here to help.</p>

                <div class="contact-details">
                    <div class="contact-detail-item">
                        <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                        <div>
                            <strong>Address</strong><br>
                            <?= sanitize($puAddress) ?>
                        </div>
                    </div>
                    <div class="contact-detail-item">
                        <i class="fas fa-envelope" aria-hidden="true"></i>
                        <div>
                            <strong>Email</strong><br>
                            info@plasticpollutions.pu.edu.gh
                        </div>
                    </div>
                    <div class="contact-detail-item">
                        <i class="fas fa-phone" aria-hidden="true"></i>
                        <div>
                            <strong>Phone</strong><br>
                            +233 30 000 0000
                        </div>
                    </div>
                </div>

                <div class="social-links" aria-label="Social media">
                    <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>

                <!-- Live Map -->
                <div class="map-section">
                    <h3><i class="fas fa-map" aria-hidden="true"></i> Find Us</h3>
                    <p class="map-desc">PlasticPollutions is based at Pentecost University, Sowutuom.</p>
                    <div class="map-container" aria-label="Map showing PlasticPollutions location">
                        <iframe
                            title="PlasticPollutions location at Pentecost University"
                            src="https://www.openstreetmap.org/export/embed.html?bbox=<?= $puLng - 0.012 ?>%2C<?= $puLat - 0.008 ?>%2C<?= $puLng + 0.012 ?>%2C<?= $puLat + 0.008 ?>&layer=mapnik&marker=<?= $puLat ?>%2C<?= $puLng ?>"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    <div class="map-actions">
                        <button type="button" class="btn btn-accent" id="get-directions-btn">
                            <i class="fas fa-location-arrow" aria-hidden="true"></i> Get Directions from My Location
                        </button>
                        <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($puAddress) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-outline btn-sm">
                            <i class="fas fa-external-link-alt" aria-hidden="true"></i> Open in Google Maps
                        </a>
                    </div>
                    <p id="map-status" class="map-status" role="status" aria-live="polite"></p>
                </div>
            </div>

            <div class="card contact-form-card">
                <h2>Send a Message</h2>
                <form id="contact-form" novalidate>
                    <div class="form-group">
                        <label for="contact-name">Your Name <span aria-hidden="true">*</span></label>
                        <input type="text" id="contact-name" name="name" required minlength="2" autocomplete="name" aria-required="true">
                    </div>
                    <div class="form-group">
                        <label for="contact-email">Email Address <span aria-hidden="true">*</span></label>
                        <input type="email" id="contact-email" name="email" required autocomplete="email" aria-required="true">
                    </div>
                    <div class="form-group">
                        <label for="contact-subject">Subject <span aria-hidden="true">*</span></label>
                        <input type="text" id="contact-subject" name="subject" required aria-required="true">
                    </div>
                    <div class="form-group">
                        <label for="contact-message">Message <span aria-hidden="true">*</span></label>
                        <textarea id="contact-message" name="message" rows="5" required minlength="10" aria-required="true" placeholder="Your message (minimum 10 characters)..."></textarea>
                    </div>
                    <div id="contact-feedback" class="form-feedback" role="alert" aria-live="polite"></div>
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane" aria-hidden="true"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php
$extraScripts = '<script>document.addEventListener("DOMContentLoaded", () => { initContactForm(); initContactMap(); });</script>';
require_once __DIR__ . '/includes/footer.php';
?>
