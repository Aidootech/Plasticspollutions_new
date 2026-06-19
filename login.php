<?php
require_once __DIR__ . '/includes/auth.php';
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$pageTitle = 'Login';
$pageDescription = 'Login to your PlasticPollutions account to manage donations, update your profile, and track your environmental impact.';
require_once __DIR__ . '/includes/header.php';
?>

<section class="auth-page">
    <div class="auth-card">
        <h1><i class="fas fa-sign-in-alt" aria-hidden="true"></i> Member Login</h1>
        <p class="subtitle">Access your PlasticPollutions dashboard</p>

        <div id="lockout-warning" class="lockout-warning" role="alert">
            Account locked due to too many failed attempts.
        </div>

        <?php if (isset($_GET['logged_out'])): ?>
            <div class="alert alert-success">You have been logged out successfully.</div>
        <?php endif; ?>

        <form id="login-form" novalidate>
            <div class="form-group">
                <label for="login-email">Email Address</label>
                <input type="email" id="login-email" name="email" required autocomplete="email" aria-required="true">
            </div>
            <div class="form-group">
                <label for="login-password">Password</label>
                <div class="password-input-wrap">
                    <input type="password" id="login-password" name="password" required autocomplete="current-password" aria-required="true">
                    <button type="button" class="password-toggle" data-target="login-password" aria-label="Show password">
                        <i class="fas fa-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div id="login-feedback" class="form-feedback" role="alert" aria-live="polite"></div>
            <button type="submit" class="btn btn-primary btn-block" id="login-submit">
                <i class="fas fa-sign-in-alt" aria-hidden="true"></i> Login
            </button>
        </form>

        <p style="text-align:center;margin-top:1.5rem;color:var(--text-light);font-size:0.9rem;">
            Don't have an account?
            <a href="#" onclick="document.getElementById('signup-modal').hidden=false;return false;">Sign up here</a>
        </p>
    </div>
</section>

<?php
$extraScripts = '<script>document.addEventListener("DOMContentLoaded", initLoginForm);</script>';
require_once __DIR__ . '/includes/footer.php';
?>
