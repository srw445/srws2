<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>健康管理</title>
    <link href="/ws/vendor/bootstrap-5.3.0-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="/ws/vendor/bootstrap-5.3.0-dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .table-sm tr, .table-sm td, .table-sm th {
            padding-top: 0.1rem;
            padding-bottom: 0.1rem;
            min-height: 20px;
            font-size: 0.85rem;
        }
        .summary-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .summary-row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 10px;
        }
        .summary-item {
            flex: 1;
            min-width: 150px;
        }
        .summary-label {
            font-size: 0.9rem;
            color: #6c757d;
            margin-bottom: 3px;
        }
        .summary-value {
            font-size: 1.2rem;
            font-weight: bold;
            color: #212529;
        }
        .record-table {
            max-height: 600px;
            overflow-y: auto;
        }
        .chart-container {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
            position: relative;
            height: 350px;
        }
        .chart-title {
            font-size: 1rem;
            font-weight: bold;
            margin-bottom: 10px;
            color: #495057;
        }
    </style>
</head>
<body class="bg-body-secondary">
    <?php include __DIR__ . '/login_user.php'; ?>
    <div class="container-fluid mt-3">
        <h2>健康管理</h2>
        <div style="margin-bottom: 15px;">
            <button type="button" class="btn btn-outline-primary" onclick="location.href='?action=main'">戻る</button>
            <button type="button" class="btn btn-outline-primary" onclick="location.href='?action=add_health_check'">追加</button>
        </div>

        <?php $records = $records ?? []; ?>
        
        <div style="font-size: 0.85rem; color: #666; margin-bottom: 1px;">
            件数: <strong><?= count($records) ?></strong>
        </div>
        
        <?php if (!empty($records)): ?>
            <!-- 最新の検診データサマリー -->
            <div class="summary-box">
                <h5>最新の検診データ（<?= htmlspecialchars($records[0]['年月日'] ?? '') ?>）</h5>
                <div class="summary-row">
                    <div class="summary-item">
                        <div class="summary-label">年齢</div>
                        <div class="summary-value"><?= htmlspecialchars($records[0]['年齢'] ?? '-') ?> 歳</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">身長</div>
                        <div class="summary-value"><?= htmlspecialchars($records[0]['身長'] ?? '-') ?> cm</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">体重</div>
                        <div class="summary-value"><?= htmlspecialchars($records[0]['体重'] ?? '-') ?> kg</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">BMI</div>
                        <div class="summary-value"><?= htmlspecialchars($records[0]['BMI'] ?? '-') ?></div>
                    </div>
                </div>
                <div class="summary-row">
                    <div class="summary-item">
                        <div class="summary-label">血圧</div>
                        <div class="summary-value"><?= htmlspecialchars($records[0]['血圧_収縮期'] ?? '-') ?>/<?= htmlspecialchars($records[0]['血圧_拡張期'] ?? '-') ?> mmHg</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">腹囲</div>
                        <div class="summary-value"><?= htmlspecialchars($records[0]['腹囲'] ?? '-') ?> cm</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">体脂肪率</div>
                        <div class="summary-value"><?= htmlspecialchars($records[0]['体脂肪率率'] ?? '-') ?> %</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">受診機関</div>
                        <div class="summary-value" style="font-size: 0.95rem;"><?= htmlspecialchars($records[0]['受診機関'] ?? '-') ?></div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- 検診記録テーブル -->
        <div class="record-table">
            <table class="table table-hover table-sm table-bordered">
                <thead style="position: sticky; top: 0; background: #fff; z-index: 10;">
                    <tr>
                        <th>年月日</th>
                        <th>受診機関</th>
                        <th>年齢</th>
                        <th>身長</th>
                        <th>体重</th>
                        <th>BMI</th>
                        <th>体脂肪率</th>
                        <th>腹囲</th>
                        <th>血圧</th>
                        <th>視力（裸眼）</th>
                        <th>視力（矯正）</th>
                        <th>聴力</th>
                        <th>中性脂肪</th>
                        <th>HDLコレ</th>
                        <th>LDLコレ</th>
                        <th>GOT</th>
                        <th>GPT</th>
                        <th>γ-GT</th>
                        <th>クレアチニン</th>
                        <th>備考</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($records)): ?>
                        <?php foreach ($records as $record): ?>
                            <tr>
                                <td><?= htmlspecialchars($record['年月日'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['受診機関'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['年齢'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['身長'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['体重'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['BMI'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['体脂肪率率'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['腹囲'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['血圧_収縮期'] ?? '') ?>/<?= htmlspecialchars($record['血圧_拡張期'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['視力_裸眼_右'] ?? '') ?>/<?= htmlspecialchars($record['視力_裸眼_左'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['視力_矯正_右'] ?? '') ?>/<?= htmlspecialchars($record['視力_矯正_左'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['聴力'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['中性脂肪_空腹時'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['脂質_HDLコレステロール'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['脂質_LDLコレステロール'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['肝機能_GOT'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['肝機能_GPT'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['肝機能_γ-GT'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['腎_血清クレアチニン'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['備考1'] ?? '') ?></td>
                                <td style="white-space: nowrap;">
                                    <a href="?action=edit_health_check&id=<?= htmlspecialchars($record['連番']) ?>" class="btn btn-sm btn-outline-primary">編集</a>
                                    <a href="?action=delete_health_check&id=<?= htmlspecialchars($record['連番']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('削除してもよろしいですか？')">削除</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="21" class="text-center">データがありません</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- チャート表示 -->
        <?php if (!empty($records)): ?>
            <div class="mt-5">
                <h5 style="margin-bottom: 20px;">健康データの推移</h5>
                
                <!-- 体重推移チャート -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="chart-container">
                            <div class="chart-title">体重推移</div>
                            <canvas id="weightChart"></canvas>
                        </div>
                    </div>
                    
                    <!-- 腹囲推移チャート -->
                    <div class="col-lg-6">
                        <div class="chart-container">
                            <div class="chart-title">腹囲推移</div>
                            <canvas id="waistChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                // チャート用データの準備
                const allHealthData = <?= json_encode(array_map(static function ($row) {
                    return [
                        '年月日' => (string)($row['年月日'] ?? ''),
                        '体重' => $row['体重'] !== null ? (float)$row['体重'] : null,
                        '腹囲' => $row['腹囲'] !== null ? (float)$row['腹囲'] : null,
                    ];
                }, $records), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
                
                // 体重チャート用データ（体重が存在するもののみ）
                const weightData = allHealthData.filter(row => row['体重'] !== null && row['体重'] !== 0);
                weightData.sort((a, b) => {
                    const dateA = new Date(a['年月日']);
                    const dateB = new Date(b['年月日']);
                    return dateA - dateB;
                });

                // 腹囲チャート用データ（腹囲が存在するもののみ）
                const waistData = allHealthData.filter(row => row['腹囲'] !== null && row['腹囲'] !== 0);
                waistData.sort((a, b) => {
                    const dateA = new Date(a['年月日']);
                    const dateB = new Date(b['年月日']);
                    return dateA - dateB;
                });

                // 体重チャート
                new Chart(document.getElementById('weightChart').getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: weightData.map(row => row['年月日']),
                        datasets: [
                            {
                                label: '体重',
                                data: weightData.map(row => row['体重']),
                                borderColor: 'rgba(255, 99, 132, 1)',
                                backgroundColor: 'rgba(255, 99, 132, 0.1)',
                                fill: true,
                                tension: 0.4,
                                borderWidth: 2,
                                pointRadius: 4,
                                pointBackgroundColor: 'rgba(255, 99, 132, 1)',
                                pointBorderColor: '#fff',
                                pointBorderWidth: 2,
                                pointHoverRadius: 6,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: true, position: 'top' },
                            tooltip: {
                                callbacks: {
                                    label: context => `${context.dataset.label}: ${context.parsed.y.toFixed(2)} kg`
                                }
                            }
                        },
                        scales: {
                            x: {
                                title: { display: true, text: '年月日' },
                                ticks: { font: { size: 11 } }
                            },
                            y: {
                                title: { display: true, text: '体重 (kg)' },
                                beginAtZero: false,
                                ticks: { 
                                    callback: value => value.toFixed(1)
                                }
                            }
                        }
                    }
                });

                // 腹囲チャート
                new Chart(document.getElementById('waistChart').getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: waistData.map(row => row['年月日']),
                        datasets: [
                            {
                                label: '腹囲',
                                data: waistData.map(row => row['腹囲']),
                                borderColor: 'rgba(54, 162, 235, 1)',
                                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                                fill: true,
                                tension: 0.4,
                                borderWidth: 2,
                                pointRadius: 4,
                                pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                                pointBorderColor: '#fff',
                                pointBorderWidth: 2,
                                pointHoverRadius: 6,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: true, position: 'top' },
                            tooltip: {
                                callbacks: {
                                    label: context => `${context.dataset.label}: ${context.parsed.y.toFixed(2)} cm`
                                }
                            }
                        },
                        scales: {
                            x: {
                                title: { display: true, text: '年月日' },
                                ticks: { font: { size: 11 } }
                            },
                            y: {
                                title: { display: true, text: '腹囲 (cm)' },
                                beginAtZero: false,
                                ticks: { 
                                    callback: value => value.toFixed(1)
                                }
                            }
                        }
                    }
                });
            </script>
        <?php endif; ?>
    </div>
</body>
</html>
