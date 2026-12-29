<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <link href="/ws/vendor/bootstrap-5.3.0-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="/ws/vendor/bootstrap-5.3.0-dist/js/bootstrap.bundle.min.js"></script>
    <title>読書記録</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .page-container {
            padding: 30px 20px;
            max-width: 1400px;
            margin: 0 auto;
        }
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .header-section h2 {
            font-size: 2.2rem;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .header-subtitle {
            font-size: 0.95rem;
            opacity: 0.9;
            margin-bottom: 20px;
        }
        .btn-action {
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        .btn-action.back {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }
        .btn-action.back:hover {
            background: rgba(255, 255, 255, 0.35);
            transform: translateY(-2px);
        }
        .btn-action.add {
            background: white;
            color: #667eea;
        }
        .btn-action.add:hover {
            background: #f0f2f5;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.4);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }
        .stat-card {
            background: white;
            padding: 13px 16px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-left: 4px solid #667eea;
        }
        .stat-label {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 3px;
            font-weight: 500;
        }
        .stat-value {
            font-size: 1.35rem;
            line-height: 1.25;
            font-weight: bold;
            color: #667eea;
        }
        .author-section {
            background: white;
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .author-section h6 {
            font-size: 0.95rem;
            font-weight: bold;
            margin-bottom: 7px;
            color: #333;
        }
        .author-table {
            font-size: 0.85rem;
            margin-bottom: 0;
        }
        .author-table th {
            background: #f8f9fa;
            border: none;
            font-weight: 600;
            color: #333;
            padding: 5px 10px;
        }
        .author-table td {
            padding: 5px 10px;
            border-bottom: 1px solid #eee;
        }
        .table-wrapper {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
            max-height: 700px;
            overflow-y: auto;
            margin-top: 10px;
        }
        .table-wrapper .date-column {
            min-width: 125px;
            white-space: nowrap;
        }
        .table-wrapper table {
            margin-bottom: 0;
        }
        .table-wrapper table thead {
            position: sticky;
            top: 0;
            background: #f1f3f5;
            color: #212529;
            z-index: 10;
        }
        .table-wrapper .table > thead > tr > th {
            border: none;
            padding: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            background: #f1f3f5;
            color: #212529;
        }
        .table-wrapper .table > thead > tr > th a {
            color: #212529;
            text-decoration: none;
        }
        .table-wrapper .table > thead > tr > th a:hover {
            color: #5b3fa3;
            text-decoration: underline;
            opacity: 1;
        }
        .table-wrapper table tbody tr {
            border-bottom: 1px solid #eee;
            transition: background-color 0.2s ease;
        }
        .table-wrapper table tbody tr:hover {
            background-color: #f8f9ff;
        }
        .table-wrapper table td {
            padding: 12px;
            font-size: 0.9rem;
            color: #333;
        }
        .btn-edit {
            padding: 5px 12px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 0.85rem;
            white-space: nowrap;
            transition: all 0.2s ease;
            display: inline-block;
        }
        .btn-edit:hover {
            background: #764ba2;
            text-decoration: none;
        }
        .table-sm tr, .table-sm td, .table-sm th {
            padding-top: 0.1rem;
            padding-bottom: 0.1rem;
            min-height: 20px;
        }
    </style>
</head>
<body>
    <div class="page-container">
        <?php include __DIR__.'/login_user.php'; ?>
        
        <div class="header-section">
            <h2>📚 読書記録</h2>
            <div class="header-subtitle">読んだ本の記録と統計を表示しています</div>
            <div>
                <button type="button" class="btn-action back" onclick="location.href='?action=main'">← 戻る</button>
                <button type="button" class="btn-action add" onclick="location.href='?action=add_reading_record'">+ 追加</button>
            </div>
        </div>
        
        <?php $records = $records ?? []; $totals = $totals ?? []; $authorCounts = $authorCounts ?? []; ?>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">読書合計</div>
                <div class="stat-value"><?= htmlspecialchars($totals['読書合計'] ?? 0) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">ページ数合計</div>
                <div class="stat-value"><?= number_format((int)($totals['ページ数合計'] ?? 0)) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">定価合計</div>
                <div class="stat-value">¥<?= number_format((int)($totals['定価合計'] ?? 0)) ?></div>
            </div>
        </div>
        
        <div class="author-section">
            <h6>✍️ 作者別 読書数 TOP5</h6>
            <table class="table author-table">
                <thead>
                    <tr>
                        <th>作者</th>
                        <th style="width: 120px;">読書数</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($authorCounts)): ?>
                        <?php foreach ($authorCounts as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['作者'] ?? '') ?></td>
                                <td><strong><?= number_format((int)($row['読書数'] ?? 0)) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2" style="text-align: center; color: #999;">データがありません</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="table-wrapper">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <?php
                        $currentSort = isset($_GET['sort']) ? $_GET['sort'] : '読了日';
                        $currentOrder = isset($_GET['order']) ? $_GET['order'] : 'ASC';
                        $headers = ['読了日' => '読了日', 'タイトル' => 'タイトル', '作者' => '作者', '出版社' => '出版社', '初版日' => '初版日', '評価' => '評価'];
                        foreach ($headers as $key => $label) {
                            $order = ($currentSort === $key && $currentOrder === 'ASC') ? 'DESC' : 'ASC';
                            $dateColumn = in_array($key, ['読了日', '初版日'], true)
                                ? ' class="date-column"'
                                : '';
                            echo "<th$dateColumn><a href=\"?action=reading_records&sort=$key&order=$order\">$label</a></th>";
                        }
                        ?>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $record): ?>
                        <tr>
                            <td class="date-column"><?php echo htmlspecialchars($record['読了日']); ?></td>
                            <td><?php echo htmlspecialchars($record['タイトル']); ?></td>
                            <td><?php echo htmlspecialchars($record['作者']); ?></td>
                            <td><?php echo htmlspecialchars($record['出版社']); ?></td>
                            <td class="date-column"><?php echo htmlspecialchars($record['初版日']); ?></td>
                            <td><?php echo $record['評価コード名'] !== null && $record['評価コード名'] !== '' ? htmlspecialchars($record['評価コード名']) : ''; ?></td>
                            <td><a href="?action=edit_reading_record&id=<?php echo $record['連番']; ?>" class="btn-edit">編集</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
