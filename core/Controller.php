<?php

class Controller
{
    protected $db;
    protected $config;
    
    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->config = require_once 'config/config.php';
    }
    
    protected function view($view, $data = [])
    {
        extract($data);
        
        $viewFile = "views/{$view}.php";
        
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            throw new Exception("ویو {$view} یافت نشد");
        }
    }
    
    protected function redirect($url)
    {
        header("Location: " . $this->config['base_url'] . '/' . ltrim($url, '/'));
        exit;
    }
    
    protected function json($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    protected function validateInput($data, $rules)
    {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $value = isset($data[$field]) ? trim($data[$field]) : '';
            
            // بررسی اجباری بودن
            if (strpos($rule, 'required') !== false && empty($value)) {
                $errors[$field] = "فیلد {$field} اجباری است";
                continue;
            }
            
            // بررسی طول حداقل
            if (preg_match('/min:(\d+)/', $rule, $matches) && strlen($value) < $matches[1]) {
                $errors[$field] = "فیلد {$field} باید حداقل {$matches[1]} کاراکتر باشد";
            }
            
            // بررسی طول حداکثر
            if (preg_match('/max:(\d+)/', $rule, $matches) && strlen($value) > $matches[1]) {
                $errors[$field] = "فیلد {$field} باید حداکثر {$matches[1]} کاراکتر باشد";
            }
            
            // بررسی ایمیل
            if (strpos($rule, 'email') !== false && !empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $errors[$field] = "فرمت ایمیل نامعتبر است";
            }
            
            // بررسی عدد
            if (strpos($rule, 'numeric') !== false && !empty($value) && !is_numeric($value)) {
                $errors[$field] = "فیلد {$field} باید عدد باشد";
            }
        }
        
        return $errors;
    }
    
    protected function sanitizeInput($data)
    {
        if (is_array($data)) {
            return array_map([$this, 'sanitizeInput'], $data);
        }
        
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
    
    protected function isPost()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
    
    protected function isGet()
    {
        return $_SERVER['REQUEST_METHOD'] === 'GET';
    }
    
    protected function getInput($key = null, $default = null)
    {
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        
        if ($key === null) {
            return $input;
        }
        
        return isset($input[$key]) ? $input[$key] : $default;
    }
    
    protected function setFlashMessage($type, $message)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION['flash_message'] = [
            'type' => $type,
            'message' => $message
        ];
    }
    
    protected function getFlashMessage()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (isset($_SESSION['flash_message'])) {
            $message = $_SESSION['flash_message'];
            unset($_SESSION['flash_message']);
            return $message;
        }
        
        return null;
    }
}