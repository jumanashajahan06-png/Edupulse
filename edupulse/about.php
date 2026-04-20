<?php
// about.php — About EduPulse
require_once 'includes/auth.php';
$currentPage = 'about';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About — EduPulse</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/nav.php'; ?>

<div class="page-header">
    <div class="container">
        <h1>About EduPulse</h1>
        <p>Understanding the mission behind the platform</p>
    </div>
</div>

<!-- Mission -->
<section class="section">
    <div class="container">
        <div class="grid-2" style="align-items:center; gap:3rem">
            <div>
                <p class="section-label">Our Mission</p>
                <h2 class="section-title">Built by Students, for Students</h2>
                <p style="margin-bottom:1rem">EduPulse was born from a simple observation: students work hard, but often without visibility into how they're doing until it's too late — attendance has dropped below 75%, stress has peaked, or exam prep hasn't even started.</p>
                <p style="margin-bottom:1rem">Our goal is to give every student a real-time pulse on their academic health: where they stand today, where they're headed, and what they can do about it right now.</p>
                <p>We believe academic success is not just about studying more — it's about studying <em>smarter</em> and taking care of your mental health along the way.</p>
            </div>
            <div>
                <div class="card" style="background:var(--navy); color:var(--white); text-align:center; padding:3rem 2rem;">
                    <div style="font-size:4rem; margin-bottom:1rem">📊</div>
                    <h2 style="color:var(--amber); font-size:3rem">75%</h2>
                    <p style="color:rgba(255,255,255,.6); margin-top:.5rem">The attendance threshold every student must know and maintain.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Banner -->
<section style="background:var(--amber); padding:60px 5%;">
    <div class="container">
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:2rem; text-align:center;">
            <?php
            $stats = [
                ['3', 'Core Modules'],
                ['75%', 'Attendance Alert Threshold'],
                ['10hrs', 'High Stress Trigger Point'],
                ['100%', 'Free to Use'],
            ];
            foreach ($stats as $s): ?>
            <div>
                <div style="font-family:'DM Serif Display',serif; font-size:2.5rem; color:var(--navy); font-weight:700"><?= $s[0] ?></div>
                <div style="font-weight:600; color:rgba(13,27,42,.7); font-size:.9rem"><?= $s[1] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Burnout Logic Explained -->
<section class="section">
    <div class="container">
        <p class="section-label">How It Works</p>
        <h2 class="section-title">Our Burnout Detection Model</h2>
        <p class="section-subtitle">Simple, transparent rules you can understand — not a black box.</p>

        <div class="grid-3" style="margin-top:2.5rem">
            <div class="card" style="border-top:4px solid var(--success)">
                <span class="burnout-badge burnout-normal" style="margin-bottom:1rem">● Normal</span>
                <h4>0 – 5.9 hours/day</h4>
                <p style="margin-top:.5rem; font-size:.9rem">Healthy balance. Keep it up! You're managing your study load well without signs of overexertion.</p>
            </div>
            <div class="card" style="border-top:4px solid var(--warn)">
                <span class="burnout-badge burnout-moderate" style="margin-bottom:1rem">● Moderate</span>
                <h4>6 – 9.9 hours/day</h4>
                <p style="margin-top:.5rem; font-size:.9rem">Working hard. Consider taking short breaks, maintaining sleep, and watching for fatigue signals.</p>
            </div>
            <div class="card" style="border-top:4px solid var(--danger)">
                <span class="burnout-badge burnout-high" style="margin-bottom:1rem">● High Stress</span>
                <h4>10+ hours/day</h4>
                <p style="margin-top:.5rem; font-size:.9rem">Critical zone. Prolonged overload leads to burnout. Rest, talk to someone, and revise your schedule.</p>
            </div>
        </div>
    </div>
</section>

<!-- Tech Stack -->
<section class="section" style="background:#f0f3f7">
    <div class="container">
        <p class="section-label">Technology</p>
        <h2 class="section-title">Built With</h2>
        <div class="grid-3" style="margin-top:2rem">
            <?php
            $tech = [
                ['🌐', 'Frontend', 'HTML5, CSS3, Vanilla JavaScript — responsive, accessible, no frameworks needed.'],
                ['⚙️', 'Backend',  'PHP 8 with PDO — secure form handling, session management, and password hashing.'],
                ['🗄️', 'Database', 'MySQL — structured tables for users, attendance, and study data with referential integrity.'],
            ];
            foreach ($tech as $t): ?>
            <div class="card">
                <div style="font-size:2.5rem; margin-bottom:.8rem"><?= $t[0] ?></div>
                <h4 style="color:var(--navy); margin-bottom:.4rem"><?= $t[1] ?></h4>
                <p style="font-size:.9rem"><?= $t[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
