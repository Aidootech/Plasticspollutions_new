<?php
$pageTitle = 'What to Do About Plastic';
$pageDescription = 'Learn about different types of plastics, their environmental impact, recycling methods, and how to donate or sign our petition against plastic pollution.';
require_once __DIR__ . '/includes/header.php';

$plastics = [
    [
        'code' => 'PET (#1)',
        'name' => 'Polyethylene Terephthalate',
        'image' => 'PET_1.webp',
        'desc' => 'Used in water bottles and food containers. Widely recycled but takes 450+ years to decompose in landfills.',
        'recyclable' => 'yes',
        'tag' => 'Widely Recyclable',
    ],
    [
        'code' => 'HDPE (#2)',
        'name' => 'High-Density Polyethylene',
        'image' => 'HDPE_2.webp',
        'desc' => 'Found in milk jugs and detergent bottles. One of the easiest plastics to recycle with lower environmental impact.',
        'recyclable' => 'yes',
        'tag' => 'Widely Recyclable',
    ],
    [
        'code' => 'PVC (#3)',
        'name' => 'Polyvinyl Chloride',
        'image' => 'PVC_3.webp',
        'desc' => 'Used in pipes and packaging. Difficult to recycle and releases harmful chemicals when burned.',
        'recyclable' => 'no',
        'tag' => 'Not Recyclable',
    ],
    [
        'code' => 'LDPE (#4)',
        'name' => 'Low-Density Polyethylene',
        'image' => 'LDPE_4.webp',
        'desc' => 'Plastic bags and squeeze bottles. Often not accepted in curbside recycling programs.',
        'recyclable' => 'limited',
        'tag' => 'Limited Recycling',
    ],
    [
        'code' => 'PP (#5)',
        'name' => 'Polypropylene',
        'image' => 'PP_5.webp',
        'desc' => 'Yogurt containers and bottle caps. Increasingly recyclable but still contributes to microplastic pollution.',
        'recyclable' => 'limited',
        'tag' => 'Limited Recycling',
    ],
    [
        'code' => 'PS (#6)',
        'name' => 'Polystyrene',
        'image' => 'PS_6.webp',
        'desc' => 'Styrofoam and disposable cups. Not biodegradable and breaks into harmful microplastics in oceans.',
        'recyclable' => 'no',
        'tag' => 'Not Recyclable',
    ],
    [
        'code' => 'OTHER (#7)',
        'name' => 'Other Plastics',
        'image' => 'OTHER_7.jpg',
        'desc' => 'Mixed or layered plastics including polycarbonate. Generally not recyclable and should be avoided when possible.',
        'recyclable' => 'no',
        'tag' => 'Not Recyclable',
    ],
];
?>

<header class="page-header">
    <div class="container">
        <h1>What to Do About Plastic</h1>
        <p>Understanding plastic types, their impact, and how you can make a difference through recycling and responsible consumption.</p>
    </div>
</header>

