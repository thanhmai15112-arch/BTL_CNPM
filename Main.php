<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kết nối DB (chỉnh lại tên DB, user, pass cho đúng)
try {
    $db = new PDO("mysql:host=localhost;dbname=nhathuoc_eaut;charset=utf8", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Lỗi kết nối CSDL: " . $e->getMessage());
}

// Lấy controller và action từ URL, chuẩn hóa về chữ thường
$controller = isset($_GET['controller']) ? strtolower($_GET['controller']) : 'user';
$action     = isset($_GET['action']) ? strtolower($_GET['action']) : 'login';

// Xác định file controller
$controllerFile = "controllers/" . ucfirst($controller) . "Controller.php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;

    $controllerClass = ucfirst($controller) . "Controller";
  
    if (class_exists($controllerClass)) {
        // Khởi tạo controller với DB
        $controllerObj = new $controllerClass($db);

        // Nếu action tồn tại trong controller thì gọi
        if (method_exists($controllerObj, $action)) {  
            if (isset($_GET['id'])) {
                $controllerObj->$action($_GET['id']);
            } else {
                $controllerObj->$action();
            }
        } else {
            // Nếu không tồn tại, fallback về action mặc định
            if (method_exists($controllerObj, 'index')) {
                $controllerObj->index();
            } elseif (method_exists($controllerObj, 'view')) {
                $controllerObj->view();
            } else {
                echo "❌ Action <strong>$action</strong> không tồn tại trong controller <strong>$controllerClass</strong>.";
            }
        }
    } else {
        echo "❌ Controller class <strong>$controllerClass</strong> không tồn tại.";
    }
} else {
    echo "❌ Controller file <strong>$controllerFile</strong> không tồn tại.";
}
