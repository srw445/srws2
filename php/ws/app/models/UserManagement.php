<?php
require_once __DIR__ . '/Database.php';

class UserManagement {
    private function loadSql($filename) {
        $path = __DIR__ . '/../../sql/' . $filename;
        if (!file_exists($path)) {
            throw new Exception("SQL file not found: $filename");
        }
        return trim(file_get_contents($path));
    }

    public function getActiveUsers() {
        $pdo = Database::getInstance();
        $stmt = $pdo->query($this->loadSql('get_user_management.sql'));
        return $stmt->fetchAll();
    }

    public function getActiveUserBySerial($serial) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            $this->loadSql('get_user_management_by_serial.sql')
        );
        $stmt->execute([$serial]);
        return $stmt->fetch();
    }

    public function idExists($id, $excludeSerial = 0) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            $this->loadSql('user_management_id_exists.sql')
        );
        $stmt->execute([$id, $excludeSerial]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function countActiveUsers() {
        $pdo = Database::getInstance();
        $stmt = $pdo->query(
            $this->loadSql('count_active_users.sql')
        );
        return (int)$stmt->fetchColumn();
    }

    public function insert($data) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            $this->loadSql('insert_user_management.sql')
        );
        return $stmt->execute([
            $data['ID'],
            $data['パスワード'],
            $data['設定値1'],
            $data['設定値2'],
            $data['設定値3'],
            $data['設定値4'],
            $data['設定値5'],
        ]);
    }

    public function update($serial, $data) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            $this->loadSql('update_user_management.sql')
        );
        return $stmt->execute([
            $data['パスワード'],
            $data['パスワード'],
            $data['設定値1'],
            $data['設定値2'],
            $data['設定値3'],
            $data['設定値4'],
            $data['設定値5'],
            $serial,
        ]);
    }

    public function deactivate($serial) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            $this->loadSql('deactivate_user_management.sql')
        );
        $stmt->execute([$serial]);
        return $stmt->rowCount() > 0;
    }
}
