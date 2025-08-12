<?php require_once 'views/layout/header.php'; ?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-speedometer2"></i> داشبورد مدیریت</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">داشبورد</li>
                </ol>
            </nav>
        </div>
        <div class="text-end">
            <small class="text-light">آخرین بروزرسانی: <?= date('Y/m/d H:i') ?></small>
        </div>
    </div>
</div>

<!-- کارت‌های آمار کلی -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stats-number"><?= $device_stats['total_devices'] ?? 0 ?></div>
                        <div>کل دستگاه‌ها</div>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-cpu" style="font-size: 2.5em; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stats-number"><?= $device_stats['online_devices'] ?? 0 ?></div>
                        <div>دستگاه‌های آنلاین</div>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-wifi" style="font-size: 2.5em; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stats-number"><?= $device_stats['active_devices'] ?? 0 ?></div>
                        <div>دستگاه‌های فعال</div>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-check-circle" style="font-size: 2.5em; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stats-number"><?= $device_stats['maintenance_devices'] ?? 0 ?></div>
                        <div>در تعمیرات</div>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-tools" style="font-size: 2.5em; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- نمودار وضعیت دستگاه‌ها -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-bar-chart"></i> وضعیت دستگاه‌ها</h5>
            </div>
            <div class="card-body">
                <canvas id="deviceStatusChart" height="100"></canvas>
            </div>
        </div>
    </div>
    
    <!-- آخرین اعلان‌ها -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-bell"></i> اعلان‌های سیستم</h5>
            </div>
            <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                <?php if (!empty($offline_devices)): ?>
                    <?php foreach ($offline_devices as $device): ?>
                    <div class="alert alert-warning py-2 mb-2">
                        <small>
                            <i class="bi bi-exclamation-triangle"></i>
                            <strong><?= htmlspecialchars($device['device_name']) ?></strong> آفلاین است
                            <br><span class="text-muted">آخرین اتصال: <?= $device['last_seen'] ? date('Y/m/d H:i', strtotime($device['last_seen'])) : 'نامشخص' ?></span>
                        </small>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <?php if (!empty($maintenance_devices)): ?>
                    <?php foreach ($maintenance_devices as $device): ?>
                    <div class="alert alert-info py-2 mb-2">
                        <small>
                            <i class="bi bi-info-circle"></i>
                            <strong><?= htmlspecialchars($device['device_name']) ?></strong> نیاز به تعمیر دارد
                            <br><span class="text-muted">آخرین تعمیر: <?= $device['last_maintenance'] ? date('Y/m/d', strtotime($device['last_maintenance'])) : 'هرگز' ?></span>
                        </small>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <?php if (empty($offline_devices) && empty($maintenance_devices)): ?>
                <div class="text-center text-muted py-3">
                    <i class="bi bi-check-circle" style="font-size: 2em;"></i>
                    <p class="mt-2 mb-0">همه دستگاه‌ها در وضعیت عادی هستند</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- جدول دستگاه‌ها -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-list"></i> لیست دستگاه‌ها</h5>
                <a href="/devices" class="btn btn-primary btn-sm">
                    مشاهده همه <i class="bi bi-arrow-left"></i>
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>سریال دستگاه</th>
                                <th>نام دستگاه</th>
                                <th>مکان</th>
                                <th>وضعیت</th>
                                <th>آخرین اتصال</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($devices_with_status)): ?>
                                <?php foreach (array_slice($devices_with_status, 0, 10) as $device): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($device['device_serial']) ?></strong>
                                    </td>
                                    <td><?= htmlspecialchars($device['device_name']) ?></td>
                                    <td>
                                        <small class="text-muted">
                                            <?= htmlspecialchars(substr($device['location'] ?? 'نامشخص', 0, 30)) ?>
                                            <?= strlen($device['location'] ?? '') > 30 ? '...' : '' ?>
                                        </small>
                                    </td>
                                    <td>
                                        <?php 
                                        $statusClass = 'secondary';
                                        $statusText = 'نامشخص';
                                        
                                        if ($device['online_status'] === 'online' && $device['last_seen'] && strtotime($device['last_seen']) > (time() - 900)) {
                                            $statusClass = 'success';
                                            $statusText = 'آنلاین';
                                        } elseif ($device['last_seen']) {
                                            $statusClass = 'danger';
                                            $statusText = 'آفلاین';
                                        }
                                        ?>
                                        <span class="badge bg-<?= $statusClass ?>">
                                            <?= $statusText ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small>
                                            <?= $device['last_seen'] ? date('Y/m/d H:i', strtotime($device['last_seen'])) : 'هرگز' ?>
                                        </small>
                                    </td>
                                    <td>
                                        <a href="/devices/view/<?= $device['device_serial'] ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 2em;"></i>
                                    <p class="mt-2 mb-0">هیچ دستگاهی یافت نشد</p>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// نمودار وضعیت دستگاه‌ها
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('deviceStatusChart').getContext('2d');
    
    const chart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['آنلاین', 'آفلاین', 'در تعمیرات', 'غیرفعال'],
            datasets: [{
                data: [
                    <?= $device_stats['online_devices'] ?? 0 ?>,
                    <?= ($device_stats['active_devices'] ?? 0) - ($device_stats['online_devices'] ?? 0) ?>,
                    <?= $device_stats['maintenance_devices'] ?? 0 ?>,
                    <?= ($device_stats['total_devices'] ?? 0) - ($device_stats['active_devices'] ?? 0) ?>
                ],
                backgroundColor: [
                    '#28a745',
                    '#dc3545',
                    '#ffc107',
                    '#6c757d'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        font: {
                            family: 'Vazir'
                        }
                    }
                }
            }
        }
    });
    
    // بروزرسانی خودکار هر 30 ثانیه
    setInterval(function() {
        location.reload();
    }, 30000);
});

// تابع toggle sidebar برای موبایل
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('show');
}
</script>

<?php require_once 'views/layout/footer.php'; ?>