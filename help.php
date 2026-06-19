<?php
$pageTitle = 'How You Can Help';
$pageDescription = 'Discover practical ways to reduce plastic pollution through volunteering, donations, lifestyle changes, and personal pledges.';
require_once __DIR__ . '/includes/header.php';
?>

<header class="page-header">
    <div class="container">
        <h1>How You Can Help</h1>
        <p>Every action counts. Here are practical ways you can contribute to reducing plastic pollution.</p>
    </div>
</header>

<section class="content-block">
    <div class="container">
        <div class="card-grid" style="margin-bottom:3rem;">
            <div class="card">
                <div class="card-icon"><i class="fas fa-hands-helping" aria-hidden="true"></i></div>
                <h3>Volunteer</h3>
                <p>Join our cleanup drives, awareness workshops, and campus events. No experience needed — just enthusiasm and commitment.</p>
                <a href="contact.php" class="btn btn-outline btn-sm" style="margin-top:1rem;">Get Involved</a>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fas fa-donate" aria-hidden="true"></i></div>
                <h3>Donate</h3>
                <p>Financial contributions fund cleanup equipment, recycling bins, educational materials, and community outreach programs.</p>
                <?php if (isLoggedIn()): ?>
                    <a href="dashboard.php" class="btn btn-outline btn-sm" style="margin-top:1rem;">Donate Now</a>
                <?php else: ?>
                    <button class="btn btn-outline btn-sm" style="margin-top:1rem;" onclick="document.getElementById('signup-modal').hidden=false">Sign Up to Donate</button>
                <?php endif; ?>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fas fa-leaf" aria-hidden="true"></i></div>
                <h3>Lifestyle Changes</h3>
                <p>Simple daily choices like carrying reusable bags, refusing straws, and choosing products with minimal packaging make a real difference.</p>
            </div>
        </div>

        <h2>Lifestyle Tips</h2>
        <ul>
            <li><strong>Bring your own bag:</strong> Carry a reusable shopping bag to avoid single-use plastic bags.</li>
            <li><strong>Use a reusable water bottle:</strong> One bottle can replace hundreds of disposable plastic bottles per year.</li>
            <li><strong>Say no to straws:</strong> Skip the straw or use a reusable metal or bamboo alternative.</li>
            <li><strong>Buy in bulk:</strong> Choose products with less packaging and buy refillable containers where possible.</li>
            <li><strong>Proper recycling:</strong> Learn your local recycling rules and sort waste correctly.</li>
            <li><strong>Support sustainable brands:</strong> Choose companies committed to reducing plastic in their products and packaging.</li>
        </ul>

        <!-- Pledge System -->
        <div class="pledge-box">
            <h2><i class="fas fa-hand-sparkles" aria-hidden="true"></i> Make Your Pledge</h2>
            <p style="color:var(--text-light);margin-bottom:1rem;">Commit to one action today and join our community of changemakers.</p>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.5rem;">
                <span><strong id="pledge-total">856</strong> pledges made</span>
                <span style="color:var(--text-light);font-size:0.9rem;">Goal: 1,000</span>
            </div>
            <div class="pledge-progress" role="progressbar" aria-valuenow="856" aria-valuemin="0" aria-valuemax="1000" aria-label="Pledge progress">
                <div class="pledge-progress-bar" id="pledge-progress-bar" style="width:85.6%;"></div>
            </div>

            <form id="pledge-form" novalidate>
                <div class="form-row">
                    <div class="form-group">
                        <label for="pledge-name">Full Name <span aria-hidden="true">*</span></label>
                        <input type="text" id="pledge-name" name="name" required minlength="2" autocomplete="name">
                    </div>
                    <div class="form-group">
                        <label for="pledge-email">Email Address <span aria-hidden="true">*</span></label>
                        <input type="email" id="pledge-email" name="email" required autocomplete="email">
                    </div>
                </div>
                <div class="pledge-options" role="group" aria-label="Pledge options">
                    <label class="pledge-option">
                        <input type="radio" name="pledge" value="Use a reusable water bottle daily">
                        Use a reusable water bottle daily
                    </label>
                    <label class="pledge-option">
                        <input type="radio" name="pledge" value="Refuse single-use plastic bags">
                        Refuse single-use plastic bags
                    </label>
                    <label class="pledge-option">
                        <input type="radio" name="pledge" value="Participate in a cleanup drive">
                        Participate in a cleanup drive
                    </label>
                    <label class="pledge-option">
                        <input type="radio" name="pledge" value="Educate 5 people about plastic pollution">
                        Educate 5 people about plastic pollution
                    </label>
                    <label class="pledge-option">
                        <input type="radio" name="pledge" value="Switch to plastic-free personal care products">
                        Switch to plastic-free personal care products
                    </label>
                </div>
                <div id="pledge-feedback" class="form-feedback" role="alert" aria-live="polite"></div>
                <button type="submit" class="btn btn-primary" id="pledge-submit-btn"><i class="fas fa-check" aria-hidden="true"></i> Submit My Pledge</button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
