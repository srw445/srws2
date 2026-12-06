<?php
require_once 'Database.php';

class HealthCheck {
    public function getAll($userId) {
        try {
            $pdo = Database::getInstance();
            $sql = "SELECT * FROM `健康管理` WHERE `ユーザID` = ? AND `削除F` IS NULL ORDER BY `年月日` DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function getById($id, $userId) {
        try {
            $pdo = Database::getInstance();
            $sql = "SELECT * FROM `健康管理` WHERE `連番` = ? AND `ユーザID` = ? AND `削除F` IS NULL";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id, $userId]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (PDOException $e) {
            return null;
        }
    }

    public function insert($data) {
        try {
            $pdo = Database::getInstance();
            $sql = "INSERT INTO `健康管理` (
                `ユーザID`, `年月日`, `健康管理区分`, `受診機関`, `年齢`, `身長`, `体重`, `BMI`, `体脂肪率率`, `腹囲`,
                `血圧_収縮期`, `血圧_拡張期`, `視力_裸眼_右`, `視力_裸眼_左`, `視力_矯正_右`, `視力_矯正_左`, `聴力`,
                `中性脂肪_空腹時`, `脂質_HDLコレステロール`, `脂質_LDLコレステロール`, `肝機能_GOT`, `肝機能_GPT`, `肝機能_γ-GT`, `腎_血清クレアチニン`, `備考1`
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([
                $data['ユーザID'] ?? '',
                $data['年月日'] ?? null,
                $data['健康管理区分'] ?? '',
                $data['受診機関'] ?? '',
                !empty($data['年齢']) ? (int)$data['年齢'] : null,
                !empty($data['身長']) ? (float)$data['身長'] : null,
                !empty($data['体重']) ? (float)$data['体重'] : null,
                !empty($data['BMI']) ? (float)$data['BMI'] : null,
                !empty($data['体脂肪率率']) ? (float)$data['体脂肪率率'] : null,
                !empty($data['腹囲']) ? (float)$data['腹囲'] : null,
                !empty($data['血圧_収縮期']) ? (int)$data['血圧_収縮期'] : null,
                !empty($data['血圧_拡張期']) ? (int)$data['血圧_拡張期'] : null,
                !empty($data['視力_裸眼_右']) ? (float)$data['視力_裸眼_右'] : null,
                !empty($data['視力_裸眼_左']) ? (float)$data['視力_裸眼_左'] : null,
                !empty($data['視力_矯正_右']) ? (float)$data['視力_矯正_右'] : null,
                !empty($data['視力_矯正_左']) ? (float)$data['視力_矯正_左'] : null,
                $data['聴力'] ?? null,
                !empty($data['中性脂肪_空腹時']) ? (int)$data['中性脂肪_空腹時'] : null,
                !empty($data['脂質_HDLコレステロール']) ? (int)$data['脂質_HDLコレステロール'] : null,
                !empty($data['脂質_LDLコレステロール']) ? (int)$data['脂質_LDLコレステロール'] : null,
                !empty($data['肝機能_GOT']) ? (int)$data['肝機能_GOT'] : null,
                !empty($data['肝機能_GPT']) ? (int)$data['肝機能_GPT'] : null,
                !empty($data['肝機能_γ-GT']) ? (int)$data['肝機能_γ-GT'] : null,
                !empty($data['腎_血清クレアチニン']) ? (float)$data['腎_血清クレアチニン'] : null,
                $data['備考1'] ?? null
            ]);
            
            return $result ? $pdo->lastInsertId() : false;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function update($id, $userId, $data) {
        try {
            $pdo = Database::getInstance();
            $sql = "UPDATE `健康管理` SET
                `年月日` = ?, `健康管理区分` = ?, `受診機関` = ?, `年齢` = ?, `身長` = ?, `体重` = ?, `BMI` = ?, 
                `体脂肪率率` = ?, `腹囲` = ?, `血圧_収縮期` = ?, `血圧_拡張期` = ?, `視力_裸眼_右` = ?, `視力_裸眼_左` = ?,
                `視力_矯正_右` = ?, `視力_矯正_左` = ?, `聴力` = ?, `中性脂肪_空腹時` = ?, `脂質_HDLコレステロール` = ?,
                `脂質_LDLコレステロール` = ?, `肝機能_GOT` = ?, `肝機能_GPT` = ?, `肝機能_γ-GT` = ?, `腎_血清クレアチニン` = ?, `備考1` = ?
                WHERE `連番` = ? AND `ユーザID` = ?";
            
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([
                $data['年月日'] ?? null,
                $data['健康管理区分'] ?? '',
                $data['受診機関'] ?? '',
                !empty($data['年齢']) ? (int)$data['年齢'] : null,
                !empty($data['身長']) ? (float)$data['身長'] : null,
                !empty($data['体重']) ? (float)$data['体重'] : null,
                !empty($data['BMI']) ? (float)$data['BMI'] : null,
                !empty($data['体脂肪率率']) ? (float)$data['体脂肪率率'] : null,
                !empty($data['腹囲']) ? (float)$data['腹囲'] : null,
                !empty($data['血圧_収縮期']) ? (int)$data['血圧_収縮期'] : null,
                !empty($data['血圧_拡張期']) ? (int)$data['血圧_拡張期'] : null,
                !empty($data['視力_裸眼_右']) ? (float)$data['視力_裸眼_右'] : null,
                !empty($data['視力_裸眼_左']) ? (float)$data['視力_裸眼_左'] : null,
                !empty($data['視力_矯正_右']) ? (float)$data['視力_矯正_右'] : null,
                !empty($data['視力_矯正_左']) ? (float)$data['視力_矯正_左'] : null,
                $data['聴力'] ?? null,
                !empty($data['中性脂肪_空腹時']) ? (int)$data['中性脂肪_空腹時'] : null,
                !empty($data['脂質_HDLコレステロール']) ? (int)$data['脂質_HDLコレステロール'] : null,
                !empty($data['脂質_LDLコレステロール']) ? (int)$data['脂質_LDLコレステロール'] : null,
                !empty($data['肝機能_GOT']) ? (int)$data['肝機能_GOT'] : null,
                !empty($data['肝機能_GPT']) ? (int)$data['肝機能_GPT'] : null,
                !empty($data['肝機能_γ-GT']) ? (int)$data['肝機能_γ-GT'] : null,
                !empty($data['腎_血清クレアチニン']) ? (float)$data['腎_血清クレアチニン'] : null,
                $data['備考1'] ?? null,
                $id,
                $userId
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function delete($id, $userId) {
        try {
            $pdo = Database::getInstance();
            $sql = "UPDATE `健康管理` SET `削除F` = '1' WHERE `連番` = ? AND `ユーザID` = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$id, $userId]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>
