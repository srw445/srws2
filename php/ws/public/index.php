<?php
// シンプルなルーター
session_start();
require_once '../app/controllers/LoginController.php';
require_once '../app/controllers/MainController.php';
require_once '../app/controllers/ProfileController.php';
require_once '../app/controllers/SettingsController.php';
require_once '../app/controllers/LogoutController.php';
require_once '../app/controllers/ReadingController.php';
require_once '../app/models/User.php';
require_once '../app/models/ReadingRecord.php';
require_once '../app/controllers/VideoController.php';
require_once '../app/models/VideoRecord.php';
require_once '../app/controllers/KubunCodeController.php';
require_once '../app/models/KubunCode.php';
require_once '../app/controllers/AssetKubunMasterController.php';
require_once '../app/controllers/AssetMasterController.php';
require_once '../app/controllers/UserManagementController.php';
require_once '../app/controllers/RssFeedController.php';
require_once '../app/controllers/AssetSummaryController.php';
require_once '../app/controllers/FreeeTransactionController.php';
require_once '../app/controllers/ResidentTaxController.php';
require_once '../app/controllers/CalendarController.php';
require_once '../app/controllers/ExamStudyController.php';
require_once '../app/controllers/HealthCheckController.php';

 $routes = [
    'asset_master' => [AssetMasterController::class, 'index'],
    'add_asset_master' => [AssetMasterController::class, 'add'],
    'insert_asset_master' => [AssetMasterController::class, 'insert'],
    'update_asset_master' => [AssetMasterController::class, 'update'],
    'edit_asset_master' => [AssetMasterController::class, 'edit'],
    'asset_kubun_master' => [AssetKubunMasterController::class, 'index'],
    'edit_asset_kubun_master' => [AssetKubunMasterController::class, 'edit'],
    'update_asset_kubun_master' => [AssetKubunMasterController::class, 'update'],
    'add_asset_kubun_master' => [AssetKubunMasterController::class, 'add'],
    'insert_asset_kubun_master' => [AssetKubunMasterController::class, 'insert'],
    'user_management' => [UserManagementController::class, 'index'],
    'add_user_management' => [UserManagementController::class, 'add'],
    'insert_user_management' => [UserManagementController::class, 'insert'],
    'edit_user_management' => [UserManagementController::class, 'edit'],
    'update_user_management' => [UserManagementController::class, 'update'],
    'delete_user_management' => [UserManagementController::class, 'delete'],
    'login' => [LoginController::class, 'index'],
    'authenticate' => [LoginController::class, 'authenticate'],
    'main' => [MainController::class, 'index'],
    'profile' => [ProfileController::class, 'index'],
    'settings' => [SettingsController::class, 'index'],
    'update_settings' => [SettingsController::class, 'update'],
    'logout' => [LogoutController::class, 'index'],
    'reading_records' => [ReadingController::class, 'index'],
    'edit_reading_record' => [ReadingController::class, 'edit'],
    'update_reading_record' => [ReadingController::class, 'update'],
    'add_reading_record' => [ReadingController::class, 'add'],
    'insert_reading_record' => [ReadingController::class, 'insert'],
    'delete_reading_record' => [ReadingController::class, 'delete_reading_record'],
    'video_records' => [VideoController::class, 'index'],
    'add_video_record' => [VideoController::class, 'add'],
    'edit_video_record' => [VideoController::class, 'edit'],
    'insert_video_record' => [VideoController::class, 'insert'],
    'update_video_record' => [VideoController::class, 'update'],
    'delete_video_record' => [VideoController::class, 'delete_video_record'],
    'kubun_codes' => [KubunCodeController::class, 'index'],
    'edit_kubun_code' => [KubunCodeController::class, 'edit'],
    'update_kubun_code' => [KubunCodeController::class, 'update'],
    'add_kubun_code' => [KubunCodeController::class, 'add'],
    'insert_kubun_code' => [KubunCodeController::class, 'insert'],
    'rss_feed' => [RssFeedController::class, 'index'],
    'asset_summary' => [AssetSummaryController::class, 'index'],
    'asset_details_all' => [AssetSummaryController::class, 'all_details'],
    'asset_summaries_all' => [AssetSummaryController::class, 'all_summaries'],
    'import_asset_file' => [AssetSummaryController::class, 'import_asset_file'],
    'delete_asset_manager' => [AssetSummaryController::class, 'delete_asset_manager'],
    'freee_transaction' => [FreeeTransactionController::class, 'index'],
    'freee_transaction_summary' => [FreeeTransactionController::class, 'summary'],
    'import_freee_transaction' => [FreeeTransactionController::class, 'import_freee_transaction'],
    'resident_tax' => [ResidentTaxController::class, 'index'],
    'calendar' => [CalendarController::class, 'index'],
    'exam_study' => [ExamStudyController::class, 'index'],
    'health_check' => [HealthCheckController::class, 'index'],
    'add_health_check' => [HealthCheckController::class, 'add'],
    'insert_health_check' => [HealthCheckController::class, 'insert'],
    'edit_health_check' => [HealthCheckController::class, 'edit'],
    'update_health_check' => [HealthCheckController::class, 'update'],
    'delete_health_check' => [HealthCheckController::class, 'delete'],
];

$action = isset($_GET['action']) ? $_GET['action'] : 'login';

if (!in_array($action, ['login', 'authenticate'], true) && empty($_SESSION['user_id'])) {
    header('Location: ?action=login');
    exit;
}

if (isset($routes[$action])) {
    [$controllerClass, $method] = $routes[$action];
    $controller = new $controllerClass();
    $controller->$method();
} else {
    // デフォルト
    $controller = new LoginController();
    $controller->index();
}
?>