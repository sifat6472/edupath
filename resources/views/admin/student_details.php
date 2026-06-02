<?php
$view_instance->extend('layouts.app');
$view_instance->startSection('content');
?>
<section class="dashboard">
    <div class="container">
        <a href="/admin/students" style="color:var(--text-secondary);font-size:0.9rem">← Back to Students</a>

        <div class="card" style="margin-top:16px;margin-bottom:20px">
            <h2 style="margin-bottom:6px"><?= htmlspecialchars($student['name']) ?></h2>
            <p class="text-secondary"><?= htmlspecialchars($student['email']) ?></p>
            <div class="detail-grid-2">
                <div class="detail-item"><div class="label">Phone</div><div class="value"><?= htmlspecialchars($student['phone'] ?? '—') ?></div></div>
                <div class="detail-item"><div class="label">Joined</div><div class="value"><?= htmlspecialchars(date('M d, Y', strtotime($student['created_at']))) ?></div></div>
                <div class="detail-item"><div class="label">Total Applications</div><div class="value"><?= count($applications) ?></div></div>
                <div class="detail-item"><div class="label">Role</div><div class="value"><?= htmlspecialchars(ucfirst($student['role'])) ?></div></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><div class="card-title">📋 Applications</div></div>
            <?php if (empty($applications)): ?>
                <div class="empty-state"><p>This student hasn't applied to anything yet.</p></div>
            <?php else: foreach ($applications as $a): ?>
                <div class="application-item" style="margin-bottom:8px">
                    <div class="application-head">
                        <div>
                            <div class="application-title">
                                <?php
                                if ($a['type'] === 'program') echo htmlspecialchars($a['university_name'] ?? '—');
                                elseif ($a['type'] === 'scholarship') echo htmlspecialchars($a['scholarship_name'] ?? '—');
                                else echo htmlspecialchars($a['professor_name'] ?? 'Professor');
                                ?>
                            </div>
                            <div class="application-program">
                                <?php
                                if ($a['type'] === 'program') echo htmlspecialchars($a['program_title'] ?? '');
                                elseif ($a['type'] === 'scholarship') echo 'Scholarship';
                                else echo '📧 Lab inquiry';
                                ?>
                            </div>
                        </div>
                        <span class="status-badge status-<?= htmlspecialchars($a['status']) ?>"><?= htmlspecialchars($a['status']) ?></span>
                    </div>
                    <div class="app-foot">
                        <span>Submitted: <?= $a['submitted_at'] ? htmlspecialchars(date('M d, Y', strtotime($a['submitted_at']))) : '—' ?></span>
                        <?php if ($a['deadline']): ?>
                            <span>Deadline: <?= htmlspecialchars(date('M d, Y', strtotime($a['deadline']))) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</section>
<?php $view_instance->endSection(); ?>