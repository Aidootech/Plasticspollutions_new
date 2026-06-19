<?php
$pageTitle = 'Campaigns';
$pageDescription = 'Explore PlasticPollutions campaigns including policy advocacy, awareness drives, and manufacturer partnerships with measurable impact indicators.';
require_once __DIR__ . '/includes/header.php';
?>

<header class="page-header">
    <div class="container">
        <h1>Our Campaigns</h1>
        <p>Driving change through targeted campaigns that influence policy, raise awareness, and collaborate with industry.</p>
    </div>
</header>

<section class="content-block">
    <div class="container">
        <h2>Campaign Impact Overview</h2>
        <div class="impact-metrics">
            <div class="impact-metric">
                <div class="value" data-count="2500" data-suffix=" kg">0</div>
                <div class="label">Plastic Waste Collected</div>
            </div>
            <div class="impact-metric">
                <div class="value" data-count="350">0</div>
                <div class="label">Active Volunteers</div>
            </div>
            <div class="impact-metric">
                <div class="value" data-count="25">0</div>
                <div class="label">Recycling Stations Installed</div>
            </div>
            <div class="impact-metric">
                <div class="value" data-count="3">0</div>
                <div class="label">Manufacturer Partnerships</div>
            </div>
        </div>

        <h2>Active Campaigns</h2>

        <div class="card" style="margin-bottom:1.5rem;border-left:4px solid var(--primary);">
            <h3><i class="fas fa-gavel" aria-hidden="true"></i> Policy Reform Campaign</h3>
            <p style="color:var(--text-light);margin:0.75rem 0;">Advocating for stronger plastic waste management legislation in Ghana, including extended producer responsibility and single-use plastic bans.</p>
            <div class="impact-metrics" style="margin-top:1rem;">
                <div class="impact-metric" style="border-top-color:var(--primary);">
                    <div class="value" style="font-size:1.5rem;" data-count="1247">0</div>
                    <div class="label">Petition Signatures</div>
                </div>
                <div class="impact-metric" style="border-top-color:var(--primary);">
                    <div class="value" style="font-size:1.5rem;" data-count="5">0</div>
                    <div class="label">MP Meetings Held</div>
                </div>
            </div>
        </div>

        <div class="card" style="margin-bottom:1.5rem;border-left:4px solid var(--accent);">
            <h3><i class="fas fa-bullhorn" aria-hidden="true"></i> Campus Awareness Drive</h3>
            <p style="color:var(--text-light);margin:0.75rem 0;">Monthly workshops, poster campaigns, and social media outreach educating students about plastic pollution and sustainable alternatives.</p>
            <div class="impact-metrics" style="margin-top:1rem;">
                <div class="impact-metric" style="border-top-color:var(--accent);">
                    <div class="value" style="font-size:1.5rem;" data-count="12">0</div>
                    <div class="label">Workshops Conducted</div>
                </div>
                <div class="impact-metric" style="border-top-color:var(--accent);">
                    <div class="value" style="font-size:1.5rem;" data-count="2000" data-suffix="+">0</div>
                    <div class="label">Students Reached</div>
                </div>
            </div>
        </div>

        <div class="card" style="margin-bottom:1.5rem;border-left:4px solid var(--secondary);">
            <h3><i class="fas fa-handshake" aria-hidden="true"></i> Manufacturer Collaboration</h3>
            <p style="color:var(--text-light);margin:0.75rem 0;">Working with local manufacturers to transition from single-use plastic packaging to biodegradable and reusable alternatives.</p>
            <div class="impact-metrics" style="margin-top:1rem;">
                <div class="impact-metric" style="border-top-color:var(--secondary);">
                    <div class="value" style="font-size:1.5rem;" data-count="3">0</div>
                    <div class="label">Partners Onboarded</div>
                </div>
                <div class="impact-metric" style="border-top-color:var(--secondary);">
                    <div class="value" style="font-size:1.5rem;" data-count="40" data-suffix="%">0</div>
                    <div class="label">Packaging Reduction</div>
                </div>
            </div>
        </div>

        <div class="card" style="border-left:4px solid var(--success);">
            <h3><i class="fas fa-water" aria-hidden="true"></i> Waterway Cleanup Initiative</h3>
            <p style="color:var(--text-light);margin:0.75rem 0;">Regular cleanup operations targeting plastic waste in rivers and drainage systems around campus, especially during rainy seasons.</p>
            <div class="impact-metrics" style="margin-top:1rem;">
                <div class="impact-metric" style="border-top-color:var(--success);">
                    <div class="value" style="font-size:1.5rem;" data-count="8">0</div>
                    <div class="label">Cleanups Completed</div>
                </div>
                <div class="impact-metric" style="border-top-color:var(--success);">
                    <div class="value" style="font-size:1.5rem;" data-count="2500" data-suffix=" kg">0</div>
                    <div class="label">Waste Removed</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
