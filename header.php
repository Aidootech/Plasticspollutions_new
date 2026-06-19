<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$pageTitle = $pageTitle ?? 'PlasticPollutions';
$pageDescription = $pageDescription ?? 'PlasticPollutions - Pentecost University environmental action group fighting plastic pollution.';

try {
    $pdo = getDBConnection();
    $visitorCount = getSiteStat($pdo, 'visitor_count');
    $totalDonations = getTotalDonations($pdo);
} catch (Exception $e) {
    $visitorCount = 0;
    $totalDonations = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= sanitize($pageDescription) ?>">
    <meta name="keywords" content="plastic pollution, recycling, environment, Pentecost University, Ghana, sustainability">
    <meta name="author" content="PlasticPollutions - Pentecost University">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="<?= sanitize($pageTitle) ?>">
    <meta property="og:description" content="<?= sanitize($pageDescription) ?>">
    <meta property="og:type" content="website">
    <title><?= sanitize($pageTitle) ?> | PlasticPollutions</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-logged-in="<?= isLoggedIn() ? '1' : '0' ?>">
    <!-- Cookie Notification -->
    <div id="cookie-banner" class="cookie-banner" role="dialog" aria-label="Cookie consent" hidden>
        <div class="cookie-content">
            <p><i class="fas fa-cookie-bite" aria-hidden="true"></i> We use cookies to improve your experience and track site usage. By continuing, you agree to our use of cookies.</p>
            <div class="cookie-actions">
                <button id="cookie-accept" class="btn btn-primary btn-sm">Accept</button>
                <a href="#" id="cookie-learn" class="btn btn-outline btn-sm">Learn More</a>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar" role="navigation" aria-label="Main navigation">
        <div class="nav-container">
            <a href="index.php" class="nav-logo" aria-label="PlasticPollutions Home">
                <img src="Plastics.jpg" alt="PlasticPollutions logo" class="nav-logo-img" width="40" height="40">
                <span>Plastic<strong>Pollutions</strong></span>
            </a>

            <button class="nav-toggle" id="nav-toggle" aria-label="Toggle navigation menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>

            <ul class="nav-menu" id="nav-menu">
                <li><a href="index.php" class="<?= $currentPage === 'index' ? 'active' : '' ?>">Home</a></li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" aria-haspopup="true">About <i class="fas fa-chevron-down" aria-hidden="true"></i></a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="strategy.php" role="menuitem">Our Strategy</a></li>
                        <li><a href="campaigns.php" role="menuitem">Campaigns</a></li>
                        <li><a href="developers.php" role="menuitem">Our Team</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" aria-haspopup="true">Take Action <i class="fas fa-chevron-down" aria-hidden="true"></i></a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="what-to-do.php" role="menuitem">What to Do About Plastic</a></li>
                        <li><a href="help.php" role="menuitem">How You Can Help</a></li>
                    </ul>
                </li>
                <li><a href="latest.php" class="<?= $currentPage === 'latest' ? 'active' : '' ?>">Latest News</a></li>
                <li><a href="contact.php" class="<?= $currentPage === 'contact' ? 'active' : '' ?>">Contact</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="dashboard.php" class="nav-btn"><i class="fas fa-user" aria-hidden="true"></i> Dashboard</a></li>
                    <li><a href="logout.php" class="nav-btn-outline">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="nav-btn-outline">Login</a></li>
                    <li><button class="nav-btn" id="open-signup-nav">Sign Up</button></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main id="main-content">
