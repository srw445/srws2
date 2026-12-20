<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <link href="/ws/vendor/bootstrap-5.3.0-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="/ws/vendor/bootstrap-5.3.0-dist/js/bootstrap.bundle.min.js"></script>
    <title>映像記録</title>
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
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(245, 87, 108, 0.4);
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
            color: #f5576c;
        }
        .btn-action.add:hover {
            background: #f0f2f5;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.4);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-left: 4px solid #f5576c;
        }
        .stat-label {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 8px;
            font-weight: 500;
        }
        .stat-value {
            font-size: 1.8rem;
            font-weight: bold;
            color: #f5576c;
        }
        .table-wrapper {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-height: 700px;
            overflow-y: auto;
            margin-top: 10px;
        }
        .table-wrapper table {
            margin-bottom: 0;
        }
        .table-wrapper table thead {
            position: sticky;
            top: 0;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            z-index: 10;
        }
        .table-wrapper table th {
            border: none;
            padding: 12px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .table-wrapper table th a {
            color: white;
            text-decoration: none;
        }
        .table-wrapper table th a:hover {
            text-decoration: underline;
            opacity: 0.8;
        }
        .table-wrapper table tbody tr {
            border-bottom: 1px solid #eee;
            transition: background-color 0.2s ease;
        }
        .table-wrapper table tbody tr:hover {
            background-color: #fff5f7;
        }
        .table-wrapper table td {
            padding: 12px;
            font-size: 0.9rem;
            color: #333;
        }
        .btn-edit {
            padding: 5px 12px;
            background: #f5576c;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 0.85rem;
            transition: all 0.2s ease;
            display: inline-block;
        }
        .btn-edit:hover {
            background: #d63447;
            text-decoration: none;
        }
        .record-count {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 20px;
            padding: 10px 15px;
            background: white;
            border-radius: 8px;
            display: inline-block;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        .video-category {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .video-category.movie {
            background: #e3f2fd;
            color: #1565c0;
        }
        .video-category.drama {
            background: #fce4ec;
            color: #c2185b;
        }
        .video-category.anime {
            background: #f3e5f5;
            color: #6a1b9a;
        }
        .video-category.documentary {
            background: #e0f2f1;
            color: #00695c;
        }
        .video-category.other {
            background: #fff3e0;
            color: #e65100;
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
            <h2>🎬 映像記録</h2>
            <div class="header-subtitle">鑑賞した映画・ドラマ・アニメなどの記録を表示しています</div>
            <div>
                <button type="button" class="btn-action back" onclick="location.href='?action=main'">← 戻る</button>
                <button type="button" class="btn-action add" onclick="location.href='?action=add_video_record'">+ 追加</button>
            </div>
        </div>
        
        <?php $records = $records ?? []; $totals = $totals ?? []; ?>
        
        <div class="record-count">
            📊 件数: <strong><?= count($records) ?></strong>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">鑑賞合計</div>
                <div class="stat-value"><?= htmlspecialchars($totals['鑑賞合計'] ?? 0) ?></div>
            </div>
        </div>
        
        <div class="table-wrapper">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <?php
                        $sort = $_GET['sort'] ?? '年月日';
                        $order = $_GET['order'] ?? 'DESC';
                        
                        function sort_link($label, $column, $currentSort, $currentOrder) {
                            $nextOrder = ($currentSort === $column && $currentOrder === 'ASC') ? 'DESC' : 'ASC';
                            $arrow = '';
                            if ($currentSort === $column) {
                                $arrow = $currentOrder === 'ASC' ? '▲' : '▼';
                            }
                            $url = "?action=video_records&sort=" . urlencode($column) . "&order=" . $nextOrder;
                            return "<a href='$url'>$label $arrow</a>";
                        }
                        
                        echo "<th>" . sort_link('年月日', '年月日', $sort, $order) . "</th>";
                        echo "<th>" . sort_link('映像区分', '映像区分', $sort, $order) . "</th>";
                        echo "<th>" . sort_link('タイトル', 'タイトル', $sort, $order) . "</th>";
                        echo "<th>" . sort_link('監督', '監督', $sort, $order) . "</th>";
                        echo "<th>" . sort_link('主演', '主演', $sort, $order) . "</th>";
                        echo "<th>" . sort_link('評価', '評価', $sort, $order) . "</th>";
                        ?>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $record): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($record['年月日'] ?? ''); ?></td>
                            <td>
                                <?php 
                                $category = htmlspecialchars($record['映像区分コード名'] ?? '');
                                $categoryClass = 'other';
                                if (strpos($category, '映画') !== false) $categoryClass = 'movie';
                                elseif (strpos($category, 'ドラマ') !== false) $categoryClass = 'drama';
                                elseif (strpos($category, 'アニメ') !== false) $categoryClass = 'anime';
                                elseif (strpos($category, 'ドキュメンタリー') !== false) $categoryClass = 'documentary';
                                
                                if (!empty($category)) {
                                    echo "<span class='video-category $categoryClass'>$category</span>";
                                }
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($record['タイトル'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($record['監督'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($record['主演'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($record['評価コード名'] ?? ''); ?></td>
                            <td><a href="?action=edit_video_record&id=<?php echo $record['連番']; ?>" class="btn-edit">編集</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
