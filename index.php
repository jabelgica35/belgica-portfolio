<?php
/**
 * Public portfolio page. All content is read live from portfolio_db,
 * so any change made in the admin dashboard shows here immediately.
 */
require_once __DIR__ . '/includes/db.php';

// First run: no admin account yet -> go straight to "create admin".
if ((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0) {
    header('Location: admin/register.php');
    exit;
}

$info = $pdo->query('SELECT * FROM personal_info ORDER BY id LIMIT 1')->fetch() ?: [
    'full_name' => 'Your Name', 'title' => 'Your Title', 'bio' => '', 'email' => '', 'phone' => '',
    'address' => '', 'profile_image' => '', 'github_url' => '', 'linkedin_url' => '', 'facebook_url' => '',
];

// Use assets/images/profile.jpg when no image is set in the dashboard
if (empty($info['profile_image']) && file_exists(__DIR__ . '/assets/images/profile.jpg')) {
    $info['profile_image'] = 'assets/images/profile.jpg';
}

// Skills grouped by category
$skills_by_cat = [];
$res = $pdo->query('SELECT skill_name, category, proficiency FROM skills ORDER BY category, proficiency DESC, skill_name');
while ($s = $res->fetch()) {
    $skills_by_cat[$s['category']][] = $s;
}

// Experience split by type, current entries first
$exp = ['work' => [], 'education' => []];
$res = $pdo->query('SELECT * FROM experience ORDER BY (end_date IS NULL) DESC, end_date DESC, start_date DESC');
while ($r = $res->fetch()) {
    $exp[$r['type']][] = $r;
}

$projects = $pdo->query('SELECT * FROM projects ORDER BY created_at DESC, id DESC')->fetchAll();

$initials = implode('', array_map(fn($w) => mb_substr($w, 0, 1), array_slice(preg_split('/\s+/', trim($info['full_name'])), 0, 2)));

function period(array $r): string
{
    $start = date('M Y', strtotime($r['start_date']));
    $end   = $r['end_date'] ? date('M Y', strtotime($r['end_date'])) : 'Present';
    return "$start – $end";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($info['full_name'] . ' — ' . $info['title']) ?>">
    <title><?= e($info['full_name']) ?> | Portfolio</title>
    <link rel="stylesheet" href="assets/style.css?v=<?= filemtime(__DIR__ . '/assets/style.css') ?>">
</head>
<body>

<header class="nav" id="nav">
    <div class="container nav-inner">
        <a href="#home" class="logo"><?= e($initials) ?><span>.</span></a>
        <button class="nav-toggle" aria-label="Menu" onclick="document.getElementById('nav-links').classList.toggle('open')">☰</button>
        <nav id="nav-links" class="nav-links">
            <a href="#about">About</a>
            <a href="#gallery">Gallery</a>
            <a href="#skills">Skills</a>
            <a href="#experience">Experience</a>
            <a href="#projects">Projects</a>
            <a href="#contact">Contact</a>
            <a href="admin/login.php" class="nav-admin">Admin</a>
        </nav>
    </div>
</header>

<!-- ============ HERO ============ -->
<section class="hero" id="home">
    <div class="container hero-inner">
        <div class="hero-text">
            <p class="eyebrow">Hello, I'm</p>
            <h1><?= e($info['full_name']) ?></h1>
            <h2><?= e($info['title']) ?></h2>
            <div class="hero-actions">
                <a href="#projects" class="btn btn-primary">View My Work</a>
                <a href="#contact" class="btn btn-ghost">Get in Touch</a>
            </div>
            <div class="socials">
                <?php if ($info['github_url']): ?><a href="<?= e($info['github_url']) ?>" target="_blank" rel="noopener">GitHub</a><?php endif; ?>
                <?php if ($info['linkedin_url']): ?><a href="<?= e($info['linkedin_url']) ?>" target="_blank" rel="noopener">LinkedIn</a><?php endif; ?>
                <?php if ($info['facebook_url']): ?><a href="<?= e($info['facebook_url']) ?>" target="_blank" rel="noopener">Facebook</a><?php endif; ?>
            </div>
        </div>
        <div class="hero-photo">
            <?php if ($info['profile_image']): ?>
                <img src="<?= e($info['profile_image']) ?>" alt="<?= e($info['full_name']) ?>">
            <?php else: ?>
                <div class="avatar"><?= e($initials) ?></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ============ ABOUT ============ -->
<section class="section" id="about">
    <div class="container">
        <h2 class="section-title">About Me</h2>
        <div class="about-grid">
            <p class="about-text"><?= nl2br(e($info['bio'] ?: 'Bio coming soon.')) ?></p>
            <ul class="about-facts">
                <?php if ($info['email']): ?><li><span>Email</span><a href="mailto:<?= e($info['email']) ?>"><?= e($info['email']) ?></a></li><?php endif; ?>
                <?php if ($info['phone']): ?><li><span>Phone</span><?= e($info['phone']) ?></li><?php endif; ?>
                <?php if ($info['address']): ?><li><span>Location</span><?= e($info['address']) ?></li><?php endif; ?>
                <li><span>Projects</span><?= count($projects) ?></li>
            </ul>
        </div>
    </div>
</section>

<!-- ============ GALLERY ============ -->
<section class="section gallery" id="gallery">
    <div class="container">
        <h2 class="section-title">Life Beyond Code</h2>
        <p class="gallery-intro">When I'm not studying IT, you'll find me on the basketball court or out exploring new places.</p>
        <div class="gallery-grid">
            <?php
            $gallery = [
                ['assets/images/gallery-basketball.jpg', 'Basketball',  'On the court, where I learn teamwork and discipline.', '50% 35%'],
                ['assets/images/gallery-nature.jpg',     'Exploring nature', 'Taking a moment among giant trees.',          '50% 60%'],
                ['assets/images/gallery-travel.jpg',     'Traveling',  'Discovering new places and cultures.',                  '62% 55%'],
            ];
            foreach ($gallery as [$src, $title, $caption, $pos]):
                if (!file_exists(__DIR__ . '/' . $src)) continue; ?>
                <figure class="gallery-item" tabindex="0" data-full="<?= e($src) ?>" data-title="<?= e($title) ?>">
                    <img src="<?= e($src) ?>" alt="<?= e($title . ' - ' . $caption) ?>" loading="lazy" style="object-position: <?= e($pos) ?>">
                    <figcaption><strong><?= e($title) ?></strong><span><?= e($caption) ?></span></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div class="lightbox" id="lightbox" aria-hidden="true">
    <button class="lightbox-close" aria-label="Close">&times;</button>
    <img src="" alt="">
</div>

<!-- ============ SKILLS ============ -->
<section class="section alt" id="skills">
    <div class="container">
        <h2 class="section-title">Skills</h2>
        <?php if (!$skills_by_cat): ?>
            <p class="empty">No skills added yet.</p>
        <?php endif; ?>
        <div class="skills-grid">
            <?php foreach ($skills_by_cat as $cat => $list): ?>
                <div class="skill-card">
                    <h3><?= e($cat) ?></h3>
                    <?php foreach ($list as $s): ?>
                        <div class="skill">
                            <div class="skill-head"><span><?= e($s['skill_name']) ?></span><span><?= (int)$s['proficiency'] ?>%</span></div>
                            <div class="bar"><div class="bar-fill" style="--w: <?= (int)$s['proficiency'] ?>%"></div></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ EXPERIENCE ============ -->
<section class="section" id="experience">
    <div class="container">
        <h2 class="section-title">Experience &amp; Education</h2>
        <div class="exp-grid">
            <?php foreach (['work' => '💼 Work Experience', 'education' => '🎓 Education'] as $type => $heading): ?>
                <div>
                    <h3 class="exp-heading"><?= $heading ?></h3>
                    <?php if (!$exp[$type]): ?>
                        <p class="empty">Nothing here yet.</p>
                    <?php endif; ?>
                    <div class="timeline">
                        <?php foreach ($exp[$type] as $r): ?>
                            <div class="tl-item">
                                <span class="tl-date"><?= period($r) ?></span>
                                <h4><?= e($r['title']) ?></h4>
                                <p class="tl-org"><?= e($r['organization']) ?><?= $r['location'] ? ' · ' . e($r['location']) : '' ?></p>
                                <?php if ($r['description']): ?><p><?= nl2br(e($r['description'])) ?></p><?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ PROJECTS ============ -->
<section class="section alt" id="projects">
    <div class="container">
        <h2 class="section-title">Projects</h2>
        <?php if (!$projects): ?>
            <p class="empty">No projects added yet.</p>
        <?php endif; ?>
        <div class="projects-grid">
            <?php foreach ($projects as $p): ?>
                <article class="project-card">
                    <div class="project-img">
                        <?php if ($p['image_url']): ?>
                            <img src="<?= e($p['image_url']) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
                        <?php else: ?>
                            <span><?= e(mb_substr($p['title'], 0, 1)) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="project-body">
                        <h3><?= e($p['title']) ?></h3>
                        <p><?= nl2br(e($p['description'])) ?></p>
                        <div class="tags">
                            <?php foreach (array_filter(array_map('trim', explode(',', (string)$p['tech_stack']))) as $t): ?>
                                <span><?= e($t) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php if ($p['project_url']): ?>
                            <a href="<?= e($p['project_url']) ?>" class="project-link" target="_blank" rel="noopener">View Project →</a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ CONTACT ============ -->
<section class="section contact" id="contact">
    <div class="container center">
        <h2 class="section-title">Let's Work Together</h2>
        <p class="lead">Have a project in mind or just want to say hi? My inbox is open.</p>
        <?php if ($info['email']): ?>
            <a href="mailto:<?= e($info['email']) ?>" class="btn btn-primary btn-lg">✉ <?= e($info['email']) ?></a>
        <?php endif; ?>
    </div>
</section>

<footer class="footer">
    <div class="container">© <?= date('Y') ?> <?= e($info['full_name']) ?>. All rights reserved.</div>
</footer>

<script>
// Close mobile menu after clicking a link
document.querySelectorAll('#nav-links a').forEach(a => a.addEventListener('click', () =>
    document.getElementById('nav-links').classList.remove('open')));
// Shadow on scroll
window.addEventListener('scroll', () =>
    document.getElementById('nav').classList.toggle('scrolled', window.scrollY > 20));
// Animate skill bars when visible
const io = new IntersectionObserver(entries => entries.forEach(en => {
    if (en.isIntersecting) { en.target.classList.add('show'); io.unobserve(en.target); }
}), { threshold: .3 });
document.querySelectorAll('.bar-fill').forEach(b => io.observe(b));
// Gallery lightbox
const lb = document.getElementById('lightbox');
if (lb) {
    const lbImg = lb.querySelector('img');
    const openLb = item => { lbImg.src = item.dataset.full; lbImg.alt = item.dataset.title; lb.classList.add('open'); lb.setAttribute('aria-hidden', 'false'); };
    const closeLb = () => { lb.classList.remove('open'); lb.setAttribute('aria-hidden', 'true'); };
    document.querySelectorAll('.gallery-item').forEach(item => {
        item.addEventListener('click', () => openLb(item));
        item.addEventListener('keydown', ev => { if (ev.key === 'Enter') openLb(item); });
    });
    lb.addEventListener('click', ev => { if (ev.target !== lbImg) closeLb(); });
    document.addEventListener('keydown', ev => { if (ev.key === 'Escape') closeLb(); });
}
</script>
</body>
</html>
