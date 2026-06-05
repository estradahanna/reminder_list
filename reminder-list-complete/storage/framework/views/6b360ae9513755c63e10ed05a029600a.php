<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .stat-card-1 { background: linear-gradient(135deg, #4f46e5, #7c3aed); }
    .stat-card-2 { background: linear-gradient(135deg, #0891b2, #0284c7); }
    .stat-card-3 { background: linear-gradient(135deg, #16a34a, #15803d); }
    .stat-card-4 { background: linear-gradient(135deg, #dc2626, #b91c1c); }
    .upcoming-item { border-left: 3px solid #4f46e5; padding-left: 12px; margin-bottom: 12px; }
    .upcoming-item .reminder-time { font-size: .78rem; color: #64748b; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-card-1 d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-number"><?php echo e($totalUsers); ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-card-2 d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-number"><?php echo e($myReminders); ?></div>
                <div class="stat-label">My Reminders</div>
            </div>
            <div class="stat-icon"><i class="bi bi-bell-fill"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-card-3 d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-number"><?php echo e($doneCount); ?></div>
                <div class="stat-label">Completed</div>
            </div>
            <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-card-4 d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-number"><?php echo e($pendingCount); ?></div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-icon"><i class="bi bi-clock-fill"></i></div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <!-- Monthly Reminders Line Chart -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-graph-up me-2 text-primary"></i>Monthly Reminders (Last 6 Months)
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <!-- Status Doughnut -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-pie-chart-fill me-2 text-primary"></i>Reminder Status
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="statusChart" style="max-height:220px"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Priority Bar Chart -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-bar-chart-fill me-2 text-primary"></i>Reminders by Priority
            </div>
            <div class="card-body">
                <canvas id="priorityChart" height="120"></canvas>
            </div>
        </div>
    </div>
    <!-- Upcoming Reminders -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-event me-2 text-primary"></i>Upcoming Reminders</span>
                <a href="<?php echo e(route('reminders.index')); ?>" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                <?php $__empty_1 = true; $__currentLoopData = $upcomingReminders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reminder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="upcoming-item">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-600"><?php echo e($reminder->title); ?></div>
                            <div class="reminder-time"><i class="bi bi-clock me-1"></i><?php echo e($reminder->remind_at->format('M d, Y h:i A')); ?></div>
                        </div>
                        <span class="badge bg-<?php echo e($reminder->priority_badge); ?>"><?php echo e($reminder->priority); ?></span>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center text-muted py-4">
                    <i class="bi bi-calendar-x fs-3 d-block mb-2"></i>No upcoming reminders
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Monthly Line Chart
    new Chart(document.getElementById('monthlyChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($monthLabels, 15, 512) ?>,
            datasets: [{
                label: 'Reminders Created',
                data: <?php echo json_encode($monthlyData, 15, 512) ?>,
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79,70,229,.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#4f46e5',
                pointRadius: 5,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });

    // Status Doughnut
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Done', 'Overdue'],
            datasets: [{
                data: [<?php echo e($pendingCount); ?>, <?php echo e($doneCount); ?>, <?php echo e($overdueCount); ?>],
                backgroundColor: ['#4f46e5', '#16a34a', '#dc2626'],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            cutout: '65%',
            plugins: {
                legend: { position: 'bottom', labels: { padding: 15 } }
            }
        }
    });

    // Priority Bar Chart
    new Chart(document.getElementById('priorityChart'), {
        type: 'bar',
        data: {
            labels: ['High', 'Medium', 'Low'],
            datasets: [{
                label: 'Reminders',
                data: [<?php echo e($highPriority); ?>, <?php echo e($mediumPriority); ?>, <?php echo e($lowPriority); ?>],
                backgroundColor: ['#dc2626', '#d97706', '#16a34a'],
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\reminder-list-complete\resources\views/dashboard/index.blade.php ENDPATH**/ ?>