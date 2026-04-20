<?php
// contact.php — Contact Page
require_once 'includes/auth.php';
$currentPage = 'contact';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact — EduPulse</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/nav.php'; ?>

<div class="page-header">
    <div class="container">
        <h1>📬 Contact Us</h1>
        <p>Questions, feedback, or suggestions — we'd love to hear from you</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="grid-2" style="align-items:start; gap:3rem">

            <!-- Contact Form -->
            <div class="form-wrap" style="max-width:100%">
                <h3 style="color:var(--navy); margin-bottom:1.5rem">Send a Message</h3>
                <form id="contactForm" novalidate>

                    <div class="form-group">
                        <label for="c_name">Your Name</label>
                        <input type="text" id="c_name" name="c_name" placeholder="Full name" required>
                        <span class="form-error"></span>
                    </div>

                    <div class="form-group">
                        <label for="c_email">Email Address</label>
                        <input type="email" id="c_email" name="c_email" placeholder="you@example.com" required>
                        <span class="form-error"></span>
                    </div>

                    <div class="form-group">
                        <label for="c_subject">Subject</label>
                        <select id="c_subject" name="c_subject">
                            <option value="">Select a topic</option>
                            <option>General Enquiry</option>
                            <option>Feature Request</option>
                            <option>Bug Report</option>
                            <option>Academic Support</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="c_message">Message</label>
                        <textarea id="c_message" name="c_message" rows="5"
                                  placeholder="Write your message here (min. 10 characters)..." required></textarea>
                        <span class="form-error"></span>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full">Send Message →</button>
                </form>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 style="color:var(--navy); margin-bottom:1.5rem">Get in Touch</h3>

                <?php
                $contacts = [
                    ['📧', 'Email', 'support@edupulse.edu', 'For general queries and support'],
                    ['📞', 'Phone', '+91 98765 43210', 'Mon–Fri, 9am–5pm IST'],
                    ['🏫', 'Address', 'Dept. of Computer Science,Jain University, Bengaluru – 560112', ''],
                    ['⏰', 'Office Hours', 'Monday to Friday', '9:00 AM – 5:00 PM'],
                ];
                foreach ($contacts as $c): ?>
                <div style="display:flex; gap:1rem; margin-bottom:1.5rem; align-items:flex-start">
                    <div style="width:44px; height:44px; background:rgba(245,166,35,.15); border-radius:10px;
                                display:flex; align-items:center; justify-content:center; font-size:1.2rem; flex-shrink:0">
                        <?= $c[0] ?>
                    </div>
                    <div>
                        <div style="font-weight:600; color:var(--navy); font-size:.9rem"><?= $c[1] ?></div>
                        <div style="color:var(--muted); font-size:.9rem; margin-top:.15rem"><?= $c[2] ?></div>
                        <?php if ($c[3]): ?><div style="color:var(--muted); font-size:.82rem"><?= $c[3] ?></div><?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>

                <hr class="divider">

                <div class="card" style="background:var(--navy); color:var(--white);">
                    <h4 style="color:var(--amber); margin-bottom:.6rem">📚 Need Academic Help?</h4>
                    <p style="color:rgba(255,255,255,.6); font-size:.88rem">
                        Visit your college's academic support centre or speak with your faculty advisor for personalised guidance on attendance and study planning.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section" style="background:#f0f3f7; padding:60px 5%">
    <div class="container">
        <p class="section-label">FAQ</p>
        <h2 class="section-title">Frequently Asked Questions</h2>
        <div class="grid-2" style="margin-top:2rem">
            <?php
            $faqs = [
                ['How is attendance percentage calculated?', "It's simply (attended / total) × 100. We also compute how many classes you can skip or must attend to stay at the 75% threshold."],
                ['How is burnout status determined?', 'Based on daily study hours: below 6h = Normal, 6–9.9h = Moderate, 10h+ = High Stress. It\'s a starting point, not a medical diagnosis.'],
                ['Is my data private?', 'Yes. Your data is linked only to your account and is never shared. Passwords are bcrypt-hashed and never stored in plain text.'],
                ['Can I delete my data?', 'Currently you can contact support to request deletion. A self-serve option is on our roadmap.'],
            ];
            foreach ($faqs as $faq): ?>
            <div class="card">
                <h4 style="color:var(--navy); margin-bottom:.5rem">❓ <?= $faq[0] ?></h4>
                <p style="font-size:.9rem"><?= $faq[1] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
