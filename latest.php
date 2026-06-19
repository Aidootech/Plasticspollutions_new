<?php
$pageTitle = 'Latest on Plastic';
$pageDescription = 'Stay updated with the latest news, developments, and activities from PlasticPollutions and the global fight against plastic pollution.';
require_once __DIR__ . '/includes/header.php';

$upcomingItems = [
    [
        'title' => 'Plastic-Free Campus Drive 2026',
        'content' => 'PlasticPollutions launches an ambitious campaign to eliminate single-use plastics across Pentecost University campus by the end of 2026.',
        'image' => 'Images/Plastic-Free Campus Drive 2026_Upcoming.webp',
        'date' => 'July 1, 2026',
        'author' => 'PlasticPollutions Team',
    ],
    [
        'title' => 'Tema Port Plastic Recovery',
        'content' => 'An upcoming initiative will target plastic waste recovery around Tema Port, working with port authorities and local recyclers to intercept waste before it reaches the ocean.',
        'image' => 'Images/Tema Port Plastic Recovery_Upcoming.webp',
        'date' => 'August 15, 2026',
        'author' => 'Campaign Team',
    ],
];

$newsItems = [
    [
        'title' => 'Historic Plastic Ban Announced',
        'content' => 'Ghana moves closer to a nationwide ban on select single-use plastics as policymakers respond to mounting environmental pressure and advocacy from groups like PlasticPollutions.',
        'image' => 'Images/Historic Plastic Ban_News.webp',
        'category' => 'News',
        'date' => 'June 8, 2026',
        'author' => 'PlasticPollutions Team',
    ],
    [
        'title' => 'Corporate Partnership Announcement',
        'content' => 'PlasticPollutions partners with leading manufacturers to phase out non-essential plastic packaging and adopt sustainable alternatives across supply chains.',
        'image' => 'Images/Cooperate Partnership Announcement_News.webp',
        'category' => 'News',
        'date' => 'June 3, 2026',
        'author' => 'Sarah Mensah',
    ],
    [
        'title' => 'Greater Accra Beach Cleanup 2026',
        'content' => 'Volunteers removed over 800kg of plastic waste from Accra beaches in our largest coastal cleanup drive to date, protecting marine habitats and local fisheries.',
        'image' => 'Images/Greater Accra Beach Cleanup 2026_Completed.webp',
        'category' => 'Completed',
        'date' => 'May 28, 2026',
        'author' => 'PlasticPollutions Team',
    ],
    [
        'title' => 'Korle Lagoon Restoration Project',
        'content' => 'A major restoration initiative targets plastic accumulation in the Korle Lagoon, combining community action, waste collection, and long-term monitoring of water quality.',
        'image' => 'Images/Korle Lagoon Restoration Project_Completed.webp',
        'category' => 'Completed',
        'date' => 'May 20, 2026',
        'author' => 'Dr. Kwame Asante',
    ],
    [
        'title' => 'Community Recycling Centers Opened',
        'content' => 'New community recycling hubs now accept segregated plastic waste, making responsible disposal accessible to thousands of residents across Greater Accra.',
        'image' => 'Images/Community Recycling Centers Opened_Community.webp',
        'category' => 'Community',
        'date' => 'May 12, 2026',
        'author' => 'PlasticPollutions Team',
    ],
    [
        'title' => 'School Education Program Expansion',
        'content' => 'Our schools outreach program expands to 15 new institutions, teaching students about plastic pollution, recycling habits, and environmental stewardship.',
        'image' => 'Images/School Education Program Expansion_Community.webp',
        'category' => 'Community',
        'date' => 'April 30, 2026',
        'author' => 'Grace Adom',
    ],
    [
        'title' => 'Microplastics in Fish Populations',
        'content' => 'New research highlights rising microplastic levels in local fish populations, underscoring the urgent need for stronger waste management and consumer action.',
        'image' => 'Images/Microplastics in Fish Populations_Research.webp',
        'category' => 'Research',
        'date' => 'April 18, 2026',
        'author' => 'Research Unit',
    ],
];
?>

<header class="page-header">
    <div class="container">
        <h1>Latest on Plastic</h1>
        <p>News, updates, and developments in the fight against plastic pollution.</p>
    </div>
</header>

<!-- Upcoming Campaigns Slideshow -->
<section class="upcoming-slideshow-section">
    <div class="container">
        <div class="section-header">
            <h2><i class="fas fa-calendar-alt" aria-hidden="true"></i> Upcoming Events &amp; Campaigns</h2>
            <div class="divider" aria-hidden="true"></div>
        </div>

        <div class="upcoming-slideshow" id="upcoming-slideshow" aria-label="Upcoming campaigns slideshow">
            <div class="upcoming-slides">
                <?php foreach ($upcomingItems as $i => $item): ?>
                    <article class="upcoming-slide <?= $i === 0 ? 'active' : '' ?>" data-index="<?= $i ?>">
                        <div class="upcoming-slide-image">
                            <img src="<?= assetUrl($item['image']) ?>" alt="<?= sanitize($item['title']) ?>" loading="lazy">
                        </div>
                        <div class="upcoming-slide-content">
                            <span class="upcoming-badge">Upcoming</span>
                            <h3><?= sanitize($item['title']) ?></h3>
                            <p><?= sanitize($item['content']) ?></p>
                            <div class="upcoming-meta">
                                <i class="fas fa-calendar" aria-hidden="true"></i> <?= sanitize($item['date']) ?>
                                &middot; <?= sanitize($item['author']) ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="upcoming-controls">
                <button type="button" class="carousel-btn" id="upcoming-prev" aria-label="Previous upcoming event">
                    <i class="fas fa-chevron-left" aria-hidden="true"></i>
                </button>
                <div class="upcoming-dots" id="upcoming-dots">
                    <?php foreach ($upcomingItems as $i => $item): ?>
                        <button type="button" class="upcoming-dot <?= $i === 0 ? 'active' : '' ?>" data-index="<?= $i ?>" aria-label="Slide <?= $i + 1 ?>"></button>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="carousel-btn" id="upcoming-next" aria-label="Next upcoming event">
                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<section class="content-block">
    <div class="container">
        <h2 style="margin-bottom:2rem;color:var(--primary);">Latest News &amp; Updates</h2>
        <div class="news-grid">
            <?php foreach ($newsItems as $item): ?>
                <article class="news-card">
                    <div class="news-image">
                        <img src="<?= assetUrl($item['image']) ?>"
                             alt="<?= sanitize($item['title']) ?>"
                             loading="lazy">
                        <span class="news-badge"><?= sanitize($item['category']) ?></span>
                    </div>
                    <div class="news-body">
                        <div class="news-meta">
                            <i class="fas fa-calendar" aria-hidden="true"></i>
                            <?= sanitize($item['date']) ?>
                            &middot; <?= sanitize($item['author']) ?>
                        </div>
                        <h3><?= sanitize($item['title']) ?></h3>
                        <p><?= sanitize($item['content']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$extraScripts = '<script>document.addEventListener("DOMContentLoaded", initUpcomingSlideshow);</script>';
require_once __DIR__ . '/includes/footer.php';
?>
