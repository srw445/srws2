<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>健康管理 - 編集</title>
    <link href="/ws/vendor/bootstrap-5.3.0-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="/ws/vendor/bootstrap-5.3.0-dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .form-section {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .form-section h5 {
            margin-bottom: 15px;
            color: #495057;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 10px;
        }
        .form-row-custom {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body class="bg-body-secondary">
    <?php include __DIR__ . '/login_user.php'; ?>
    <div class="container mt-3">
        <h2>健康管理 - 編集</h2>
        <div style="margin-bottom: 15px;">
            <button type="button" class="btn btn-outline-secondary" onclick="location.href='?action=health_check'">戻る</button>
        </div>

        <?php $record = $record ?? []; ?>
        <form method="POST" action="?action=update_health_check" class="needs-validation">
            <input type="hidden" name="id" value="<?= htmlspecialchars($record['連番'] ?? '') ?>">

            <!-- 基本情報 -->
            <div class="form-section">
                <h5>基本情報</h5>
                <div class="form-row-custom">
                    <div>
                        <label for="年月日" class="form-label">検診年月日 *</label>
                        <input type="date" class="form-control" id="年月日" name="年月日" value="<?= htmlspecialchars($record['年月日'] ?? '') ?>" required>
                    </div>
                    <div>
                        <label for="健康管理区分" class="form-label">区分</label>
                        <select class="form-select" id="健康管理区分" name="健康管理区分">
                            <option value="1" <?= ($record['健康管理区分'] ?? '') === '1' ? 'selected' : '' ?>>定期健診</option>
                            <option value="2" <?= ($record['健康管理区分'] ?? '') === '2' ? 'selected' : '' ?>>人間ドック</option>
                            <option value="9" <?= ($record['健康管理区分'] ?? '') === '9' ? 'selected' : '' ?>>その他</option>
                        </select>
                    </div>
                    <div>
                        <label for="受診機関" class="form-label">受診機関</label>
                        <input type="text" class="form-control" id="受診機関" name="受診機関" value="<?= htmlspecialchars($record['受診機関'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <!-- 身体計測 -->
            <div class="form-section">
                <h5>身体計測</h5>
                <div class="form-row-custom">
                    <div>
                        <label for="年齢" class="form-label">年齢</label>
                        <input type="number" class="form-control" id="年齢" name="年齢" value="<?= htmlspecialchars($record['年齢'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="身長" class="form-label">身長 (cm)</label>
                        <input type="number" step="0.1" class="form-control" id="身長" name="身長" value="<?= htmlspecialchars($record['身長'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="体重" class="form-label">体重 (kg)</label>
                        <input type="number" step="0.1" class="form-control" id="体重" name="体重" value="<?= htmlspecialchars($record['体重'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="BMI" class="form-label">BMI</label>
                        <input type="number" step="0.1" class="form-control" id="BMI" name="BMI" value="<?= htmlspecialchars($record['BMI'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="体脂肪率率" class="form-label">体脂肪率 (%)</label>
                        <input type="number" step="0.1" class="form-control" id="体脂肪率率" name="体脂肪率率" value="<?= htmlspecialchars($record['体脂肪率率'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="腹囲" class="form-label">腹囲 (cm)</label>
                        <input type="number" step="0.1" class="form-control" id="腹囲" name="腹囲" value="<?= htmlspecialchars($record['腹囲'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <!-- 循環器系 -->
            <div class="form-section">
                <h5>循環器系</h5>
                <div class="form-row-custom">
                    <div>
                        <label for="血圧_収縮期" class="form-label">血圧（収縮期） (mmHg)</label>
                        <input type="number" class="form-control" id="血圧_収縮期" name="血圧_収縮期" value="<?= htmlspecialchars($record['血圧_収縮期'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="血圧_拡張期" class="form-label">血圧（拡張期） (mmHg)</label>
                        <input type="number" class="form-control" id="血圧_拡張期" name="血圧_拡張期" value="<?= htmlspecialchars($record['血圧_拡張期'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <!-- 眼科・聴力 -->
            <div class="form-section">
                <h5>眼科・聴力</h5>
                <div class="form-row-custom">
                    <div>
                        <label for="視力_裸眼_右" class="form-label">視力（裸眼_右）</label>
                        <input type="number" step="0.1" class="form-control" id="視力_裸眼_右" name="視力_裸眼_右" value="<?= htmlspecialchars($record['視力_裸眼_右'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="視力_裸眼_左" class="form-label">視力（裸眼_左）</label>
                        <input type="number" step="0.1" class="form-control" id="視力_裸眼_左" name="視力_裸眼_左" value="<?= htmlspecialchars($record['視力_裸眼_左'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="視力_矯正_右" class="form-label">視力（矯正_右）</label>
                        <input type="number" step="0.1" class="form-control" id="視力_矯正_右" name="視力_矯正_右" value="<?= htmlspecialchars($record['視力_矯正_右'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="視力_矯正_左" class="form-label">視力（矯正_左）</label>
                        <input type="number" step="0.1" class="form-control" id="視力_矯正_左" name="視力_矯正_左" value="<?= htmlspecialchars($record['視力_矯正_左'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="聴力" class="form-label">聴力</label>
                        <select class="form-select" id="聴力" name="聴力">
                            <option value="">選択</option>
                            <option value="A" <?= ($record['聴力'] ?? '') === 'A' ? 'selected' : '' ?>>A（正常）</option>
                            <option value="B" <?= ($record['聴力'] ?? '') === 'B' ? 'selected' : '' ?>>B（軽度異常）</option>
                            <option value="C" <?= ($record['聴力'] ?? '') === 'C' ? 'selected' : '' ?>>C（要治療）</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- 血液検査 - 脂質 -->
            <div class="form-section">
                <h5>血液検査 - 脂質代謝</h5>
                <div class="form-row-custom">
                    <div>
                        <label for="中性脂肪_空腹時" class="form-label">中性脂肪（空腹時）(mg/dL)</label>
                        <input type="number" class="form-control" id="中性脂肪_空腹時" name="中性脂肪_空腹時" value="<?= htmlspecialchars($record['中性脂肪_空腹時'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="脂質_HDLコレステロール" class="form-label">HDLコレステロール (mg/dL)</label>
                        <input type="number" class="form-control" id="脂質_HDLコレステロール" name="脂質_HDLコレステロール" value="<?= htmlspecialchars($record['脂質_HDLコレステロール'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="脂質_LDLコレステロール" class="form-label">LDLコレステロール (mg/dL)</label>
                        <input type="number" class="form-control" id="脂質_LDLコレステロール" name="脂質_LDLコレステロール" value="<?= htmlspecialchars($record['脂質_LDLコレステロール'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <!-- 血液検査 - 肝機能・腎機能 -->
            <div class="form-section">
                <h5>血液検査 - 肝機能・腎機能</h5>
                <div class="form-row-custom">
                    <div>
                        <label for="肝機能_GOT" class="form-label">GOT (IU/L)</label>
                        <input type="number" class="form-control" id="肝機能_GOT" name="肝機能_GOT" value="<?= htmlspecialchars($record['肝機能_GOT'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="肝機能_GPT" class="form-label">GPT (IU/L)</label>
                        <input type="number" class="form-control" id="肝機能_GPT" name="肝機能_GPT" value="<?= htmlspecialchars($record['肝機能_GPT'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="肝機能_γ-GT" class="form-label">γ-GT (IU/L)</label>
                        <input type="number" class="form-control" id="肝機能_γ-GT" name="肝機能_γ-GT" value="<?= htmlspecialchars($record['肝機能_γ-GT'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="腎_血清クレアチニン" class="form-label">血清クレアチニン (mg/dL)</label>
                        <input type="number" step="0.01" class="form-control" id="腎_血清クレアチニン" name="腎_血清クレアチニン" value="<?= htmlspecialchars($record['腎_血清クレアチニン'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <!-- 備考 -->
            <div class="form-section">
                <h5>その他</h5>
                <div>
                    <label for="備考1" class="form-label">備考</label>
                    <textarea class="form-control" id="備考1" name="備考1" rows="4"><?= htmlspecialchars($record['備考1'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- ボタン -->
            <div style="margin-bottom: 20px;">
                <button type="submit" class="btn btn-primary">更新</button>
                <button type="reset" class="btn btn-secondary">リセット</button>
                <button type="button" class="btn btn-outline-secondary" onclick="location.href='?action=health_check'">キャンセル</button>
            </div>
        </form>
    </div>

    <script>
        // form検証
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

        // BMI自動計算
        const heightInput = document.getElementById('身長');
        const weightInput = document.getElementById('体重');
        const bmiInput = document.getElementById('BMI');

        function calculateBMI() {
            const height = parseFloat(heightInput.value);
            const weight = parseFloat(weightInput.value);
            if (height > 0 && weight > 0) {
                const bmi = (weight / (height / 100) ** 2).toFixed(1);
                bmiInput.value = bmi;
            }
        }

        heightInput?.addEventListener('change', calculateBMI);
        weightInput?.addEventListener('change', calculateBMI);
    </script>
</body>
</html>
