<?php
$view_instance->extend('layouts.app');
$view_instance->startSection('content');
?>
<section class="dashboard">
    <div class="container">
        <div class="dashboard-header">
            <h1>🏛️ Universities</h1>
            <p><?= count($universities) ?> universit<?= count($universities) === 1 ? 'y' : 'ies' ?> in system</p>
            <a href="/admin" class="btn btn-secondary btn-sm" style="margin-top:8px">← Back to Admin</a>
        </div>

        <div class="card">
            <?php foreach ($universities as $u): ?>
                <div class="application-item" style="margin-bottom:8px">
                    <div class="application-head">
                        <div>
                            <div class="application-title">#<?= $u['ranking'] ?> · <?= htmlspecialchars($u['name']) ?></div>
                            <div class="application-program"><?= htmlspecialchars($u['city'] . ', ' . $u['country']) ?></div>
                        </div>
                        <div style="display:flex;gap:8px">
                            <span class="status-badge status-submitted"><?= $u['program_count'] ?> programs</span>
                            <span class="status-badge status-reviewing"><?= $u['professor_count'] ?> professors</span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php $view_instance->endSection(); ?>