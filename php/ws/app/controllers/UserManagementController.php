<?php
require_once __DIR__ . '/../models/UserManagement.php';

class UserManagementController {
    public function index() {
        $this->requireLogin();
        $model = new UserManagement();
        $users = $model->getActiveUsers();
        $message = $_SESSION['user_management_message'] ?? '';
        unset($_SESSION['user_management_message']);
        $csrfToken = $this->getCsrfToken();
        include __DIR__ . '/../views/user_management.php';
    }

    public function add() {
        $this->requireLogin();
        $formData = $this->emptyFormData();
        $errors = [];
        $csrfToken = $this->getCsrfToken();
        include __DIR__ . '/../views/add_user_management.php';
    }

    public function insert() {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->isValidCsrfToken()) {
            $this->redirectToList('操作を確認できませんでした。もう一度お試しください。');
        }

        $formData = $this->readFormData();
        $model = new UserManagement();
        try {
            $errors = $this->validateFormData($formData, true, 0, $model);
        } catch (PDOException $e) {
            error_log('User management validation failed: ' . $e->getCode());
            $errors = ['ユーザー情報を確認できませんでした。'];
        }

        if ($errors) {
            $formData['パスワード'] = '';
            $csrfToken = $this->getCsrfToken();
            include __DIR__ . '/../views/add_user_management.php';
            return;
        }

        try {
            $model->insert($formData);
        } catch (PDOException $e) {
            error_log('User management insert failed: ' . $e->getCode());
            $errors = ['ユーザーを追加できませんでした。入力内容を確認してください。'];
            $formData['パスワード'] = '';
            $csrfToken = $this->getCsrfToken();
            include __DIR__ . '/../views/add_user_management.php';
            return;
        }

        $this->redirectToList('ユーザーを追加しました。');
    }

    public function edit() {
        $this->requireLogin();
        $serial = $this->getSerial($_GET['serial'] ?? '');
        if ($serial === null) {
            $this->redirectToList('編集するユーザーが見つかりません。');
        }

        $model = new UserManagement();
        $user = $model->getActiveUserBySerial($serial);
        if (!$user) {
            $this->redirectToList('編集するユーザーが見つかりません。');
        }

        $formData = $user;
        $formData['パスワード'] = '';
        $errors = [];
        $csrfToken = $this->getCsrfToken();
        include __DIR__ . '/../views/edit_user_management.php';
    }

    public function update() {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->isValidCsrfToken()) {
            $this->redirectToList('操作を確認できませんでした。もう一度お試しください。');
        }

        $serial = $this->getSerial($_POST['serial'] ?? '');
        if ($serial === null) {
            $this->redirectToList('編集するユーザーが見つかりません。');
        }

        $model = new UserManagement();
        $user = $model->getActiveUserBySerial($serial);
        if (!$user) {
            $this->redirectToList('編集するユーザーが見つかりません。');
        }

        $formData = $this->readFormData();
        $formData['ID'] = $user['ID'];
        try {
            $errors = $this->validateFormData($formData, false, $serial, $model);
        } catch (PDOException $e) {
            error_log('User management validation failed: ' . $e->getCode());
            $errors = ['ユーザー情報を確認できませんでした。'];
        }

        if ($errors) {
            $formData['パスワード'] = '';
            $csrfToken = $this->getCsrfToken();
            include __DIR__ . '/../views/edit_user_management.php';
            return;
        }

        try {
            $model->update($serial, $formData);
        } catch (PDOException $e) {
            error_log('User management update failed: ' . $e->getCode());
            $errors = ['ユーザー情報を更新できませんでした。入力内容を確認してください。'];
            $formData['パスワード'] = '';
            $csrfToken = $this->getCsrfToken();
            include __DIR__ . '/../views/edit_user_management.php';
            return;
        }

        $this->redirectToList('ユーザー情報を更新しました。');
    }

    public function delete() {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->isValidCsrfToken()) {
            $this->redirectToList('操作を確認できませんでした。もう一度お試しください。');
        }

        $serial = $this->getSerial($_POST['serial'] ?? '');
        if ($serial === null) {
            $this->redirectToList('削除するユーザーが見つかりません。');
        }

        $model = new UserManagement();
        $user = $model->getActiveUserBySerial($serial);
        if (!$user) {
            $this->redirectToList('削除するユーザーが見つかりません。');
        }
        if ($user['ID'] === ($_SESSION['user_id'] ?? '')) {
            $this->redirectToList('ログイン中のユーザーは削除できません。');
        }
        if ($model->countActiveUsers() <= 1) {
            $this->redirectToList('最後のユーザーは削除できません。');
        }
        if (!$model->deactivate($serial)) {
            $this->redirectToList('ユーザーを削除できませんでした。');
        }

        $this->redirectToList('ユーザーを削除しました。');
    }

    private function requireLogin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['user_id'])) {
            header('Location: ?action=login');
            exit;
        }
    }

    private function getCsrfToken() {
        if (empty($_SESSION['user_management_csrf'])) {
            $_SESSION['user_management_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['user_management_csrf'];
    }

    private function isValidCsrfToken() {
        $token = $_POST['csrf_token'] ?? '';
        return is_string($token)
            && isset($_SESSION['user_management_csrf'])
            && hash_equals($_SESSION['user_management_csrf'], $token);
    }

    private function getSerial($value) {
        if (!is_string($value) || !ctype_digit($value)) {
            return null;
        }
        $serial = (int)$value;
        return $serial > 0 ? $serial : null;
    }

    private function emptyFormData() {
        return [
            'ID' => '',
            'パスワード' => '',
            '設定値1' => '',
            '設定値2' => '',
            '設定値3' => '',
            '設定値4' => '',
            '設定値5' => '',
        ];
    }

    private function readFormData() {
        $data = $this->emptyFormData();
        foreach (array_keys($data) as $field) {
            $value = $_POST[$field] ?? '';
            $data[$field] = is_string($value) ? $value : '';
        }
        $data['ID'] = trim($data['ID']);
        return $data;
    }

    private function validateFormData($data, $passwordRequired, $serial, $model) {
        $errors = [];
        if (preg_match('/^.{1,200}$/us', $data['ID']) !== 1) {
            $errors[] = 'IDは1～200文字で入力してください。';
        } elseif ($model->idExists($data['ID'], $serial)) {
            $errors[] = 'このIDは既に登録されています。';
        }

        $password = $data['パスワード'];
        if ($passwordRequired && $password === '') {
            $errors[] = 'パスワードを入力してください。';
        } elseif (
            $password !== ''
            && preg_match('/^.{1,200}$/us', $password) !== 1
        ) {
            $errors[] = 'パスワードは200文字以内で入力してください。';
        }

        foreach (['設定値1', '設定値2', '設定値3', '設定値4', '設定値5'] as $field) {
            if (preg_match('/^.{0,1}$/us', $data[$field]) !== 1) {
                $errors[] = $field . 'は1文字以内で入力してください。';
            }
        }
        return $errors;
    }

    private function redirectToList($message) {
        $_SESSION['user_management_message'] = $message;
        header('Location: ?action=user_management');
        exit;
    }
}
