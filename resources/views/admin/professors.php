<?php
$view_instance->extend('layouts.app');
$view_instance->startSection('content');
?>
<section class="dashboard">
    <div class="container">
        <div class="dashboard-header">
            <h1>👨‍🏫 All Professors</h1>
            <p><?= count($professors) ?> professor<?= count($professors) === 1 ? '' : 's' ?> in system</p>
            <a href="/admin" class="btn btn-secondary btn-sm" style="margin-top:8px">← Back to Admin</a>
        </div>

        <div class="card">
            <?php foreach ($professors as $p): ?>
                <div class="application-item" style="margin-bottom:8px">
                    <div class="application-head">
                        <div>
                            <div class="application-title"><?= htmlspecialchars($p['name']) ?></div>
                            <div class="application-program">
                                <?= htmlspecialchars($p['title']) ?> · <?= htmlspecialchars($p['university_name']) ?>
                            </div>
                        </div>
                        <span class="status-badge <?= $p['accepting_students'] ? 'status-accepted' : 'status-rejected' ?>">
                            <?= $p['accepting_students'] ? 'Accepting' : 'Not Accepting' ?>
                        </span>
                    </div>
                    <div class="app-foot">
                        <span>🔬 <?= htmlspecialchars($p['research_area']) ?></span>
                        <span>📄 <?= $p['publications'] ?> publications</span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php $view_instance->endSection(); ?>