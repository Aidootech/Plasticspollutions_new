    </main>

    <footer class="footer" role="contentinfo">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3><i class="fas fa-leaf" aria-hidden="true"></i> PlasticPollutions</h3>
                    <p>An environmental action group at Pentecost University dedicated to reducing plastic waste and protecting our oceans and wildlife.</p>
                    <div class="social-links" aria-label="Social media links">
                        <a href="https://pentvars.edu.gh/" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Twitter"><i class="fab fa-twitter" aria-hidden="true"></i></a>
                        <a href="https:pentvars.edu.gh/" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                        <a href="https://instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                        <a href="https://pentvars.edu.gh/" target="_blank" rel="noopener noreferrer" aria-label="Subscribe on YouTube"><i class="fab fa-youtube" aria-hidden="true"></i></a>
                        <a href="https://pentvars.edu.gh/" target="_blank" rel="noopener noreferrer" aria-label="Connect on LinkedIn"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="what-to-do.php">What to Do About Plastic</a></li>
                        <li><a href="strategy.php">Our Strategy</a></li>
                        <li><a href="campaigns.php">Campaigns</a></li>
                        <li><a href="help.php">How You Can Help</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Get Involved</h4>
                    <ul>
                        <li><a href="login.php">Member Login</a></li>
                        <li><a href="#" id="open-signup-footer">Sign Up</a></li>
                        <li><a href="what-to-do.php#donate">Make a Donation</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Site Stats</h4>
                    <div class="footer-stats">
                        <div class="footer-stat">
                            <i class="fas fa-users" aria-hidden="true"></i>
                            <span><strong id="footer-visitors"><?= number_format($visitorCount) ?></strong> Visitors</span>
                        </div>
                        <div class="footer-stat">
                            <i class="fas fa-hand-holding-heart" aria-hidden="true"></i>
                            <span><strong>GHS <?= number_format($totalDonations, 2) ?></strong> Raised</span>
                        </div>
                    </div>
                    <p class="footer-contact">
                        <i class="fas fa-map-marker-alt" aria-hidden="true"></i> Pentecost University, Accra, Ghana<br>
                        <i class="fas fa-envelope" aria-hidden="true"></i> info@plasticpollutions.pu.edu.gh
                    </p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> PlasticPollutions - Pentecost University. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Sign Up Modal -->
    <div id="signup-modal" class="modal" role="dialog" aria-labelledby="signup-title" aria-modal="true" hidden>
        <div class="modal-overlay" id="signup-overlay"></div>
        <div class="modal-content">
            <button class="modal-close" id="signup-close" aria-label="Close sign up form">&times;</button>
            <h2 id="signup-title"><i class="fas fa-user-plus" aria-hidden="true"></i> Sign Up Now</h2>
            <p class="modal-subtitle">Join PlasticPollutions and make a difference today!</p>
            <form id="signup-form" novalidate>
                <div class="form-row">
                    <div class="form-group">
                        <label for="signup-firstname">First Name <span aria-hidden="true">*</span></label>
                        <input type="text" id="signup-firstname" name="first_name" required minlength="2" autocomplete="given-name" aria-required="true">
                        <span class="field-error" id="error-firstname" role="alert"></span>
                    </div>
                    <div class="form-group">
                        <label for="signup-lastname">Last Name <span aria-hidden="true">*</span></label>
                        <input type="text" id="signup-lastname" name="last_name" required minlength="2" autocomplete="family-name" aria-required="true">
                        <span class="field-error" id="error-lastname" role="alert"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="signup-email">Email Address <span aria-hidden="true">*</span></label>
                    <input type="email" id="signup-email" name="email" required autocomplete="email" aria-required="true">
                    <span class="field-error" id="error-email" role="alert"></span>
                </div>
                <div class="form-group">
                    <label for="signup-password">Password <span aria-hidden="true">*</span></label>
                    <div class="password-input-wrap">
                        <input type="password" id="signup-password" name="password" required minlength="8" autocomplete="new-password" aria-required="true" aria-describedby="password-hint">
                        <button type="button" class="password-toggle" data-target="signup-password" aria-label="Show password">
                            <i class="fas fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    <small id="password-hint">Min 8 characters, 1 uppercase, 1 number</small>
                    <span class="field-error" id="error-password" role="alert"></span>
                </div>
                <div class="form-group">
                    <label for="signup-confirm">Confirm Password <span aria-hidden="true">*</span></label>
                    <div class="password-input-wrap">
                        <input type="password" id="signup-confirm" name="confirm_password" required autocomplete="new-password" aria-required="true">
                        <button type="button" class="password-toggle" data-target="signup-confirm" aria-label="Show password">
                            <i class="fas fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    <span class="field-error" id="error-confirm" role="alert"></span>
                </div>
                <div id="signup-feedback" class="form-feedback" role="alert" aria-live="polite"></div>
                <button type="submit" class="btn btn-primary btn-block" id="signup-submit">
                    <i class="fas fa-user-plus" aria-hidden="true"></i> Create Account
                </button>
            </form>
        </div>
    </div>

    <!-- Sign-up Loading Splash -->
    <div id="signup-splash" class="signup-splash" hidden aria-live="polite" aria-busy="true">
        <div class="splash-content">
            <img src="Plastics.jpg" alt="PlasticPollutions" class="splash-logo" width="90" height="90">
            <h2 class="splash-title">Welcome to PlasticPollutions</h2>
            <p class="splash-status" id="splash-status">Creating your account...</p>
            <div class="splash-progress-track">
                <div class="splash-progress-bar" id="splash-progress-bar"></div>
            </div>
            <span class="splash-percent" id="splash-percent">0%</span>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <?php if (isset($extraScripts)): ?>
        <?= $extraScripts ?>
    <?php endif; ?>
</body>
</html>
