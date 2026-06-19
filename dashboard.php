<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/payment-config.php';
requireAuth();

$pageTitle = 'Dashboard';
$pageDescription = 'Manage your PlasticPollutions account, donations, and profile settings.';
require_once __DIR__ . '/includes/header.php';
?>

<section class="dashboard">
    <div class="container">
        <!-- Date, Time & Weather Widget -->
        <div class="dashboard-widget-row">
            <div class="dtw-widget">
                <div class="dtw-block">
                    <i class="fas fa-calendar-day" aria-hidden="true"></i>
                    <div>
                        <span class="dtw-label">Date</span>
                        <span class="dtw-value" id="widget-date">--</span>
                    </div>
                </div>
                <div class="dtw-block">
                    <i class="fas fa-clock" aria-hidden="true"></i>
                    <div>
                        <span class="dtw-label">Time</span>
                        <span class="dtw-value" id="widget-time">--:--</span>
                    </div>
                </div>
                <div class="dtw-block">
                    <i class="fas fa-cloud-sun" id="widget-weather-icon" aria-hidden="true"></i>
                    <div>
                        <span class="dtw-label">Weather · Accra</span>
                        <span class="dtw-value" id="widget-weather">Loading...</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="dashboard-header">
            <div class="dashboard-profile-header">
                <div class="profile-photo-wrap" id="profile-photo-wrap">
                    <img src="" alt="Your profile photo" id="dashboard-profile-photo" class="profile-photo-display" hidden>
                    <div class="profile-photo-placeholder" id="profile-photo-placeholder">
                        <i class="fas fa-user" aria-hidden="true"></i>
                    </div>
                </div>
                <div>
                    <h1>Welcome, <span id="display-name"><?= sanitize($_SESSION['user_name'] ?? 'Member') ?></span></h1>
                    <p style="color:var(--text-light);">Visitor ID: <span class="visitor-id-badge" id="display-visitor-id"><?= sanitize($_SESSION['visitor_id'] ?? '') ?></span></p>
                </div>
            </div>
        </div>

        <div class="dashboard-grid">
            <aside class="dashboard-sidebar">
                <nav aria-label="Dashboard navigation">
                    <ul class="sidebar-nav">
                        <li><a href="#" data-panel="overview" class="active"><i class="fas fa-home" aria-hidden="true"></i> Overview</a></li>
                        <li><a href="#" data-panel="profile"><i class="fas fa-user-edit" aria-hidden="true"></i> Edit Profile</a></li>
                        <li><a href="#" data-panel="donate"><i class="fas fa-hand-holding-heart" aria-hidden="true"></i> Make Donation</a></li>
                        <li><a href="#" data-panel="history"><i class="fas fa-history" aria-hidden="true"></i> Donation History</a></li>
                        <li><a href="#" data-panel="password"><i class="fas fa-lock" aria-hidden="true"></i> Change Password</a></li>
                        <li><a href="#" data-panel="delete"><i class="fas fa-trash-alt" aria-hidden="true"></i> Delete Account</a></li>
                    </ul>
                </nav>
            </aside>

            <div class="dashboard-main">
                <!-- Overview Panel -->
                <div class="dashboard-panel" id="panel-overview">
                    <h2><i class="fas fa-home" aria-hidden="true"></i> Account Overview</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Full Name</label>
                            <span id="display-name-2"><?= sanitize($_SESSION['user_name'] ?? '') ?></span>
                        </div>
                        <div class="info-item">
                            <label>Email</label>
                            <span id="display-email">-</span>
                        </div>
                        <div class="info-item">
                            <label>Visitor Registration ID</label>
                            <span id="display-visitor-id-2" style="font-family:monospace;font-weight:700;color:var(--primary);"><?= sanitize($_SESSION['visitor_id'] ?? '') ?></span>
                        </div>
                        <div class="info-item">
                            <label>Member Since</label>
                            <span id="display-joined">-</span>
                        </div>
                        <div class="info-item">
                            <label>Total Donations</label>
                            <span id="display-donations">GHS 0.00</span>
                        </div>
                        <div class="info-item">
                            <label>Donation Count</label>
                            <span id="display-donation-count">0</span>
                        </div>
                    </div>

                    <h3 style="margin:2rem 0 1rem;font-size:1.15rem;"><i class="fas fa-chart-pie" aria-hidden="true"></i> Donation Analytics</h3>
                    <div id="donation-analytics" class="donation-analytics">
                        <p style="color:var(--text-light);">Loading analytics...</p>
                    </div>
                </div>

                <!-- Profile Panel -->
                <div class="dashboard-panel" id="panel-profile" hidden>
                    <h2><i class="fas fa-user-edit" aria-hidden="true"></i> Edit Profile</h2>

                    <div class="profile-photo-upload">
                        <div class="profile-photo-preview" id="profile-photo-preview">
                            <img src="" alt="Profile photo preview" id="profile-photo-preview-img" hidden>
                            <div class="profile-photo-placeholder" id="profile-photo-preview-placeholder">
                                <i class="fas fa-user" aria-hidden="true"></i>
                            </div>
                        </div>
                        <form id="photo-upload-form" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="profile-photo-input">Profile Photo</label>
                                <input type="file" id="profile-photo-input" name="profile_photo" accept="image/jpeg,image/png,image/webp,image/gif" aria-describedby="photo-hint">
                                <small id="photo-hint">JPG, PNG, WEBP or GIF. Max 2MB.</small>
                            </div>
                            <div id="photo-feedback" class="form-feedback" role="alert"></div>
                            <button type="submit" class="btn btn-outline btn-sm" id="photo-upload-btn">
                                <i class="fas fa-camera" aria-hidden="true"></i> Upload Photo
                            </button>
                        </form>
                    </div>

                    <hr style="border:none;border-top:1px solid var(--border);margin:1.5rem 0;">

                    <form id="profile-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="profile-firstname">First Name</label>
                                <input type="text" id="profile-firstname" required minlength="2">
                            </div>
                            <div class="form-group">
                                <label for="profile-lastname">Last Name</label>
                                <input type="text" id="profile-lastname" required minlength="2">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="profile-email">Email Address</label>
                            <input type="email" id="profile-email" required>
                        </div>
                        <div id="profile-feedback" class="form-feedback" role="alert"></div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save" aria-hidden="true"></i> Save Changes</button>
                    </form>
                </div>

                <!-- Donate Panel -->
                <div class="dashboard-panel" id="panel-donate" hidden>
                    <h2><i class="fas fa-hand-holding-heart" aria-hidden="true"></i> Make a Donation</h2>
                    <p style="color:var(--text-light);margin-bottom:1.5rem;">Your contribution helps fund cleanup drives, awareness campaigns, and recycling initiatives.</p>
                    <form id="donate-form-dashboard" style="max-width:520px;">
                        <div class="form-group">
                            <label for="donate-cause">Donation Cause</label>
                            <select id="donate-cause" required>
                                <option value="">Select a cause...</option>
                                <?php foreach (PP_DONATION_CAUSES as $cause): ?>
                                    <option value="<?= sanitize($cause) ?>"><?= sanitize($cause) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="donate-amount">Amount (GHS)</label>
                            <input type="number" id="donate-amount" min="1" max="100000" step="0.01" required placeholder="e.g. 50.00">
                        </div>
                        <div class="form-group">
                            <label for="donate-payment-method">Payment Method</label>
                            <select id="donate-payment-method" required>
                                <option value="">Select payment method...</option>
                                <option value="bank">Bank Transfer</option>
                                <option value="momo">Mobile Money (MoMo)</option>
                            </select>
                        </div>

                        <div id="bank-details-panel" class="payment-details-panel" hidden>
                            <h4><i class="fas fa-university" aria-hidden="true"></i> Bank Transfer Details</h4>
                            <div class="bank-info-grid">
                                <div><label>Bank</label><span><?= sanitize(PP_BANK_NAME) ?></span></div>
                                <div><label>Account Name</label><span><?= sanitize(PP_ACCOUNT_NAME) ?></span></div>
                                <div><label>Account Number</label><span class="highlight-ref"><?= sanitize(PP_ACCOUNT_NUMBER) ?></span></div>
                                <div><label>Branch</label><span><?= sanitize(PP_BRANCH) ?></span></div>
                                <div class="full-width"><label>Payment Reference</label><span id="bank-reference" class="highlight-ref">Your registered email</span></div>
                            </div>
                            <p class="payment-hint"><i class="fas fa-info-circle" aria-hidden="true"></i> Use your registered email as the transfer reference.</p>
                        </div>

                        <div id="momo-details-panel" class="payment-details-panel" hidden>
                            <h4><i class="fas fa-mobile-alt" aria-hidden="true"></i> Mobile Money Payment</h4>
                            <p class="payment-hint">Select a network and enter your MoMo number to initiate payment.</p>
                            <div class="momo-networks">
                                <?php foreach (PP_MOMO_NETWORKS as $network => $info): ?>
                                    <label class="momo-network-option">
                                        <input type="radio" name="momo_network" value="<?= sanitize($network) ?>">
                                        <img src="<?= assetUrl($info['image']) ?>" alt="<?= sanitize($network) ?>">
                                        <span><?= sanitize($network) ?></span>
                                        <small>Pay to: <?= sanitize($info['number']) ?></small>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <div class="form-group" style="margin-top:1rem;">
                                <label for="momo-number">Your MoMo Number</label>
                                <input type="tel" id="momo-number" placeholder="e.g. 0241234567" pattern="[0-9]{9,15}">
                            </div>
                        </div>

                        <div id="donate-feedback" class="form-feedback" role="alert"></div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-heart" aria-hidden="true"></i> Submit Donation</button>
                    </form>
                </div>

                <!-- History Panel -->
                <div class="dashboard-panel" id="panel-history" hidden>
                    <h2><i class="fas fa-history" aria-hidden="true"></i> Donation History</h2>
                    <p>Total donated: <strong id="donation-total-display">GHS 0.00</strong></p>
                    <div style="overflow-x:auto;">
                        <table class="data-table" aria-label="Donation history">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Amount</th>
                                    <th>Cause</th>
                                    <th>Payment</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="donation-tbody">
                                <tr><td colspan="6" style="text-align:center;color:var(--text-light);">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Password Panel -->
                <div class="dashboard-panel" id="panel-password" hidden>
                    <h2><i class="fas fa-lock" aria-hidden="true"></i> Change Password</h2>
                    <form id="password-form" style="max-width:400px;">
                        <div class="form-group">
                            <label for="current-password">Current Password</label>
                            <input type="password" id="current-password" required autocomplete="current-password">
                        </div>
                        <div class="form-group">
                            <label for="new-password">New Password</label>
                            <input type="password" id="new-password" required minlength="8" autocomplete="new-password">
                        </div>
                        <div class="form-group">
                            <label for="confirm-new-password">Confirm New Password</label>
                            <input type="password" id="confirm-new-password" required autocomplete="new-password">
                        </div>
                        <div id="password-feedback" class="form-feedback" role="alert"></div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-key" aria-hidden="true"></i> Update Password</button>
                    </form>
                </div>

                <!-- Delete Panel -->
                <div class="dashboard-panel" id="panel-delete" hidden>
                    <h2><i class="fas fa-trash-alt" aria-hidden="true"></i> Delete Account</h2>
                    <div class="alert" style="background:rgba(231,76,60,0.1);border:1px solid var(--danger);color:var(--danger);">
                        <strong>Warning:</strong> This action is permanent and cannot be undone. All your data including donations will be deleted.
                    </div>
                    <form id="delete-account-form" style="max-width:400px;">
                        <div class="form-group">
                            <label for="delete-password">Confirm your password to delete</label>
                            <input type="password" id="delete-password" required>
                        </div>
                        <div id="delete-feedback" class="form-feedback" role="alert"></div>
                        <button type="submit" class="btn btn-danger"><i class="fas fa-trash-alt" aria-hidden="true"></i> Permanently Delete Account</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$extraScripts = '<script>document.addEventListener("DOMContentLoaded", initDashboard);</script>';
require_once __DIR__ . '/includes/footer.php';
?>
