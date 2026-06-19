<?php
$pageTitle = 'Our Strategy';
$pageDescription = 'Learn about PlasticPollutions strategic approach to tackling plastic pollution through awareness, policy advocacy, and sustainable practices.';
require_once __DIR__ . '/includes/header.php';

$strategySteps = [
    [
        'num' => '01',
        'title' => 'Educate',
        'icon' => 'fa-chalkboard-teacher',
        'desc' => 'Raise awareness about plastic pollution through workshops, social media, and campus events.',
    ],
    [
        'num' => '02',
        'title' => 'Advocate',
        'icon' => 'fa-gavel',
        'desc' => 'Push for policy changes and engage manufacturers to reduce single-use plastic production.',
    ],
    [
        'num' => '03',
        'title' => 'Act',
        'icon' => 'fa-hands-helping',
        'desc' => 'Organize cleanup drives, install recycling infrastructure, and promote sustainable alternatives.',
    ],
    [
        'num' => '04',
        'title' => 'Measure',
        'icon' => 'fa-chart-line',
        'desc' => 'Track impact through waste collection data, recycling rates, and community engagement metrics.',
    ],
];
?>

<header class="page-header">
    <div class="container">
        <h1>Our Strategy</h1>
        <p>A comprehensive approach to reducing plastic pollution and building a sustainable future.</p>
    </div>
</header>

<section class="content-block">
    <div class="container">
        <h2>Vision & Mission</h2>
        <div class="card-grid" style="margin:2rem 0;">
            <div class="card">
                <div class="card-icon"><i class="fas fa-eye" aria-hidden="true"></i></div>
                <h3>Our Vision</h3>
                <p>A Ghana free from plastic pollution where oceans, wildlife, and communities thrive in a clean, sustainable environment.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fas fa-bullseye" aria-hidden="true"></i></div>
                <h3>Our Mission</h3>
                <p>To reduce plastic waste through education, advocacy, recycling initiatives, and community engagement at Pentecost University and beyond.</p>
            </div>
        </div>

        <h2>Strategic Framework</h2>
        <p>Our approach follows a four-pillar strategy designed to create lasting impact at every level of society.</p>

        <!-- Horizontal Timeline Infographic -->
        <div class="strategy-timeline" role="list" aria-label="Strategic framework timeline">
            <div class="timeline-track" aria-hidden="true">
                <div class="timeline-track-line"></div>
            </div>
            <?php foreach ($strategySteps as $step): ?>
                <div class="timeline-card" role="listitem">
                    <div class="timeline-node">
                        <i class="fas <?= $step['icon'] ?>" aria-hidden="true"></i>
                    </div>
                    <div class="timeline-card-body">
                        <span class="timeline-num"><?= $step['num'] ?></span>
                        <h4><?= sanitize($step['title']) ?></h4>
                        <p><?= sanitize($step['desc']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <h2>Goals & Policies</h2>
        <h3>Short-Term Goals (2026)</h3>
        <ul>
            <li>Reduce campus single-use plastic consumption by 30%</li>
            <li>Install recycling stations in all faculty buildings</li>
            <li>Conduct monthly community cleanup drives</li>
            <li>Reach 1,000 petition signatures for plastic policy reform</li>
        </ul>

        <h3>Long-Term Vision (2030)</h3>
        <ul>
            <li>Achieve zero single-use plastic on Pentecost University campus</li>
            <li>Establish partnerships with 10+ manufacturers for sustainable packaging</li>
            <li>Influence national plastic waste management legislation</li>
            <li>Create a replicable model for other Ghanaian universities</li>
        </ul>

        <h3>Core Policies</h3>
        <ol>
            <li><strong>Reduce First:</strong> Prioritize reduction over recycling — the best plastic waste is the plastic never produced.</li>
            <li><strong>Community-Led:</strong> All initiatives are driven by student and community participation.</li>
            <li><strong>Evidence-Based:</strong> Decisions guided by scientific research and measurable outcomes.</li>
            <li><strong>Inclusive Action:</strong> Ensure accessibility and participation from all community members.</li>
        </ol>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
