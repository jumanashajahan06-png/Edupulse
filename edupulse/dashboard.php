<?php
// dashboard.php — Main Student Dashboard
require_once 'includes/auth.php';
require_once 'includes/db.php';

requireLogin(); // Redirect if not logged in

$uid = currentUserId();
$db  = getDB();

// ── Fetch user info ──
$userStmt = $db->prepare('SELECT full_name, course, year FROM users WHERE id = ?');
$userStmt->execute([$uid]);
$user = $userStmt->fetch();

// ── Fetch attendance records ──
$attStmt = $db->prepare(
    'SELECT * FROM attendance WHERE user_id = ? ORDER BY recorded_at DESC'
);
$attStmt->execute([$uid]);
$attendanceRows = $attStmt->fetchAll();

// ── Fetch study records (last 7 days) ──
$studyStmt = $db->prepare(
    'SELECT * FROM study_data WHERE user_id = ?
     ORDER BY study_date DESC LIMIT 14'
);
$studyStmt->execute([$uid]);
$studyRows = $studyStmt->fetchAll();

// ── Aggregate stats ──
$totalSubjects   = count($attendanceRows);
$lowAttendance   = array_filter($attendanceRows, fn($r) => $r['percentage'] < 75);
$avgAttendance   = $totalSubjects
    ? round(array_sum(array_column($attendanceRows, 'percentage')) / $totalSubjects, 1)
    : 0;

$totalStudyDays  = count($studyRows);
$avgStudyHours   = $totalStudyDays
    ? round(array_sum(array_column($studyRows, 'hours_studied')) / $totalStudyDays, 1)
    : 0;

// Latest burnout status
$latestBurnout   = !empty($studyRows) ? $studyRows[0]['burnout_status'] : 'N/A';

// Burnout CSS class
function burnoutClass(string $s): string {
    return match($s) {
        'High Stress' => 'burnout-high',
        'Moderate'    => 'burnout-moderate',
        default       => 'burnout-normal',
    };
}

$currentPage = 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — EduPulse</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/nav.php'; ?>

<div class="page-header">
    <div class="container flex-between">
        <div>
            <h1>📊 Dashboard</h1>
            <p>Welcome back, <?= e($user['full_name']) ?>
               <?php if ($user['course']): ?> &middot; <?= e($user['course']) ?><?php endif; ?>
               <?php if ($user['year']): ?>  &middot; Year <?= (int)$user['year'] ?><?php endif; ?>
            </p>
        </div>
        <a href="input.php" class="btn btn-primary btn-sm">+ Log Data</a>
    </div>
</div>

