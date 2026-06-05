<?php
$view_instance->extend('layouts.app');
$view_instance->startSection('content');
?>
<section class="dashboard">
    <div class="container">
        <div class="dashboard-header">
            <h1>👥 All Students</h1>
            <p><?= count($students) ?> student<?= count($students) === 1 ? '' : 's' ?> registered</p>
        </div>

        <form method="GET" action="/admin/students" class="search-bar">
            <input type="text" name="q" class="search-input" placeholder="Search by name or email..." value="<?= htmlspecialchars($q) ?>">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="/admin/students" class="btn btn-secondary">Reset</a>
            <a href="/admin" class="btn btn-secondary">← Back to Admin</a>
        </form>

        <div class="card">
            <?php if (empty($students)): ?>
                <div class="empty-state"><p>No students found.</p></div>
            <?php else: foreach ($students as $s): ?>
                <a href="/admin/students/<?= $s['id'] ?>" class="saved-item-link">
                    <div class="application-item" style="margin-bottom:8px">
                        <div class="application-head">
                            <div>
                                <div class="application-title"><?= htmlspecialchars($s['name']) ?></div>
                                <div class="application-program"><?= htmlspecialchars($s['email']) ?> · <?= htmlspecialchars($s['phone'] ?? 'No phone') ?></div>
                            </div>
                            <div style="display:flex;gap:8px;align-items:center">
                                <span class="status-badge status-submitted"><?= $s['app_count'] ?> application<?= $s['app_count'] == 1 ? '' : 's' ?></span>
                                <?php if ($s['accepted_count'] > 0): ?>
                                    <span class="status-badge status-accepted"><?= $s['accepted_count'] ?> accepted</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="app-foot">
                            <span>Joined: <?= htmlspecialchars(date('M d, Y', strtotime($s['created_at']))) ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; endif; ?>
        </div>
    </div>
</section>
<?php $view_instance->endSection(); ?>