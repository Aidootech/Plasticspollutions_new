<?php
$pageTitle = 'Our Development Team';
$pageDescription = 'Meet the developers behind the PlasticPollutions web application — students at Pentecost University passionate about technology and the environment.';
require_once __DIR__ . '/includes/header.php';

$team = [
    [
        'name' => 'Bismark Kwesi Aidoo',
        'role' => 'Lead Developer',
        'photo' => 'Images/Bismark Kwesi Aidoo_Team.jpg',
        'bio' => 'Passionate about using technology to solve environmental challenges. Believes clean code and clean oceans go hand in hand.',
        'github' => 'https://github.com',
        'linkedin' => 'https://linkedin.com',
    ],
    [
        'name' => 'Collins Sambo',
        'role' => 'Frontend Developer',
        'photo' => 'Images/Collins Sambo_Team.jpg',
        'bio' => 'Creates accessible, responsive interfaces that engage users in environmental action. Advocate for inclusive web design.',
        'github' => 'https://github.com',
        'linkedin' => 'https://linkedin.com',
    ],
    [
        'name' => 'Ebenezer Okpoti',
        'role' => 'Backend Developer',
        'photo' => 'Images/Ebenezer Okpoti_Team.jpg',
        'bio' => 'Specializes in secure database systems and API development. Committed to building robust applications that protect user data.',
        'github' => 'https://github.com',
        'linkedin' => 'https://linkedin.com',
    ],
    [
        'name' => 'Joshua Nkansah',
        'role' => 'Full Stack Developer',
        'photo' => 'Images/Joshua Nkansah_Team.jpg',
        'bio' => 'Builds end-to-end solutions connecting users with meaningful environmental action through modern web technologies.',
        'github' => 'https://github.com',
        'linkedin' => 'https://linkedin.com',
    ],
    [
        'name' => 'Sedinam Dorcas Doe',
        'role' => 'UI/UX Designer',
        'photo' => 'Images/Sedinam Dorcas Doe_Team.jpg',
        'bio' => 'Designs intuitive user experiences that inspire action. Believes great design can change how people think about sustainability.',
        'github' => 'https://github.com',
        'linkedin' => 'https://linkedin.com',
    ],
    [
        'name' => 'Siaw Asante',
        'role' => 'Database Administrator',
        'photo' => 'Images/Siaw Asante_Team.jpg',
        'bio' => 'Ensures data integrity and efficient storage for the platform. Dedicated to secure and scalable database architecture.',
        'github' => 'https://github.com',
        'linkedin' => 'https://linkedin.com',
    ],
];
?>

<header class="page-header">
    <div class="container">
        <h1>Profile of Developers</h1>
        <p>Meet the team who designed and built this platform for PlasticPollutions.</p>
    </div>
</header>

<!-- Organisation Info -->
<section class="org-info-section">
    <div class="container">
        <div class="org-info-pane">
            <div class="org-info-icon"><i class="fas fa-university" aria-hidden="true"></i></div>
            <div class="org-info-content">
                <h2>Pentecost University Environmental Action Group</h2>
                <p>A student-led initiative at Pentecost University, Sowutuom, Accra, Ghana. We are committed to using technology, education, and community action to combat plastic pollution and build a sustainable future for Ghana.</p>
                <div class="org-hod">
                    <strong>Head of Department — Dr. Micheal Agbeko</strong>
                    <span>Faculty of Engineering Science and Computing (FESAC)</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="content-block team-page-section">
    <div class="container">
        <div class="section-header">
            <h2>Development Team</h2>
            <div class="divider" aria-hidden="true"></div>
            <p>Students at Pentecost University combining their technical skills with a shared passion for environmental protection.</p>
        </div>

        <div class="team-feature-grid">
            <?php foreach ($team as $member): ?>
                <article class="team-feature-card">
                    <div class="team-float-image">
                        <img src="<?= assetUrl($member['photo']) ?>"
                             alt="<?= sanitize($member['name']) ?>"
                             loading="lazy">
                    </div>
                    <div class="team-feature-body">
                        <span class="team-editorial-role"><?= sanitize($member['role']) ?></span>
                        <h3 class="team-editorial-name"><?= sanitize($member['name']) ?></h3>
                        <p class="team-editorial-bio"><?= sanitize($member['bio']) ?></p>
                        <div class="team-feature-links">
                            <a href="<?= sanitize($member['github']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= sanitize($member['name']) ?> on GitHub">
                                <i class="fab fa-github" aria-hidden="true"></i>
                            </a>
                            <a href="<?= sanitize($member['linkedin']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= sanitize($member['name']) ?> on LinkedIn">
                                <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