<section class="content-block">
    <div class="container">
        <h2>Types of Plastics and Their Impact</h2>
        <p>Not all plastics are created equal. Swipe or use the arrows to explore each plastic resin type and its environmental impact.</p>

        <!-- Plastic Types Quick Reference -->
        <div class="plastic-tags-panel">
            <div class="plastic-tags-header">
                <h3><i class="fas fa-tags" aria-hidden="true"></i> Plastic Types at a Glance</h3>
                <div class="plastic-legend">
                    <span class="legend-item legend-yes"><i class="fas fa-circle" aria-hidden="true"></i> Widely Recyclable</span>
                    <span class="legend-item legend-limited"><i class="fas fa-circle" aria-hidden="true"></i> Limited Recycling</span>
                    <span class="legend-item legend-no"><i class="fas fa-circle" aria-hidden="true"></i> Not Recyclable</span>
                </div>
            </div>
            <div class="plastic-tags-grid">
                <?php foreach ($plastics as $plastic): ?>
                    <div class="plastic-tag-card plastic-tag-<?= $plastic['recyclable'] ?>">
                        <div class="plastic-tag-header">
                            <span class="plastic-tag-code"><?= sanitize($plastic['code']) ?></span>
                            <span class="plastic-tag-status"><?= sanitize($plastic['tag']) ?></span>
                        </div>
                        <h4><?= sanitize($plastic['name']) ?></h4>
                        <p><?= sanitize($plastic['desc']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- 3D Stacked Card Carousel -->
        <div class="plastic-carousel-wrapper" aria-label="Plastic types carousel">
            <div class="plastic-carousel" id="plastic-carousel">
                <?php foreach ($plastics as $index => $plastic): ?>
                    <article class="plastic-card" data-index="<?= $index ?>" style="--i: <?= $index ?>;">
                        <div class="plastic-card-image">
                            <img src="<?= sanitize($plastic['image']) ?>"
                                 alt="<?= sanitize($plastic['code'] . ' - ' . $plastic['name']) ?>"
                                 loading="lazy">
                        </div>
                        <div class="plastic-card-body">
                            <span class="code"><?= sanitize($plastic['code']) ?></span>
                            <h4><?= sanitize($plastic['name']) ?></h4>
                            <p><?= sanitize($plastic['desc']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="carousel-controls">
                <button type="button" class="carousel-btn" id="carousel-prev" aria-label="Previous plastic type">
                    <i class="fas fa-chevron-left" aria-hidden="true"></i>
                </button>
                <div class="carousel-indicator" id="carousel-indicator" aria-live="polite">1 / <?= count($plastics) ?></div>
                <button type="button" class="carousel-btn" id="carousel-next" aria-label="Next plastic type">
                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <h2>Environmental Impact</h2>
        <p>Plastic pollution affects every level of our ecosystem. Over 8 million tons of plastic enter our oceans annually, harming marine life through ingestion and entanglement. Microplastics have been found in drinking water, seafood, and even human blood.</p>

        <h3>Key Facts</h3>
        <ul>
            <li>Less than 5% of all plastic waste is effectively recycled globally</li>
            <li>A single plastic bottle can take up to 450 years to decompose</li>
            <li>By 2050, there could be more plastic than fish in the ocean by weight</li>
            <li>Ghana generates approximately 1.1 million tons of plastic waste annually</li>
        </ul>

        <h2>Recycling Methods</h2>
        <div class="card-grid" style="margin:2rem 0;">
            <div class="card">
                <div class="card-icon"><i class="fas fa-sort" aria-hidden="true"></i></div>
                <h3>Sort & Separate</h3>
                <p>Separate plastics by resin type. Clean containers before recycling to prevent contamination of recycling streams.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fas fa-industry" aria-hidden="true"></i></div>
                <h3>Mechanical Recycling</h3>
                <p>Plastics are shredded, melted, and reformed into new products like park benches, clothing fibers, and building materials.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fas fa-flask" aria-hidden="true"></i></div>
                <h3>Chemical Recycling</h3>
                <p>Advanced processes break plastics down to their molecular components for reuse, handling plastics that cannot be mechanically recycled.</p>
            </div>
        </div>

        <!-- Local Recycling Video -->
        <h2>Watch: The Recycling Process</h2>
        <div class="media-container media-container-video">
            <video controls preload="metadata" title="Plastic recycling process demonstration">
                <source src="Recycling%20Process.MP4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
        <p><small><i class="fas fa-universal-access" aria-hidden="true"></i> Video includes playback controls. Use spacebar to play/pause when focused.</small></p>

        <!-- Donation Section -->
        <div class="action-box" id="donate">
            <h3><i class="fas fa-hand-holding-heart" aria-hidden="true"></i> Support Our Cause</h3>
            <p>Your donation funds cleanup drives, educational programs, and recycling infrastructure across Ghana.</p>
            <?php if (isLoggedIn()): ?>
                <a href="dashboard.php" class="btn btn-accent">Go to Dashboard to Donate</a>
            <?php else: ?>
                <button class="btn btn-accent" onclick="document.getElementById('signup-modal').hidden=false">Sign Up to Donate</button>
            <?php endif; ?>
        </div>

        <!-- Petition Section -->
        <div class="action-box action-box-alt" id="petition">
            <h3><i class="fas fa-file-signature" aria-hidden="true"></i> Sign Our Petition</h3>
            <p>Join us in calling on the government and manufacturers to reduce single-use plastic production and improve recycling infrastructure.</p>
            <div class="petition-counter"><span id="petition-count">0</span> signatures</div>

            <form id="petition-form" class="petition-form" novalidate>
                <div class="form-row">
                    <div class="form-group">
                        <label for="petition-name">Full Name <span aria-hidden="true">*</span></label>
                        <input type="text" id="petition-name" name="name" required minlength="2" autocomplete="name">
                    </div>
                    <div class="form-group">
                        <label for="petition-email">Email Address <span aria-hidden="true">*</span></label>
                        <input type="email" id="petition-email" name="email" required autocomplete="email">
                    </div>
                </div>
                <div id="petition-feedback" class="form-feedback" role="alert" aria-live="polite"></div>
                <button type="submit" class="btn btn-accent" id="sign-petition">
                    <i class="fas fa-pen" aria-hidden="true"></i> Sign the Petition
                </button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
