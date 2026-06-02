<?php
$view_instance->extend('layouts.app');
$view_instance->startSection('content');
?>
<section class="dashboard">
    <div class="container">
        <div class="dashboard-header">
            <h1>📋 All Applications</h1>
            <p><?= count($applications) ?> application<?= count($applications) === 1 ? '' : 's' ?> in system</p>
        </div>

        <form method="GET" action="/admin/applications" class="search-bar">
            <select name="type" class="filter-btn">
                <option value="">All Types</option>
                <option value="program" <?= $type === 'program' ? 'selected' : '' ?>>Program</option>
                <option value="scholarship" <?= $type === 'scholarship' ? 'selected' : '' ?>>Scholarship</option>
                <option value="lab" <?= $type === 'lab' ? 'selected' : '' ?>>Lab Inquiry</option>
            </select>
            <select name="status" class="filter-btn">
                <option value="">All Statuses</option>
                <option value="submitted" <?= $status === 'submitted' ? 'selected' : '' ?>>Submitted</option>
                <option value="reviewing" <?= $status === 'reviewing' ? 'selected' : '' ?>>Reviewing</option>
                <option value="accepted" <?= $status === 'accepted' ? 'selected' : '' ?>>Accepted</option>
                <option value="rejected" <?= $status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="/admin/applications" class="btn btn-secondary">Reset</a>
            <a href="/admin" class="btn btn-secondary">← Back</a>
        </form>

        <div class="card">
            <?php foreach ($applications as $a): ?>
                <div class="application-item" style="margin-bottom:8px">
                    <div class="application-head">
                        <div>
                            <div class="application-title">
                                <?= htmlspecialchars($a['student_name']) ?>
                                <span style="font-size:0.8rem;color:var(--text-muted);font-weight:400">(<?= htmlspecialchars($a['student_email']) ?>)</span>
                            </div>
                            <div class="application-program">
                                <?php
                                if ($a['type'] === 'program') echo '📚 ' . htmlspecialchars($a['university_name'] ?? '') . ' — ' . htmlspecialchars($a['program_title'] ?? '');
                                elseif ($a['type'] === 'scholarship') echo '🎓 ' . htmlspecialchars($a['scholarship_name'] ?? '');
                                else echo '📧 Lab inquiry: ' . htmlspecialchars($a['professor_name'] ?? '');
                                ?>
                            </div>
                        </div>
                        <span class="status-badge status-<?= htmlspecialchars($a['status']) ?>"><?= htmlspecialchars($a['status']) ?></span>
                    </div>
                    <div class="app-foot">
                        <span>Submitted: <?= $a['submitted_at'] ? htmlspecialchars(date('M d, Y', strtotime($a['submitted_at']))) : '—' ?></span>
                        <a href="/admin/students/<?= $a['user_id'] ?>">View Student →</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php $view_instance->endSection(); ?>