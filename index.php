<?php
$pageTitle = 'Home';
$pageDescription = 'PlasticPollutions - Join Pentecost University\'s fight against plastic pollution. Reduce waste, protect oceans, and promote sustainable practices.';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section with Image Slider -->
<section class="hero" aria-label="Hero banner">
    <div class="hero-slider" role="region" aria-label="Environmental image slideshow">
        <div class="slide slide-img active" style="background-image:url('Images/Occean%20Cleanup%20Initiative_Slide%20Show.webp')" aria-hidden="false"></div>
        <div class="slide slide-img" style="background-image:url('Images/Recycling%20Program_Slide%20Show2.webp')" aria-hidden="true"></div>
        <div class="slide slide-img" style="background-image:url('Images/Wildlife%20Protection_Slide%20Show3.webp')" aria-hidden="true"></div>
        <div class="slide slide-img" style="background-image:url('Images/Community%20Awareness_Slide%20Show4.webp')" aria-hidden="true"></div>
    </div>

    <div class="hero-content">
        <h1>Fighting Plastic Pollution Together,</h1>
        <h1>Protecting Our Planet</h1>
        <p>PlasticPollutions is an environmental action group at Pentecost University dedicated to reducing plastic waste and protecting our oceans, wildlife, and environment.</p>
        <div class="hero-actions">
            <button class="btn btn-accent" id="open-signup-hero"><i class="fas fa-user-plus" aria-hidden="true"></i> Sign Up Now</button>
            <a href="what-to-do.php" class="btn btn-outline" style="color:#fff;border-color:#fff;"><i class="fas fa-recycle" aria-hidden="true"></i> Learn More</a>
        </div>
    </div>

    <div class="slider-dots" role="tablist" aria-label="Slide navigation">
        <button class="slider-dot active" role="tab" aria-label="Slide 1" aria-selected="true"></button>
        <button class="slider-dot" role="tab" aria-label="Slide 2" aria-selected="false"></button>
        <button class="slider-dot" role="tab" aria-label="Slide 3" aria-selected="false"></button>
        <button class="slider-dot" role="tab" aria-label="Slide 4" aria-selected="false"></button>
    </div>
</section>

<!-- Animated Statistics -->
<section class="stats-section" aria-label="Environmental statistics">
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-trash-alt" aria-hidden="true"></i></div>
            <span class="stat-number" data-count="8" data-suffix="M+">0</span>
            <span class="stat-label">Tons of Plastic Enter Oceans Yearly</span>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-percentage" aria-hidden="true"></i></div>
            <span class="stat-number" data-count="5" data-suffix="%">0</span>
            <span class="stat-label">Of Plastic Actually Recycled</span>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-clock" aria-hidden="true"></i></div>
            <span class="stat-number" data-count="450" data-suffix="+">0</span>
            <span class="stat-label">Years for Plastic to Decompose</span>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-users" aria-hidden="true"></i></div>
            <span class="stat-number" data-count="<?= $visitorCount ?>" data-visitor="true">0</span>
            <span class="stat-label">Website Visitors</span>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="section" aria-labelledby="about-heading">
    <div class="container">
        <div class="section-header">
            <h2 id="about-heading">Who We Are</h2>
            <div class="divider" aria-hidden="true"></div>
            <p>Formed in response to growing concerns about plastic waste entering water bodies during heavy rainfall, we promote awareness, encourage recycling, and support initiatives that reduce plastic pollution.</p>
        </div>

        <div class="card-grid">
            <article class="card">
                <div class="card-icon"><i class="fas fa-bullhorn" aria-hidden="true"></i></div>
                <h3>Raise Awareness</h3>
                <p>Educating communities about the devastating impact of plastic pollution on marine life and ecosystems.</p>
            </article>
            <article class="card">
                <div class="card-icon"><i class="fas fa-recycle" aria-hidden="true"></i></div>
                <h3>Promote Recycling</h3>
                <p>Encouraging individuals, manufacturers, and retailers to reduce non-essential single-use plastics.</p>
            </article>
            <article class="card">
                <div class="card-icon"><i class="fas fa-hands-helping" aria-hidden="true"></i></div>
                <h3>Take Action</h3>
                <p>Organizing cleanup drives, campaigns, and partnerships to create lasting environmental change.</p>
            </article>
        </div>
    </div>
</section>

<!-- Twitter Feed (Simulated) -->
<section class="section twitter-section" aria-labelledby="twitter-heading">
    <div class="container">
        <div class="section-header">
            <h2 id="twitter-heading">Latest Updates</h2>
            <div class="divider" aria-hidden="true"></div>
            <p>Follow our journey on social media</p>
        </div>

        <div class="twitter-feed" role="feed" aria-label="Twitter feed">
            <div class="twitter-header">
                <i class="fab fa-twitter" aria-hidden="true"></i>
                <div>
                    <strong>@PlasticPollutions</strong>
                    <div style="font-size:0.85rem;opacity:0.9;">Pentecost University Environmental Group</div>
                </div>
            </div>

            <article class="tweet">
                <div class="tweet-author">
                    <div class="tweet-avatar" aria-hidden="true">PP</div>
                    <div>
                        <div class="tweet-name">PlasticPollutions</div>
                        <div class="tweet-handle">@PlasticPollutions</div>
                    </div>
                </div>
                <p class="tweet-text">🌊 Our campus cleanup removed over 500kg of plastic waste this weekend! Thank you to all volunteers who joined us. Together we can make a difference. #BeatPlasticPollution #PUCares</p>
                <div class="tweet-time">2 hours ago</div>
            </article>

            <article class="tweet">
                <div class="tweet-author">
                    <div class="tweet-avatar" aria-hidden="true">PP</div>
                    <div>
                        <div class="tweet-name">PlasticPollutions</div>
                        <div class="tweet-handle">@PlasticPollutions</div>
                    </div>
                </div>
                <p class="tweet-text">📢 Did you know only 5% of plastic waste is recycled? Join our campaign to push for better recycling infrastructure in Ghana. Sign our petition today! 🔗 plasticpollutions.pu.edu.gh</p>
                <div class="tweet-time">1 day ago</div>
            </article>

            <article class="tweet">
                <div class="tweet-author">
                    <div class="tweet-avatar" aria-hidden="true">PP</div>
                    <div>
                        <div class="tweet-name">PlasticPollutions</div>
                        <div class="tweet-handle">@PlasticPollutions</div>
                    </div>
                </div>
                <p class="tweet-text">🎓 Excited to announce our partnership with 3 local manufacturers to reduce single-use plastic packaging. Small steps, big impact! #Sustainability #GreenGhana</p>
                <div class="tweet-time">3 days ago</div>
            </article>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section section-alt" aria-labelledby="cta-heading">
    <div class="container" style="text-align:center;">
        <h2 id="cta-heading">Ready to Make a Difference?</h2>
        <p style="color:var(--text-light);margin:1rem auto 2rem;max-width:500px;">Join hundreds of students and community members working to create a cleaner, greener future.</p>
        <?php if (isLoggedIn()): ?>
            <a href="dashboard.php" class="btn btn-primary" id="join-cta-btn"><i class="fas fa-leaf" aria-hidden="true"></i> Go to Your Dashboard</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary" id="join-cta-btn"><i class="fas fa-leaf" aria-hidden="true"></i> Join PlasticPollutions Today</a>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
