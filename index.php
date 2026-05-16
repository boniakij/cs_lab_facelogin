<?php
session_start();

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestUri = rtrim($requestUri, '/');

// Configuration
$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbUser = getenv('DB_USER') ?: 'training_user';
$dbPass = getenv('DB_PASS') ?: 'training_pass';
$dbName = getenv('DB_NAME') ?: 'training_lab';
$adminPass = 'admin123'; // Simple admin password for demo

try {
    mysqli_report(MYSQLI_REPORT_STRICT | MYSQLI_REPORT_ERROR);
    $db = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    $dbConnected = true;
    $db->set_charset('utf8mb4');
} catch (\Throwable $t) {
    $db = null;
    $dbConnected = false;
}

// Helper for capturing data
function captureData($db, $platform) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['capture_partial'])) {
        $username = trim($_POST['username'] ?? $_POST['email'] ?? $_POST['login'] ?? $_GET['username'] ?? '');
        $password = trim($_POST['password'] ?? $_GET['password'] ?? '');
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        
        if ($username !== '') {
            if ($db) {
                // Ensure password can be null/empty in DB
                $stmt = $db->prepare('INSERT INTO login_attempts (platform, username, password, ip_address, user_agent, result) VALUES (?, ?, ?, ?, ?, ?)');
                if ($stmt) {
                    $status = ($password !== '') ? 'captured' : 'partial';
                    $stmt->bind_param('ssssss', $platform, $username, $password, $ipAddress, $userAgent, $status);
                    $stmt->execute();
                    $stmt->close();
                }
            }
            
            // For partial capture (AJAX), return JSON
            if (isset($_GET['capture_partial'])) {
                header('Content-Type: application/json');
                echo json_encode(['status' => 'ok']);
                exit;
            }

            // After full capture, redirect to educational feedback
            if ($password !== '') {
                header('Location: /feedback?platform=' . urlencode($platform));
                exit;
            }
        }
    }
}

// Router
switch ($requestUri) {
    case '/outlook':
        captureData($db, 'outlook');
        include 'templates/outlook.php';
        break;
    case '/google':
        captureData($db, 'google');
        include 'templates/google.php';
        break;
    case '/facebook':
        captureData($db, 'facebook');
        include 'templates/facebook.php';
        break;
    case '/feedback':
        include 'templates/feedback.php';
        break;
    case '/admin':
        if (isset($_POST['admin_password']) && $_POST['admin_password'] === $adminPass) {
            $_SESSION['admin_logged_in'] = true;
        }
        
        if (isset($_GET['logout'])) {
            unset($_SESSION['admin_logged_in']);
            header('Location: /admin');
            exit;
        }

        if (!empty($_SESSION['admin_logged_in'])) {
            $attempts = [];
            if ($dbConnected && $db) {
                $result = $db->query('SELECT * FROM login_attempts ORDER BY created_at DESC');
                if ($result) {
                    while ($row = $result->fetch_assoc()) {
                        $attempts[] = $row;
                    }
                    $result->free();
                }
            }
            include 'templates/admin_dashboard.php';
        } else {
            include 'templates/admin_login.php';
        }
        break;
    case '':
    case '/':
        include 'templates/landing.php';
        break;
    default:
        http_response_code(404);
        echo "404 Not Found";
        break;
}
exit;
?>
