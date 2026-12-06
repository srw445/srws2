<?php
require_once '../app/models/HealthCheck.php';

class HealthCheckController {
    public function index() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $healthCheckModel = new HealthCheck();
        $userId = $_SESSION['user_id'] ?? '';
        $records = $healthCheckModel->getAll($userId);
        include '../app/views/health_check.php';
    }

    public function add() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['user_id'])) {
            header('Location: ?action=login');
            exit;
        }
        include '../app/views/add_health_check.php';
    }

    public function insert() {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header('Location: ?action=health_check');
            exit;
        }
        $data = [
            'ユーザID' => $_SESSION['user_id'] ?? '',
            '年月日' => !empty($_POST['年月日']) ? $_POST['年月日'] : null,
            '健康管理区分' => $_POST['健康管理区分'] ?? '1',
            '受診機関' => $_POST['受診機関'] ?? '',
            '年齢' => $_POST['年齢'] ?? '',
            '身長' => $_POST['身長'] ?? '',
            '体重' => $_POST['体重'] ?? '',
            'BMI' => $_POST['BMI'] ?? '',
            '体脂肪率率' => $_POST['体脂肪率率'] ?? '',
            '腹囲' => $_POST['腹囲'] ?? '',
            '血圧_収縮期' => $_POST['血圧_収縮期'] ?? '',
            '血圧_拡張期' => $_POST['血圧_拡張期'] ?? '',
            '視力_裸眼_右' => $_POST['視力_裸眼_右'] ?? '',
            '視力_裸眼_左' => $_POST['視力_裸眼_左'] ?? '',
            '視力_矯正_右' => $_POST['視力_矯正_右'] ?? '',
            '視力_矯正_左' => $_POST['視力_矯正_左'] ?? '',
            '聴力' => $_POST['聴力'] ?? '',
            '中性脂肪_空腹時' => $_POST['中性脂肪_空腹時'] ?? '',
            '脂質_HDLコレステロール' => $_POST['脂質_HDLコレステロール'] ?? '',
            '脂質_LDLコレステロール' => $_POST['脂質_LDLコレステロール'] ?? '',
            '肝機能_GOT' => $_POST['肝機能_GOT'] ?? '',
            '肝機能_GPT' => $_POST['肝機能_GPT'] ?? '',
            '肝機能_γ-GT' => $_POST['肝機能_γ-GT'] ?? '',
            '腎_血清クレアチニン' => $_POST['腎_血清クレアチニン'] ?? '',
            '備考1' => $_POST['備考1'] ?? ''
        ];
        $healthCheckModel = new HealthCheck();
        $result = $healthCheckModel->insert($data);
        if (is_numeric($result)) {
            header('Location: ?action=health_check');
            exit;
        } else {
            header('Location: ?action=add_health_check');
            exit;
        }
    }

    public function edit() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            header('Location: ?action=health_check');
            exit;
        }
        $healthCheckModel = new HealthCheck();
        $userId = $_SESSION['user_id'] ?? '';
        $record = $healthCheckModel->getById($id, $userId);
        if (!$record) {
            header('Location: ?action=health_check');
            exit;
        }
        include '../app/views/edit_health_check.php';
    }

    public function update() {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header('Location: ?action=health_check');
            exit;
        }
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($id <= 0) {
            header('Location: ?action=health_check');
            exit;
        }
        $data = [
            '年月日' => !empty($_POST['年月日']) ? $_POST['年月日'] : null,
            '健康管理区分' => $_POST['健康管理区分'] ?? '1',
            '受診機関' => $_POST['受診機関'] ?? '',
            '年齢' => $_POST['年齢'] ?? '',
            '身長' => $_POST['身長'] ?? '',
            '体重' => $_POST['体重'] ?? '',
            'BMI' => $_POST['BMI'] ?? '',
            '体脂肪率率' => $_POST['体脂肪率率'] ?? '',
            '腹囲' => $_POST['腹囲'] ?? '',
            '血圧_収縮期' => $_POST['血圧_収縮期'] ?? '',
            '血圧_拡張期' => $_POST['血圧_拡張期'] ?? '',
            '視力_裸眼_右' => $_POST['視力_裸眼_右'] ?? '',
            '視力_裸眼_左' => $_POST['視力_裸眼_左'] ?? '',
            '視力_矯正_右' => $_POST['視力_矯正_右'] ?? '',
            '視力_矯正_左' => $_POST['視力_矯正_左'] ?? '',
            '聴力' => $_POST['聴力'] ?? '',
            '中性脂肪_空腹時' => $_POST['中性脂肪_空腹時'] ?? '',
            '脂質_HDLコレステロール' => $_POST['脂質_HDLコレステロール'] ?? '',
            '脂質_LDLコレステロール' => $_POST['脂質_LDLコレステロール'] ?? '',
            '肝機能_GOT' => $_POST['肝機能_GOT'] ?? '',
            '肝機能_GPT' => $_POST['肝機能_GPT'] ?? '',
            '肝機能_γ-GT' => $_POST['肝機能_γ-GT'] ?? '',
            '腎_血清クレアチニン' => $_POST['腎_血清クレアチニン'] ?? '',
            '備考1' => $_POST['備考1'] ?? ''
        ];
        $healthCheckModel = new HealthCheck();
        $userId = $_SESSION['user_id'] ?? '';
        $result = $healthCheckModel->update($id, $userId, $data);
        if ($result) {
            header('Location: ?action=health_check');
            exit;
        } else {
            echo "更新に失敗しました";
            echo '<a href="?action=health_check">戻る</a>';
        }
    }

    public function delete() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            header('Location: ?action=health_check');
            exit;
        }
        $healthCheckModel = new HealthCheck();
        $userId = $_SESSION['user_id'] ?? '';
        $result = $healthCheckModel->delete($id, $userId);
        header('Location: ?action=health_check');
        exit;
    }
}
?>
