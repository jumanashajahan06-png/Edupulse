<?php
// input.php — Log Attendance & Study Data
require_once 'includes/auth.php';
require_once 'includes/db.php';

requireLogin();

$uid = currentUserId();
$db  = getDB();

$attSuccess = $attError   = '';
$studySuccess = $studyError = '';

// ── Handle Attendance Form ──────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'attendance') {

    $subject = trim($_POST['subject_name']  ?? '');
    $total   = intval($_POST['total_classes'] ?? 0);
    $attended = intval($_POST['attended']   ?? 0);

    if (!$subject) {
        $attError = 'Subject name is required.';
    } elseif ($total < 1) {
        $attError = 'Total classes must be at least 1.';
    } elseif ($attended < 0 || $attended > $total) {
        $attError = 'Attended classes must be between 0 and total classes.';
    } else {
        $stmt = $db->prepare(
            'INSERT INTO attendance (user_id, subject_name, total_classes, attended)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$uid, $subject, $total, $attended]);
        $attSuccess = "Attendance for <strong>{$subject}</strong> saved successfully!";
    }
}

// ── Handle Study Form ───────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'study') {

    $date  = $_POST['study_date']    ?? '';
    $hours = floatval($_POST['hours_studied'] ?? -1);
    $notes = trim($_POST['notes']    ?? '');

    if (!$date || !strtotime($date)) {
        $studyError = 'Please select a valid date.';
    } elseif ($hours < 0 || $hours > 24) {
        $studyError = 'Hours must be between 0 and 24.';
    } else {
        // Classify burnout server-side (mirrors JS logic)
        if ($hours >= 10)    $burnout = 'High Stress';
        elseif ($hours >= 6) $burnout = 'Moderate';
        else                 $burnout = 'Normal';

        $stmt = $db->prepare(
            'INSERT INTO study_data (user_id, study_date, hours_studied, notes, burnout_status)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$uid, $date, $hours, $notes, $burnout]);
        $studySuccess = "Study session logged! Burnout status: <strong>{$burnout}</strong>.";
    }
}

$currentPage = 'input';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Data — EduPulse</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/nav.php'; ?>

<div class="page-header">
    <div class="container">
        <h1>📋 Log Your Data</h1>
        <p>Record attendance for subjects and log your daily study hours</p>
    </div>
</div>

<section class="section" style="padding-top: 2.5rem">
    <div class="container">
        <div class="grid-2" style="align-items:start; gap:2rem">

            <!-- ── Attendance Form ── -->
            <div class="form-wrap" style="max-width:100%" id="attendance">
                <h3 style="color:var(--navy); margin-bottom:1.5rem">📅 Attendance Entry</h3>

                <?php if ($attError):   ?><div class="alert alert-danger php-alert">⚠ <?= $attError ?></div><?php endif; ?>
                <?php if ($attSuccess): ?><div class="alert alert-success php-alert">✅ <?= $attSuccess ?></div><?php endif; ?>

                <form id="attendanceForm" method="POST" action="input.php#attendance" novalidate>
                    <input type="hidden" name="form_type" value="attendance">

                    <div class="form-group">
                        <label for="subject_name">Subject Name</label>
                        <input type="text" id="subject_name" name="subject_name"
                               value="<?= e($_POST['subject_name'] ?? '') ?>"
                               placeholder="e.g. Data Structures" required>
                        <span class="form-error"></span>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="total_classes">Total Classes Held</label>
                            <input type="number" id="total_classes" name="total_classes"
                                   value="<?= intval($_POST['total_classes'] ?? '') ?>"
                                   min="1" placeholder="e.g. 40" required>
                            <span class="form-error"></span>
                        </div>
                        <div class="form-group">
                            <label for="attended">Classes Attended</label>
                            <input type="number" id="attended" name="attended"
                                   value="<?= intval($_POST['attended'] ?? '') ?>"
                                   min="0" placeholder="e.g. 32" required>
                            <span class="form-error"></span>
                        </div>
                    </div>

                    <!-- Live JS calculator output -->
                    <div id="calcResult" class="calc-result"></div>

                    <button type="submit" class="btn btn-primary btn-full" style="margin-top:1rem">
                        Save Attendance
                    </button>
                </form>

                <!-- Attendance tip -->
                <div style="margin-top:1.2rem; padding:.9rem 1rem; background:#f6f8fb; border-radius:var(--radius); font-size:.85rem; color:var(--muted)">
                    💡 <strong>Tip:</strong> The live calculator will tell you how many classes you can skip — or must attend — to stay above the 75% requirement.
                </div>
            </div>

            <!-- ── Study Form ── -->
            <div class="form-wrap" style="max-width:100%" id="study">
                <h3 style="color:var(--navy); margin-bottom:1.5rem">📚 Study Session Log</h3>

                <?php if ($studyError):   ?><div class="alert alert-danger php-alert">⚠ <?= $studyError ?></div><?php endif; ?>
                <?php if ($studySuccess): ?><div class="alert alert-success php-alert">✅ <?= $studySuccess ?></div><?php endif; ?>

                <form id="studyForm" method="POST" action="input.php#study" novalidate>
                    <input type="hidden" name="form_type" value="study">

                    <div class="form-group">
                        <label for="study_date">Date</label>
                        <input type="date" id="study_date" name="study_date"
                               value="<?= e($_POST['study_date'] ?? date('Y-m-d')) ?>"
                               max="<?= date('Y-m-d') ?>" required>
                        <span class="form-error"></span>
                    </div>

                    <div class="form-group">
                        <label for="hours_studied">
                            Hours Studied &nbsp;
                            <span id="burnoutDisplay" class="burnout-badge burnout-normal" style="display:none"></span>
                        </label>
                        <input type="number" id="hours_studied" name="hours_studied"
                               value="<?= e($_POST['hours_studied'] ?? '') ?>"
                               min="0" max="24" step="0.5"
                               placeholder="e.g. 3.5" required>
                        <span class="form-error"></span>
                    </div>

                    <!-- Hidden burnout field — populated by JS, confirmed server-side -->
                    <input type="hidden" id="burnout_status" name="burnout_status" value="Normal">

                    <div class="form-group">
                        <label for="notes">Notes <span style="color:var(--muted); font-weight:400">(optional)</span></label>
                        <textarea id="notes" name="notes" rows="3"
                                  placeholder="e.g. Covered Chapters 3–5, exam prep..."><?= e($_POST['notes'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full">
                        Log Study Session
                    </button>
                </form>

                <!-- Burnout legend -->
                <div style="margin-top:1.2rem; padding:.9rem 1rem; background:#f6f8fb; border-radius:var(--radius); font-size:.85rem;">
                    <strong style="color:var(--navy)">Burnout Classification:</strong>
                    <div style="display:flex; gap:.6rem; flex-wrap:wrap; margin-top:.5rem">
                        <span class="burnout-badge burnout-normal">Normal (&lt;6h)</span>
                        <span class="burnout-badge burnout-moderate">Moderate (6–9h)</span>
                        <span class="burnout-badge burnout-high">High Stress (10h+)</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Back to dashboard -->
        <div style="text-align:center; margin-top:2rem">
            <a href="dashboard.php" class="btn btn-outline" style="color:var(--navy); border-color:var(--navy)">
                ← Back to Dashboard
            </a>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
