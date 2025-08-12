<?php
// نسخه اصلاح شده index.php
session_start();
date_default_timezone_set('Asia/Tehran');

// نمایش خطاها برای debug
ini_set('display_errors', 1);
error_reporting(E_ALL);

// تابع دریافت مسیر صحیح
function getCurrentPath() {
    $uri = $_SERVER['REQUEST_URI'];
    
    // حذف query string
    if (strpos($uri, '?') !== false) {
        $uri = substr($uri, 0, strpos($uri, '?'));
    }
    
    // حذف پوشه پروژه از مسیر
    $uri = str_replace('/kianvarna', '', $uri);
    
    // اطمینان از شروع با /
    if (!str_starts_with($uri, '/')) {
        $uri = '/' . $uri;
    }
    
    return $uri;
}

$currentPath = getCurrentPath();

?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سیستم مدیریت کیان ورنا</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { 
            font-family: 'Vazir', sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .main-container { 
            max-width: 1200px; 
            margin: 50px auto; 
        }
        .card { 
            border: none; 
            border-radius: 20px; 
            box-shadow: 0 8px 40px rgba(0,0,0,0.15);
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.95);
        }
        .card-header {
            background: linear-gradient(90deg, #2c5aa0, #1e3d6f);
            border-radius: 20px 20px 0 0 !important;
            padding: 30px;
        }
        .btn-primary { 
            background: linear-gradient(90deg, #2c5aa0, #1e3d6f); 
            border: none;
            border-radius: 10px;
            padding: 12px 20px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(44, 90, 160, 0.3);
        }
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            color: white;
        }
        .nav-pills .nav-link {
            border-radius: 10px;
            margin: 5px;
        }
        .nav-pills .nav-link.active {
            background: linear-gradient(90deg, #2c5aa0, #1e3d6f);
        }
        .device-row:hover {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="container-fluid main-container">
        <div class="card">
            <div class="card-header text-white text-center">
                <h1 class="mb-2"><i class="bi bi-heart-pulse"></i> سیستم مدیریت کیان ورنا</h1>
                <p class="mb-0">دستگاه‌های ویتومیکس - وکیوم تراپی زخم</p>
                <small>مسیر فعلی: <?= htmlspecialchars($currentPath) ?></small>
            </div>
            <div class="card-body p-4">
                
                <!-- نوار ناوبری -->
                <ul class="nav nav-pills justify-content-center mb-4">
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPath === '/' ? 'active' : '' ?>" 
                           href="/kianvarna/">
                            <i class="bi bi-house"></i> خانه
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPath === '/dashboard' ? 'active' : '' ?>" 
                           href="/kianvarna/dashboard">
                            <i class="bi bi-speedometer2"></i> داشبورد
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_contains($currentPath, '/auth') ? 'active' : '' ?>" 
                           href="/kianvarna/auth/login">
                            <i class="bi bi-box-arrow-in-right"></i> ورود
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_contains($currentPath, '/devices') || str_contains($currentPath, '/device/') ? 'active' : '' ?>" 
                           href="/kianvarna/devices">
                            <i class="bi bi-cpu"></i> دستگاه‌ها
                        </a>
                    </li>
                </ul>

                <?php
                // نمایش محتوا بر اساس مسیر
                switch (true) {
                    case $currentPath === '/':
                        showHomePage();
                        break;
                    case $currentPath === '/dashboard':
                        showDashboardPage();
                        break;
                    case $currentPath === '/auth/login':
                        showLoginPage();
                        break;
                    case $currentPath === '/devices':
                        showDevicesPage();
                        break;
                    case preg_match('/^\/device\/(.+)$/', $currentPath, $matches):
                        showDeviceDetailPage($matches[1]);
                        break;
                    case $currentPath === '/test':
                        showTestPage();
                        break;
                    default:
                        show404Page();
                        break;
                }
                
                // پردازش ورود
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && $currentPath === '/auth/login') {
                    handleLogin();
                }
                ?>
                
            </div>
            <div class="card-footer text-center bg-light">
                <small class="text-muted">
                    © <?= date('Y') ?> شرکت کیان ورنا - نسخه 1.0.0
                    | <a href="/kianvarna/test" class="text-decoration-none">تست سیستم</a>
                    | <a href="http://localhost/phpmyadmin" target="_blank" class="text-decoration-none">پایگاه داده</a>
                </small>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // اعتبارسنجی فرم Bootstrap
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            var forms = document.getElementsByClassName('needs-validation');
            var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();

    // تابع انتقال به صفحه جزئیات دستگاه
    function viewDevice(deviceSerial) {
        window.location.href = '/kianvarna/device/' + deviceSerial;
    }
    </script>
</body>
</html>

<?php
// توابع نمایش صفحات مختلف

function showHomePage() {
    ?>
    <div class="text-center">
        <h2 class="text-primary mb-4">
            <i class="bi bi-heart-pulse-fill text-danger"></i>
            خوش آمدید به سیستم مدیریت کیان ورنا
        </h2>
        <p class="lead mb-4">
            سیستم نظارت و مدیریت دستگاه‌های ویتومیکس برای وکیوم تراپی زخم
        </p>
        
        <!-- کارت‌های آمار -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body text-center py-3">
                        <i class="bi bi-cpu fs-1 mb-2"></i>
                        <h4>5</h4>
                        <p class="mb-0">دستگاه ثبت شده</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center py-3">
                        <i class="bi bi-wifi fs-1 mb-2"></i>
                        <h4>3</h4>
                        <p class="mb-0">آنلاین</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center py-3">
                        <i class="bi bi-tools fs-1 mb-2"></i>
                        <h4>1</h4>
                        <p class="mb-0">در تعمیرات</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body text-center py-3">
                        <i class="bi bi-wifi-off fs-1 mb-2"></i>
                        <h4>1</h4>
                        <p class="mb-0">آفلاین</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- دکمه‌های اصلی -->
        <div class="row g-3">
            <div class="col-md-6">
                <a href="/kianvarna/dashboard" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-speedometer2"></i> ورود به داشبورد
                </a>
            </div>
            <div class="col-md-6">
                <a href="/kianvarna/auth/login" class="btn btn-outline-primary btn-lg w-100">
                    <i class="bi bi-person-check"></i> ورود کاربران
                </a>
            </div>
        </div>
    </div>
    <?php
}

function showDashboardPage() {
    ?>
    <h2 class="text-primary mb-4">
        <i class="bi bi-speedometer2"></i> داشبورد مدیریت
    </h2>
    
    <?php if (isset($_SESSION['user'])): ?>
        <div class="alert alert-success">
            <h5>خوش آمدید <?= htmlspecialchars($_SESSION['user']) ?>!</h5>
            <p>شما با موفقیت وارد سیستم شده‌اید.</p>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            <h5>دسترسی محدود</h5>
            <p>برای دسترسی کامل به داشبورد، لطفاً وارد سیستم شوید.</p>
            <a href="/kianvarna/auth/login" class="btn btn-warning">ورود</a>
        </div>
    <?php endif; ?>
    
    <!-- ویجت‌های داشبورد -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="bi bi-list-check"></i> آخرین فعالیت‌ها</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>دستگاه VTX-2024-001 آنلاین شد</span>
                            <small class="text-muted">5 دقیقه پیش</small>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>خطای فشار در VTX-2024-003</span>
                            <small class="text-muted">15 دقیقه پیش</small>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>تکمیل تعمیرات VTX-2024-002</span>
                            <small class="text-muted">1 ساعت پیش</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="bi bi-graph-up"></i> آمار امروز</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <h4 class="text-primary">156</h4>
                            <p class="mb-0">لاگ دریافتی</p>
                        </div>
                        <div class="col-6">
                            <h4 class="text-success">98.5%</h4>
                            <p class="mb-0">آپ‌تایم</p>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-6">
                            <h4 class="text-warning">3</h4>
                            <p class="mb-0">خطای جزئی</p>
                        </div>
                        <div class="col-6">
                            <h4 class="text-danger">0</h4>
                            <p class="mb-0">خطای بحرانی</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}

function showLoginPage() {
    ?>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="text-primary mb-4 text-center">
                <i class="bi bi-shield-lock"></i> ورود به سیستم
            </h2>
            
            <form method="POST" action="/kianvarna/auth/login" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label for="username" class="form-label">نام کاربری:</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                    <div class="invalid-feedback">نام کاربری الزامی است</div>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">رمز عبور:</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                    <div class="invalid-feedback">رمز عبور الزامی است</div>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 mb-3">
                    <i class="bi bi-box-arrow-in-right"></i> ورود
                </button>
            </form>
            
            <div class="card bg-light">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> اطلاعات ورود نمونه:</h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <tr><td><strong>مدیر:</strong></td><td>admin / password</td></tr>
                        <tr><td><strong>تکنسین:</strong></td><td>technician / password</td></tr>
                        <tr><td><strong>کاربر:</strong></td><td>user / password</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php
}

function showDevicesPage() {
    ?>
    <h2 class="text-primary mb-4">
        <i class="bi bi-cpu"></i> مدیریت دستگاه‌ها
    </h2>
    
    <?php if (!isset($_SESSION['user'])): ?>
        <div class="alert alert-warning">
            <h5>دسترسی محدود</h5>
            <p>برای مدیریت دستگاه‌ها باید وارد سیستم شوید.</p>
            <a href="/kianvarna/auth/login" class="btn btn-warning">ورود</a>
        </div>
    <?php else: ?>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <button class="btn btn-success w-100">
                    <i class="bi bi-plus-circle"></i> افزودن دستگاه جدید
                </button>
            </div>
            <div class="col-md-6">
                <button class="btn btn-outline-primary w-100">
                    <i class="bi bi-download"></i> گزارش‌گیری
                </button>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- جدول دستگاه‌های نمونه -->
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-primary">
                <tr>
                    <th>سریال</th>
                    <th>نام دستگاه</th>
                    <th>مکان</th>
                    <th>وضعیت</th>
                    <th>آخرین اتصال</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                <tr class="device-row" style="cursor: pointer;" onclick="viewDevice('VTX-2024-001')">
                    <td><strong>VTX-2024-001</strong></td>
                    <td>ویتومیکس شماره 1</td>
                    <td>بیمارستان امام خمینی - بخش جراحی</td>
                    <td><span class="badge bg-success">آنلاین</span></td>
                    <td>2 دقیقه پیش</td>
                    <td>
                        <a href="/kianvarna/device/VTX-2024-001" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> مشاهده
                        </a>
                    </td>
                </tr>
                <tr class="device-row" style="cursor: pointer;" onclick="viewDevice('VTX-2024-002')">
                    <td><strong>VTX-2024-002</strong></td>
                    <td>ویتومیکس شماره 2</td>
                    <td>کلینیک پزشکی البرز - اتاق عمل</td>
                    <td><span class="badge bg-warning">تعمیرات</span></td>
                    <td>2 ساعت پیش</td>
                    <td>
                        <a href="/kianvarna/device/VTX-2024-002" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> مشاهده
                        </a>
                    </td>
                </tr>
                <tr class="device-row" style="cursor: pointer;" onclick="viewDevice('VTX-2024-003')">
                    <td><strong>VTX-2024-003</strong></td>
                    <td>ویتومیکس شماره 3</td>
                    <td>مرکز درمانی پارسیان - بخش ترمیم زخم</td>
                    <td><span class="badge bg-danger">آفلاین</span></td>
                    <td>6 ساعت پیش</td>
                    <td>
                        <a href="/kianvarna/device/VTX-2024-003" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> مشاهده
                        </a>
                    </td>
                </tr>
                <tr class="device-row" style="cursor: pointer;" onclick="viewDevice('VTX-2024-004')">
                    <td><strong>VTX-2024-004</strong></td>
                    <td>ویتومیکس شماره 4</td>
                    <td>بیمارستان میلاد - بخش سوختگی</td>
                    <td><span class="badge bg-success">آنلاین</span></td>
                    <td>1 دقیقه پیش</td>
                    <td>
                        <a href="/kianvarna/device/VTX-2024-004" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> مشاهده
                        </a>
                    </td>
                </tr>
                <tr class="device-row" style="cursor: pointer;" onclick="viewDevice('VTX-2024-005')">
                    <td><strong>VTX-2024-005</strong></td>
                    <td>ویتومیکس شماره 5</td>
                    <td>کلینیک زخم تهران - درمانگاه</td>
                    <td><span class="badge bg-success">آنلاین</span></td>
                    <td>3 دقیقه پیش</td>
                    <td>
                        <a href="/kianvarna/device/VTX-2024-005" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> مشاهده
                        </a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <div class="alert alert-info mt-3">
        <i class="bi bi-info-circle"></i>
        <strong>راهنما:</strong> روی هر ردیف کلیک کنید تا جزئیات کامل دستگاه را مشاهده کنید.
    </div>
    <?php
}

function showDeviceDetailPage($deviceSerial) {
    // داده‌های نمونه برای دستگاه‌ها
    $devices = [
        'VTX-2024-001' => [
            'device_serial' => 'VTX-2024-001',
            'device_name' => 'ویتومیکس شماره 1',
            'model' => 'ویتومیکس Pro',
            'location' => 'بیمارستان امام خمینی - بخش جراحی',
            'customer_name' => 'بیمارستان امام خمینی',
            'customer_phone' => '021-12345678',
            'installation_date' => '2024-01-15',
            'status' => 'active',
            'rent_type' => 'sale',
            'pump_runtime' => 1275,
            'set_pressure' => 125.50,
            'total_errors' => 2,
            'last_seen' => date('Y-m-d H:i:s', time() - 120),
            'online_status' => 'online',
            'error_history' => [
                [
                    'error_type' => 'فشار بالا',
                    'set_pressure' => 125.50,
                    'device_pressure' => 145.20,
                    'error_date' => '2024-08-10',
                    'error_time' => '10:15:30',
                    'resolution_duration' => 5
                ],
                [
                    'error_type' => 'قطع برق',
                    'set_pressure' => 125.50,
                    'device_pressure' => 0.00,
                    'error_date' => '2024-08-11',
                    'error_time' => '15:45:12',
                    'resolution_duration' => 15
                ]
            ]
        ],
        'VTX-2024-002' => [
            'device_serial' => 'VTX-2024-002',
            'device_name' => 'ویتومیکس شماره 2',
            'model' => 'ویتومیکس Standard',
            'location' => 'کلینیک پزشکی البرز - اتاق عمل',
            'customer_name' => 'کلینیک پزشکی البرز',
            'customer_phone' => '021-87654321',
            'installation_date' => '2024-02-01',
            'status' => 'maintenance',
            'rent_type' => 'rent',
            'pump_runtime' => 890,
            'set_pressure' => 110.25,
            'total_errors' => 1,
            'last_seen' => date('Y-m-d H:i:s', time() - 7200),
            'online_status' => 'offline',
            'error_history' => [
                [
                    'error_type' => 'انسداد فیلتر',
                    'set_pressure' => 110.25,
                    'device_pressure' => 95.30,
                    'error_date' => '2024-08-09',
                    'error_time' => '08:22:45',
                    'resolution_duration' => 12
                ]
            ]
        ],
        'VTX-2024-003' => [
            'device_serial' => 'VTX-2024-003',
            'device_name' => 'ویتومیکس شماره 3',
            'model' => 'ویتومیکس Pro',
            'location' => 'مرکز درمانی پارسیان - بخش ترمیم زخم',
            'customer_name' => 'مرکز درمانی پارسیان',
            'customer_phone' => '021-11223344',
            'installation_date' => '2024-01-20',
            'status' => 'active',
            'rent_type' => 'sale',
            'pump_runtime' => 2150,
            'set_pressure' => 118.75,
            'total_errors' => 4,
            'last_seen' => date('Y-m-d H:i:s', time() - 21600),
            'online_status' => 'offline',
            'error_history' => [
                [
                    'error_type' => 'فشار پایین',
                    'set_pressure' => 118.75,
                    'device_pressure' => 85.40,
                    'error_date' => '2024-08-08',
                    'error_time' => '14:10:20',
                    'resolution_duration' => 8
                ],
                [
                    'error_type' => 'خرابی سنسور',
                    'set_pressure' => 118.75,
                    'device_pressure' => 118.75,
                    'error_date' => '2024-08-10',
                    'error_time' => '11:30:15',
                    'resolution_duration' => 25
                ],
                [
                    'error_type' => 'فشار بالا',
                    'set_pressure' => 118.75,
                    'device_pressure' => 135.60,
                    'error_date' => '2024-08-12',
                    'error_time' => '09:45:30',
                    'resolution_duration' => 7
                ],
                [
                    'error_type' => 'قطع اتصال',
                    'set_pressure' => 118.75,
                    'device_pressure' => 0.00,
                    'error_date' => '2024-08-12',
                    'error_time' => '16:20:15',
                    'resolution_duration' => null
                ]
            ]
        ],
        'VTX-2024-004' => [
            'device_serial' => 'VTX-2024-004',
            'device_name' => 'ویتومیکس شماره 4',
            'model' => 'ویتومیکس Pro',
            'location' => 'بیمارستان میلاد - بخش سوختگی',
            'customer_name' => 'بیمارستان میلاد',
            'customer_phone' => '021-55667788',
            'installation_date' => '2024-02-10',
            'status' => 'active',
            'rent_type' => 'rent',
            'pump_runtime' => 2100,
            'set_pressure' => 115.75,
            'total_errors' => 3,
            'last_seen' => date('Y-m-d H:i:s', time() - 60),
            'online_status' => 'online',
            'error_history' => [
                [
                    'error_type' => 'فشار بالا',
                    'set_pressure' => 115.75,
                    'device_pressure' => 138.20,
                    'error_date' => '2024-08-05',
                    'error_time' => '09:30:45',
                    'resolution_duration' => 6
                ],
                [
                    'error_type' => 'خرابی موتور',
                    'set_pressure' => 115.75,
                    'device_pressure' => 0.00,
                    'error_date' => '2024-08-07',
                    'error_time' => '13:15:22',
                    'resolution_duration' => 45
                ],
                [
                    'error_type' => 'فشار ناپایدار',
                    'set_pressure' => 115.75,
                    'device_pressure' => 102.30,
                    'error_date' => '2024-08-11',
                    'error_time' => '16:45:10',
                    'resolution_duration' => 10
                ]
            ]
        ],
        'VTX-2024-005' => [
            'device_serial' => 'VTX-2024-005',
            'device_name' => 'ویتومیکس شماره 5',
            'model' => 'ویتومیکس Standard',
            'location' => 'کلینیک زخم تهران - درمانگاه',
            'customer_name' => 'کلینیک زخم تهران',
            'customer_phone' => '021-99887766',
            'installation_date' => '2024-01-25',
            'status' => 'active',
            'rent_type' => 'sale',
            'pump_runtime' => 1650,
            'set_pressure' => 120.00,
            'total_errors' => 0,
            'last_seen' => date('Y-m-d H:i:s', time() - 180),
            'online_status' => 'online',
            'error_history' => []
        ]
    ];
    
    $device = $devices[$deviceSerial] ?? null;
    
    if (!$device) {
        echo '<div class="alert alert-danger">';
        echo '<h5>دستگاه یافت نشد</h5>';
        echo '<p>دستگاه با سریال ' . htmlspecialchars($deviceSerial) . ' یافت نشد.</p>';
        echo '<a href="/kianvarna/devices" class="btn btn-primary">بازگشت به لیست دستگاه‌ها</a>';
        echo '</div>';
        return;
    }
    
    ?>
    <!-- هدر صفحه -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary mb-0">
            <i class="bi bi-cpu"></i> جزئیات دستگاه <?= htmlspecialchars($device['device_name']) ?>
        </h2>
        <a href="/kianvarna/devices" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-right"></i> بازگشت
        </a>
    </div>
    
    <!-- اطلاعات اصلی دستگاه -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> اطلاعات کلی دستگاه</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <strong>سریال دستگاه:</strong><br>
                            <span class="fs-5 text-primary"><?= htmlspecialchars($device['device_serial']) ?></span>
                        </div>
                        <div class="col-md-6">
                            <strong>نام دستگاه:</strong><br>
                            <?= htmlspecialchars($device['device_name']) ?>
                        </div>
                        <div class="col-md-6">
                            <strong>مدل:</strong><br>
                            <?= htmlspecialchars($device['model']) ?>
                        </div>
                        <div class="col-md-6">
                            <strong>نوع قرارداد:</strong><br>
                            <span class="badge bg-<?= $device['rent_type'] === 'sale' ? 'success' : 'warning' ?>">
                                <?= $device['rent_type'] === 'sale' ? 'فروش' : 'اجاره' ?>
                            </span>
                        </div>
                        <div class="col-12">
                            <strong>مکان نصب:</strong><br>
                            <i class="bi bi-geo-alt text-danger"></i> <?= htmlspecialchars($device['location']) ?>
                        </div>
                        <div class="col-md-6">
                            <strong>نام مشتری:</strong><br>
                            <?= htmlspecialchars($device['customer_name']) ?>
                        </div>
                        <div class="col-md-6">
                            <strong>تلفن مشتری:</strong><br>
                            <a href="tel:<?= htmlspecialchars($device['customer_phone']) ?>" class="text-decoration-none">
                                <i class="bi bi-telephone"></i> <?= htmlspecialchars($device['customer_phone']) ?>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <strong>تاریخ نصب:</strong><br>
                            <?= date('Y/m/d', strtotime($device['installation_date'])) ?>
                        </div>
                        <div class="col-md-6">
                            <strong>آخرین اتصال:</strong><br>
                            <?= date('Y/m/d H:i:s', strtotime($device['last_seen'])) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header bg-<?= $device['online_status'] === 'online' ? 'success' : 'danger' ?> text-white">
                    <h5 class="mb-0"><i class="bi bi-activity"></i> وضعیت فعلی</h5>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-<?= $device['online_status'] === 'online' ? 'wifi' : 'wifi-off' ?> fs-1 text-<?= $device['online_status'] === 'online' ? 'success' : 'danger' ?>"></i>
                        <h4 class="mt-2"><?= $device['online_status'] === 'online' ? 'آنلاین' : 'آفلاین' ?></h4>
                    </div>
                    
                    <div class="row text-center">
                        <div class="col-12 mb-3">
                            <h5 class="text-primary"><?= number_format($device['pump_runtime']) ?> دقیقه</h5>
                            <small>کارکرد کل پمپ</small>
                        </div>
                        <div class="col-12 mb-3">
                            <h5 class="text-info"><?= $device['set_pressure'] ?> mmHg</h5>
                            <small>فشار تنظیم شده</small>
                        </div>
                        <div class="col-12">
                            <h5 class="text-<?= $device['total_errors'] > 0 ? 'warning' : 'success' ?>">
                                <?= $device['total_errors'] ?>
                            </h5>
                            <small>مجموع خطاها</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- تاریخچه خطاها -->
    <div class="card">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">
                <i class="bi bi-exclamation-triangle"></i> 
                تاریخچه خطاها (<?= count($device['error_history']) ?> مورد)
            </h5>
        </div>
        <div class="card-body">
            <?php if (empty($device['error_history'])): ?>
                <div class="text-center py-4">
                    <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                    <h4 class="text-success mt-3">عالی!</h4>
                    <p class="text-muted">هیچ خطایی برای این دستگاه ثبت نشده است.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-warning">
                            <tr>
                                <th>#</th>
                                <th>نوع خطا</th>
                                <th>فشار تنظیمی</th>
                                <th>فشار دستگاه</th>
                                <th>تاریخ خطا</th>
                                <th>ساعت خطا</th>
                                <th>مدت رفع (دقیقه)</th>
                                <th>وضعیت</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($device['error_history'] as $index => $error): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <span class="badge bg-danger">
                                        <?= htmlspecialchars($error['error_type']) ?>
                                    </span>
                                </td>
                                <td><?= $error['set_pressure'] ?> mmHg</td>
                                <td>
                                    <span class="text-<?= abs($error['device_pressure'] - $error['set_pressure']) > 10 ? 'danger' : 'success' ?>">
                                        <?= $error['device_pressure'] ?> mmHg
                                    </span>
                                </td>
                                <td><?= date('Y/m/d', strtotime($error['error_date'])) ?></td>
                                <td><?= $error['error_time'] ?></td>
                                <td>
                                    <?php if ($error['resolution_duration'] !== null): ?>
                                        <span class="badge bg-<?= $error['resolution_duration'] <= 10 ? 'success' : ($error['resolution_duration'] <= 30 ? 'warning' : 'danger') ?>">
                                            <?= $error['resolution_duration'] ?> دقیقه
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">حل نشده</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($error['resolution_duration'] !== null): ?>
                                        <i class="bi bi-check-circle text-success"></i> حل شده
                                    <?php else: ?>
                                        <i class="bi bi-exclamation-circle text-warning"></i> در انتظار رفع
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- آمار خطاها -->
                <div class="row g-3 mt-3">
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="text-primary"><?= count($device['error_history']) ?></h5>
                                <small>کل خطاها</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <?php 
                                $resolvedErrors = array_filter($device['error_history'], function($error) {
                                    return $error['resolution_duration'] !== null;
                                });
                                ?>
                                <h5 class="text-success"><?= count($resolvedErrors) ?></h5>
                                <small>خطاهای حل شده</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <?php 
                                $unresolvedErrors = array_filter($device['error_history'], function($error) {
                                    return $error['resolution_duration'] === null;
                                });
                                ?>
                                <h5 class="text-warning"><?= count($unresolvedErrors) ?></h5>
                                <small>خطاهای حل نشده</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <?php 
                                $resolvedTimes = array_column(array_filter($device['error_history'], function($error) {
                                    return $error['resolution_duration'] !== null;
                                }), 'resolution_duration');
                                $avgResolution = !empty($resolvedTimes) ? round(array_sum($resolvedTimes) / count($resolvedTimes), 1) : 0;
                                ?>
                                <h5 class="text-info"><?= $avgResolution ?> دقیقه</h5>
                                <small>میانگین زمان رفع</small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- دکمه‌های عملیات -->
    <div class="row g-3 mt-4">
        <div class="col-md-3">
            <button class="btn btn-success w-100" onclick="sendTestCommand('<?= $device['device_serial'] ?>')">
                <i class="bi bi-play-circle"></i> تست دستگاه
            </button>
        </div>
        <div class="col-md-3">
            <button class="btn btn-warning w-100" onclick="restartDevice('<?= $device['device_serial'] ?>')">
                <i class="bi bi-arrow-clockwise"></i> ری‌استارت
            </button>
        </div>
        <div class="col-md-3">
            <button class="btn btn-info w-100" onclick="downloadReport('<?= $device['device_serial'] ?>')">
                <i class="bi bi-download"></i> دانلود گزارش
            </button>
        </div>
        <div class="col-md-3">
            <a href="/kianvarna/devices" class="btn btn-outline-secondary w-100">
                <i class="bi bi-list"></i> بازگشت به لیست
            </a>
        </div>
    </div>
    
    <script>
    function sendTestCommand(deviceSerial) {
        if (confirm('آیا می‌خواهید دستور تست به دستگاه ' + deviceSerial + ' ارسال شود؟')) {
            alert('دستور تست به دستگاه ارسال شد.');
        }
    }
    
    function restartDevice(deviceSerial) {
        if (confirm('آیا می‌خواهید دستگاه ' + deviceSerial + ' را ری‌استارت کنید؟')) {
            alert('دستور ری‌استارت به دستگاه ارسال شد.');
        }
    }
    
    function downloadReport(deviceSerial) {
        alert('گزارش دستگاه ' + deviceSerial + ' در حال آماده‌سازی است...');
    }
    </script>
    <?php
}

function showTestPage() {
    ?>
    <h2 class="text-primary mb-4">
        <i class="bi bi-tools"></i> تست سیستم
    </h2>
    
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">تست API</h6>
                </div>
                <div class="card-body">
                    <a href="/kianvarna/api/v1/heartbeat.php" class="btn btn-outline-primary mb-2 w-100" target="_blank">
                        تست Heartbeat API
                    </a>
                    <a href="/kianvarna/test-api.php" class="btn btn-outline-success w-100" target="_blank">
                        تست کامل API
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">اطلاعات سیستم</h6>
                </div>
                <div class="card-body">
                    <p><strong>PHP:</strong> <?= PHP_VERSION ?></p>
                    <p><strong>مسیر:</strong> <?= getCurrentPath() ?></p>
                    <p><strong>Session:</strong> <?= session_status() === PHP_SESSION_ACTIVE ? 'فعال' : 'غیرفعال' ?></p>
                    <p><strong>کاربر:</strong> <?= $_SESSION['user'] ?? 'وارد نشده' ?></p>
                </div>
            </div>
        </div>
    </div>
    <?php
}

function show404Page() {
    ?>
    <div class="text-center">
        <i class="bi bi-exclamation-triangle text-warning" style="font-size: 4rem;"></i>
        <h2 class="text-warning mt-3">صفحه یافت نشد</h2>
        <p class="lead">متأسفانه صفحه مورد نظر شما وجود ندارد.</p>
        <a href="/kianvarna/" class="btn btn-primary">بازگشت به خانه</a>
    </div>
    <?php
}

function handleLogin() {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username && $password === 'password') {
        $_SESSION['user'] = $username;
        $_SESSION['role'] = ($username === 'admin') ? 'admin' : (($username === 'technician') ? 'technician' : 'user');
        
        echo '<div class="alert alert-success mt-3">';
        echo '<h5>ورود موفق!</h5>';
        echo '<p>خوش آمدید ' . htmlspecialchars($username) . '</p>';
        echo '<a href="/kianvarna/dashboard" class="btn btn-success">رفتن به داشبورد</a>';
        echo '</div>';
    } else {
        echo '<div class="alert alert-danger mt-3">';
        echo '<h5>خطا در ورود</h5>';
        echo '<p>نام کاربری یا رمز عبور اشتباه است</p>';
        echo '</div>';
    }
}
?>