<section class="section" style="padding-top:2rem">
    <div class="container">

        <!-- ── Alerts ── -->
        <?php if (!empty($lowAttendance)): ?>
        <div class="alert alert-danger php-alert">
            🚨 <strong>Attendance Alert:</strong> <?= count($lowAttendance) ?> subject(s) have attendance below 75%.
            Check the table below for details.
        </div>
        <?php endif; ?>

        <?php if ($latestBurnout === 'High Stress'): ?>
        <div class="alert alert-danger php-alert">
            🔥 <strong>Burnout Warning:</strong> Your recent study hours indicate <strong>High Stress</strong>.
            Please take breaks and rest.
        </div>
        <?php elseif ($latestBurnout === 'Moderate'): ?>
        <div class="alert alert-warn php-alert">
            ⚠️ <strong>Moderate Stress Detected:</strong> You're studying intensively. Monitor your energy levels.
        </div>
        <?php endif; ?>

        <!-- ── Stat Cards ── -->
        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-label">Avg Attendance</div>
                <div class="stat-value"><?= $avgAttendance ?>%</div>
                <div class="stat-sub">Across <?= $totalSubjects ?> subject(s)</div>
            </div>
            <div class="stat-card green-top">
                <div class="stat-label">Avg Study Hours</div>
                <div class="stat-value"><?= $avgStudyHours ?>h</div>
                <div class="stat-sub">Per day (last <?= $totalStudyDays ?> logged)</div>
            </div>
            <div class="stat-card <?= $latestBurnout==='High Stress' ? 'red-top' : ($latestBurnout==='Moderate'?'':'green-top') ?>">
                <div class="stat-label">Burnout Status</div>
                <div class="stat-value" style="font-size:1.5rem; margin-top:.4rem">
                    <span class="burnout-badge <?= burnoutClass($latestBurnout) ?>"><?= e($latestBurnout) ?></span>
                </div>
                <div class="stat-sub">Based on latest study log</div>
            </div>
            <div class="stat-card navy-top">
                <div class="stat-label">Low Attendance Subjects</div>
                <div class="stat-value" style="color:<?= count($lowAttendance) > 0 ? 'var(--danger)' : 'var(--success)' ?>">
                    <?= count($lowAttendance) ?>
                </div>
                <div class="stat-sub">Need &ge;75% to be safe</div>
            </div>
        </div>

        <!-- ── Attendance Table ── -->
        <div class="flex-between mb-2">
            <h3 style="color:var(--navy)">📅 Attendance Records</h3>
            <a href="input.php#attendance" class="btn btn-primary btn-sm">+ Add Subject</a>
        </div>

        <?php if (empty($attendanceRows)): ?>
            <div class="alert alert-info">No attendance data yet. <a href="input.php">Log your first entry →</a></div>
        <?php else: ?>
        <div class="table-wrap mb-3">
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Attended</th>
                        <th>Total</th>
                        <th>Percentage</th>
                        <th>Prediction</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($attendanceRows as $row):
                    $pct      = floatval($row['percentage']);
                    $total    = intval($row['total_classes']);
                    $attended = intval($row['attended']);
                    $isLow    = $pct < 75;

                    // Prediction logic
                    if ($pct >= 75) {
                        $canSkip = floor($attended - 0.75 * $total);
                        $pred    = $canSkip > 0
                            ? "Can skip {$canSkip} class(es)"
                            : "Attend all — barely safe";
                    } else {
                        $needed  = ceil((0.75 * $total - $attended) / 0.25);
                        $pred    = "Need {$needed} more class(es)";
                    }
                ?>
                <tr>
                    <td><strong><?= e($row['subject_name']) ?></strong></td>
                    <td><?= $attended ?></td>
                    <td><?= $total ?></td>
                    <td>
                        <div><?= number_format($pct, 1) ?>%</div>
                        <div class="progress-wrap" style="width:100px">
                            <div class="progress-bar-bg">
                                <div class="progress-bar-fill <?= $isLow ? 'red' : 'green' ?>"
                                     style="width:<?= min($pct, 100) ?>%"></div>
                            </div>
                        </div>
                    </td>
                    <td style="font-size:.85rem; color:var(--muted)"><?= e($pred) ?></td>
                    <td>
                        <?php if ($isLow): ?>
                            <span style="color:var(--danger); font-weight:600; font-size:.85rem">⚠ Low</span>
                        <?php else: ?>
                            <span style="color:var(--success); font-weight:600; font-size:.85rem">✓ Safe</span>
                        <?php endif; ?>
                    </td>
                    <td style="font-size:.82rem; color:var(--muted)">
                        <?= date('d M Y', strtotime($row['recorded_at'])) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <!-- ── Study Table ── -->
        <div class="flex-between mb-2">
            <h3 style="color:var(--navy)">📚 Study Log (Recent)</h3>
            <a href="input.php#study" class="btn btn-primary btn-sm">+ Log Study</a>
        </div>

        <?php if (empty($studyRows)): ?>
            <div class="alert alert-info">No study sessions logged yet. <a href="input.php">Add your first →</a></div>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Hours Studied</th>
                        <th>Burnout Status</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($studyRows as $row): ?>
                <tr>
                    <td><?= date('d M Y', strtotime($row['study_date'])) ?></td>
                    <td><strong><?= number_format($row['hours_studied'], 1) ?>h</strong></td>
                    <td>
                        <span class="burnout-badge <?= burnoutClass($row['burnout_status']) ?>">
                            <?= e($row['burnout_status']) ?>
                        </span>
                    </td>
                    <td style="font-size:.85rem; color:var(--muted)">
                        <?= e($row['notes'] ?: '—') ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
