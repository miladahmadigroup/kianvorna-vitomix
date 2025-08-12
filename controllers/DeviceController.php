<?php

require_once 'core/Controller.php';
require_once 'models/Device.php';
require_once 'models/DeviceLog.php';
require_once 'models/ErrorHistory.php';

class DeviceController extends Controller
{
    private $deviceModel;
    private $deviceLogModel;
    private $errorHistoryModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->deviceModel = new Device();
        $this->deviceLogModel = new DeviceLog();
        $this->errorHistoryModel = new ErrorHistory();
    }
    
    public function index()
    {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/auth/login');
            return;
        }
        
        try {
            $page = $this->getInput('page', 1);
            $search = $this->getInput('search', '');
            
            if (!empty($search)) {
                $devices = $this->deviceModel->search($search);
                $pagination = null;
            } else {
                $result = $this->deviceModel->paginate($page, 20);
                $devices = $result['data'];
                $pagination = $result;
            }
            
            // دریافت وضعیت آنلاین/آفلاین دستگاه‌ها
            $devicesWithStatus = [];
            foreach ($devices as $device) {
                $deviceStatus = $this->deviceModel->getDeviceStatus($device['device_serial']);
                $devicesWithStatus[] = $deviceStatus;
            }
            
            $data = [
                'page_title' => 'مدیریت دستگاه‌ها',
                'devices' => $devicesWithStatus,
                'pagination' => $pagination,
                'search' => $search,
                'device_stats' => $this->deviceModel->getDashboardStats()
            ];
            
            $this->view('devices/index', $data);
            
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در بارگذاری لیست دستگاه‌ها: ' . $e->getMessage());
            $this->view('errors/500');
        }
    }
    
    public function view($deviceSerial)
    {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/auth/login');
            return;
        }
        
        try {
            $device = $this->deviceModel->getBySerial($deviceSerial);
            
            if (!$device) {
                $this->setFlashMessage('error', 'دستگاه یافت نشد');
                $this->redirect('/devices');
                return;
            }
            
            // دریافت آمار دستگاه
            $deviceStats = $this->deviceModel->getDeviceStats($deviceSerial);
            
            // آخرین لاگ‌ها
            $recentLogs = $this->deviceLogModel->getDeviceLogs($deviceSerial, 10);
            
            // آخرین خطاها
            $recentErrors = $this->errorHistoryModel->getDeviceErrors($deviceSerial, 10);
            
            // آمار عملکرد 7 روز گذشته
            $performanceData = $this->deviceLogModel->getDailyStats($deviceSerial, 7);
            
            // وضعیت آنلاین/آفلاین
            $deviceStatus = $this->deviceModel->getDeviceStatus($deviceSerial);
            
            $data = [
                'page_title' => "دستگاه {$device['device_name']}",
                'device' => $device,
                'device_stats' => $deviceStats,
                'device_status' => $deviceStatus,
                'recent_logs' => $recentLogs,
                'recent_errors' => $recentErrors,
                'performance_data' => $performanceData
            ];
            
            $this->view('devices/view', $data);
            
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در بارگذاری اطلاعات دستگاه: ' . $e->getMessage());
            $this->redirect('/devices');
        }
    }
    
    public function add()
    {
        session_start();
        if (!isset($_SESSION['user_id']) || !$this->hasPermission('manage_devices')) {
            $this->redirect('/auth/login');
            return;
        }
        
        if ($this->isPost()) {
            $input = $this->sanitizeInput($this->getInput());
            
            $rules = [
                'device_serial' => 'required|min:5|max:50',
                'device_name' => 'required|min:2|max:100',
                'location' => 'max:255',
                'rent_type' => 'required',
                'customer_name' => 'max:100',
                'customer_phone' => 'max:20'
            ];
            
            $errors = $this->validateInput($input, $rules);
            
            // بررسی تکراری نبودن سریال
            if ($this->deviceModel->getBySerial($input['device_serial'])) {
                $errors['device_serial'] = 'این سریال قبلاً ثبت شده است';
            }
            
            if (empty($errors)) {
                try {
                    $deviceData = [
                        'device_serial' => $input['device_serial'],
                        'device_name' => $input['device_name'],
                        'model' => $input['model'] ?? 'ویتومیکس',
                        'location' => $input['location'],
                        'status' => 'active',
                        'rent_type' => $input['rent_type'],
                        'customer_name' => $input['customer_name'],
                        'customer_phone' => $input['customer_phone'],
                        'installation_date' => $input['installation_date'] ?? date('Y-m-d'),
                        'notes' => $input['notes']
                    ];
                    
                    if ($this->deviceModel->create($deviceData)) {
                        $this->setFlashMessage('success', 'دستگاه با موفقیت اضافه شد');
                        $this->redirect('/devices');
                    } else {
                        $this->setFlashMessage('error', 'خطا در اضافه کردن دستگاه');
                    }
                } catch (Exception $e) {
                    $this->setFlashMessage('error', 'خطا در اضافه کردن دستگاه: ' . $e->getMessage());
                }
            } else {
                $data['errors'] = $errors;
                $data['old_input'] = $input;
            }
        }
        
        $data['page_title'] = 'افزودن دستگاه جدید';
        $this->view('devices/add', $data);
    }
    
    public function edit($deviceSerial)
    {
        session_start();
        if (!isset($_SESSION['user_id']) || !$this->hasPermission('manage_devices')) {
            $this->redirect('/auth/login');
            return;
        }
        
        try {
            $device = $this->deviceModel->getBySerial($deviceSerial);
            
            if (!$device) {
                $this->setFlashMessage('error', 'دستگاه یافت نشد');
                $this->redirect('/devices');
                return;
            }
            
            if ($this->isPost()) {
                $input = $this->sanitizeInput($this->getInput());
                
                $rules = [
                    'device_name' => 'required|min:2|max:100',
                    'location' => 'max:255',
                    'status' => 'required',
                    'rent_type' => 'required',
                    'customer_name' => 'max:100',
                    'customer_phone' => 'max:20'
                ];
                
                $errors = $this->validateInput($input, $rules);
                
                if (empty($errors)) {
                    $updateData = [
                        'device_name' => $input['device_name'],
                        'location' => $input['location'],
                        'status' => $input['status'],
                        'rent_type' => $input['rent_type'],
                        'customer_name' => $input['customer_name'],
                        'customer_phone' => $input['customer_phone'],
                        'last_maintenance' => $input['last_maintenance'],
                        'warranty_expires' => $input['warranty_expires'],
                        'notes' => $input['notes']
                    ];
                    
                    if ($this->deviceModel->update($device['id'], $updateData)) {
                        $this->setFlashMessage('success', 'اطلاعات دستگاه بروزرسانی شد');
                        $this->redirect("/devices/view/{$deviceSerial}");
                    } else {
                        $this->setFlashMessage('error', 'خطا در بروزرسانی دستگاه');
                    }
                } else {
                    $data['errors'] = $errors;
                    $data['old_input'] = $input;
                }
            }
            
            $data = [
                'page_title' => "ویرایش دستگاه {$device['device_name']}",
                'device' => $device
            ];
            
            $this->view('devices/edit', $data);
            
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در ویرایش دستگاه: ' . $e->getMessage());
            $this->redirect('/devices');
        }
    }
    
    public function delete($deviceSerial)
    {
        session_start();
        if (!isset($_SESSION['user_id']) || !$this->hasPermission('manage_devices')) {
            $this->json(['success' => false, 'message' => 'عدم دسترسی'], 403);
            return;
        }
        
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'متد نامعتبر'], 405);
            return;
        }
        
        try {
            $device = $this->deviceModel->getBySerial($deviceSerial);
            
            if (!$device) {
                $this->json(['success' => false, 'message' => 'دستگاه یافت نشد'], 404);
                return;
            }
            
            if ($this->deviceModel->delete($device['id'])) {
                $this->json(['success' => true, 'message' => 'دستگاه با موفقیت حذف شد']);
            } else {
                $this->json(['success' => false, 'message' => 'خطا در حذف دستگاه'], 500);
            }
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'خطا در حذف دستگاه: ' . $e->getMessage()], 500);
        }
    }
    
    public function logs($deviceSerial)
    {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/auth/login');
            return;
        }
        
        try {
            $device = $this->deviceModel->getBySerial($deviceSerial);
            
            if (!$device) {
                $this->setFlashMessage('error', 'دستگاه یافت نشد');
                $this->redirect('/devices');
                return;
            }
            
            $page = $this->getInput('page', 1);
            $startDate = $this->getInput('start_date');
            $endDate = $this->getInput('end_date');
            
            if ($startDate && $endDate) {
                $logs = $this->deviceLogModel->getLogsByDateRange($deviceSerial, $startDate, $endDate);
                $pagination = null;
            } else {
                $logs = $this->deviceLogModel->getDeviceLogs($deviceSerial, 50);
                $pagination = null;
            }
            
            $data = [
                'page_title' => "لاگ‌های دستگاه {$device['device_name']}",
                'device' => $device,
                'logs' => $logs,
                'pagination' => $pagination,
                'start_date' => $startDate,
                'end_date' => $endDate
            ];
            
            $this->view('devices/logs', $data);
            
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در بارگذاری لاگ‌ها: ' . $e->getMessage());
            $this->redirect('/devices');
        }
    }
    
    public function errors($deviceSerial)
    {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/auth/login');
            return;
        }
        
        try {
            $device = $this->deviceModel->getBySerial($deviceSerial);
            
            if (!$device) {
                $this->setFlashMessage('error', 'دستگاه یافت نشد');
                $this->redirect('/devices');
                return;
            }
            
            $startDate = $this->getInput('start_date');
            $endDate = $this->getInput('end_date');
            
            if ($startDate && $endDate) {
                $errors = $this->errorHistoryModel->getErrorsByDateRange($deviceSerial, $startDate, $endDate);
            } else {
                $errors = $this->errorHistoryModel->getDeviceErrors($deviceSerial, 50);
            }
            
            // آمار خطاها
            $errorStats = $this->errorHistoryModel->getErrorStatistics($deviceSerial, 30);
            
            $data = [
                'page_title' => "خطاهای دستگاه {$device['device_name']}",
                'device' => $device,
                'errors' => $errors,
                'error_stats' => $errorStats,
                'start_date' => $startDate,
                'end_date' => $endDate
            ];
            
            $this->view('devices/errors', $data);
            
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در بارگذاری خطاها: ' . $e->getMessage());
            $this->redirect('/devices');
        }
    }
    
    public function add()
    {
        session_start();
        if (!isset($_SESSION['user_id']) || !$this->hasPermission('manage_devices')) {
            $this->redirect('/auth/login');
            return;
        }
        
        $data = [
            'page_title' => 'افزودن دستگاه جدید'
        ];
        
        $this->view('devices/add', $data);
    }
    
    public function store()
    {
        session_start();
        if (!isset($_SESSION['user_id']) || !$this->hasPermission('manage_devices')) {
            $this->redirect('/auth/login');
            return;
        }
        
        if (!$this->isPost()) {
            $this->redirect('/devices');
            return;
        }
        
        try {
            $input = $this->sanitizeInput($this->getInput());
            
            $rules = [
                'device_serial' => 'required|min:5|max:50',
                'device_name' => 'required|min:2|max:100',
                'location' => 'required|max:255',
                'rent_type' => 'required',
                'customer_name' => 'required|max:100',
                'customer_phone' => 'required|max:20'
            ];
            
            $errors = $this->validateInput($input, $rules);
            
            // بررسی تکراری نبودن سریال
            if ($this->deviceModel->getBySerial($input['device_serial'])) {
                $errors['device_serial'] = 'این سریال قبلاً ثبت شده است';
            }
            
            if (empty($errors)) {
                $deviceData = [
                    'device_serial' => $input['device_serial'],
                    'device_name' => $input['device_name'],
                    'model' => $input['model'] ?? 'ویتومیکس',
                    'location' => $input['location'],
                    'status' => 'active',
                    'rent_type' => $input['rent_type'],
                    'customer_name' => $input['customer_name'],
                    'customer_phone' => $input['customer_phone'],
                    'installation_date' => $input['installation_date'] ?? date('Y-m-d'),
                    'notes' => $input['notes'] ?? null
                ];
                
                if ($this->deviceModel->create($deviceData)) {
                    $this->setFlashMessage('success', 'دستگاه با موفقیت اضافه شد');
                    $this->redirect('/devices');
                } else {
                    $this->setFlashMessage('error', 'خطا در اضافه کردن دستگاه');
                }
            } else {
                $data = [
                    'page_title' => 'افزودن دستگاه جدید',
                    'errors' => $errors,
                    'old_input' => $input
                ];
                
                $this->view('devices/add', $data);
            }
        } catch (Exception $e) {
            $this->setFlashMessage('error', 'خطا در اضافه کردن دستگاه: ' . $e->getMessage());
            $this->redirect('/devices/add');
        }
    }
}