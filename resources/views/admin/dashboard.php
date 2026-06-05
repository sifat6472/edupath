<?php
$view_instance->extend('layouts.app');
$view_instance->startSection('content');
?>
<section class="dashboard">
    <div class="container">
        <div class="dashboard-header">
            <h1>🛡️ Admin Dashboard</h1>
            <p>System-wide statistics and tracking</p>
        </div>

        <!-- Top-level stats -->
        <div class="stats-row" style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr))">
            <div class="stat-card"><div class="stat-card-info"><div class="label">Students</div><div class="value"><?= $stats['total_students'] ?></div></div><div class="stat-card-icon">👥</div></div>
            <div class="stat-card"><div class="stat-card-info"><div class="label">Professors</div><div class="value"><?= $stats['total_professors'] ?></div></div><div class="stat-card-icon">👨‍🏫</div></div>
            <div class="stat-card"><div class="stat-card-info"><div class="label">Universities</div><div class="value"><?= $stats['total_universities'] ?></div></div><div class="stat-card-icon">🏛️</div></div>
            <div class="stat-card"><div class="stat-card-info"><div class="label">Programs</div><div class="value"><?= $stats['total_programs'] ?></div></div><div class="stat-card-icon">📚</div></div>
            <div class="stat-card"><div class="stat-card-info"><div class="label">Scholarships</div><div class="value"><?= $stats['total_scholarships'] ?></div></div><div class="stat-card-icon">🎓</div></div>
            <div class="stat-card"><div class="stat-card-info"><div class="label">Applications</div><div class="value"><?= $stats['total_applications'] ?></div></div><div class="stat-card-icon">📋</div></div>
            <div class="stat-card"><div class="stat-card-info"><div class="label">Pending</div><div class="value"><?= $stats['pending_applications'] ?></div></div><div class="stat-card-icon">⏳</div></div>
            <div class="stat-card"><div class="stat-card-info"><div class="label">Accepted</div><div class="value"><?= $stats['accepted_applications'] ?></div></div><div class="stat-card-icon">✅</div></div>
        </div>

        <!-- Quick navigation -->
        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:24px">
            <a href="/admin/students" class="btn btn-primary">View All Students</a>
            <a href="/admin/applications" class="btn btn-primary">View All Applications</a>
            <a href="/admin/universities" class="btn btn-secondary">Universities</a>
            <a href="/admin/professors" class="btn btn-secondary">Professors</a>
        </div>

        <div class="dashboard-grid">
            <div class="card">
                <div class="card-header"><div class="card-title">📊 Applications by Status</div></div>
                <?php if (empty($byStatus)): ?>
                    <p class="text-muted">No data.</p>
                <?php else: foreach ($byStatus as $row): ?>
                    <div class="application-item" style="margin-bottom:8px">
                        <div class="application-head">
                            <div class="application-title"><?= htmlspecialchars(ucfirst($row['status'])) ?></div>
                            <span class="status-badge status-<?= htmlspecialchars($row['status']) ?>"><?= $row['count'] ?></span>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>

            <div class="card">
                <div class="card-header"><div class="card-title">🏆 Top Universities by Applications</div></div>
                <?php if (empty($byUniversity)): ?>
                    <p class="text-muted">No data.</p>
                <?php else: foreach ($byUniversity as $row): ?>
                    <div class="application-item" style="margin-bottom:8px">
                        <div class="application-head">
                            <div class="application-title"><?= htmlspecialchars($row['university']) ?></div>
                            <span class="status-badge status-submitted"><?= $row['count'] ?> application<?= $row['count'] == 1 ? '' : 's' ?></span>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>

        <div class="card" style="margin-top:20px">
            <div class="card-header"><div class="card-title">🎓 Most Popular Scholarships</div></div>
            <?php if (empty($popularScholarships)): ?>
                <p class="text-muted">No data.</p>
            <?php else: foreach ($popularScholarships as $row): ?>
                <div class="application-item" style="margin-bottom:8px">
                    <div class="application-head">
                        <div>
                            <div class="application-title"><?= htmlspecialchars($row['name']) ?></div>
                            <div class="application-program"><?= htmlspecialchars($row['provider']) ?></div>
                        </div>
                        <span class="status-badge status-submitted"><?= $row['apps'] ?> application<?= $row['apps'] == 1 ? '' : 's' ?></span>
                    </div>
                </div>
            <?php endforeach; endif; ?>
        </div>

        <div class="card" style="margin-top:20px">
            <div class="card-header"><div class="card-title">🕐 Recent Applications</div></div>
            <?php foreach ($recent as $a): ?>
                <div class="application-item" style="margin-bottom:8px">
                    <div class="application-head">
                        <div>
                            <div class="application-title"><?= htmlspecialchars($a['student_name']) ?></div>
                            <div class="application-program">
                                <?php
                                if ($a['type'] === 'program') echo htmlspecialchars(($a['university_name'] ?? '') . ' — ' . ($a['program_title'] ?? ''));
                                elseif ($a['type'] === 'scholarship') echo '🎓 ' . htmlspecialchars($a['scholarship_name'] ?? '');
                                else echo '📧 Lab inquiry';
                                ?>
                            </div>
                        </div>
                        <span class="status-badge status-<?= htmlspecialchars($a['status']) ?>"><?= htmlspecialchars($a['status']) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php $view_instance->endSection(); ?>