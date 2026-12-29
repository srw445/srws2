<?php
$sort = $_GET['sort'] ?? '区分コード';
$order = $_GET['order'] ?? 'ASC';
$records = $records ?? [];
$filter = $_GET['kubun_code_filter'] ?? '';
$kubunCodes = array_unique(array_column($records, '区分コード'));
$visibleRecords = array_values(array_filter($records, function ($record) use ($filter) {
    return $filter === '' || ($record['区分コード'] ?? '') === $filter;
}));

function sort_link_kubun($label, $column, $currentSort, $currentOrder) {
    $nextOrder = ($currentSort === $column && $currentOrder === 'ASC') ? 'DESC' : 'ASC';
    $arrow = '';
    if ($currentSort === $column) {
        $arrow = $currentOrder === 'ASC' ? '▲' : '▼';
    }
    $url = "?action=kubun_codes&sort=" . urlencode($column) . "&order=" . $nextOrder;
    return '<a class="link-dark text-decoration-none" href="' . $url . '">' .
        $label . ' ' . $arrow . '</a>';
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="/ws/vendor/bootstrap-5.3.0-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="/ws/vendor/bootstrap-5.3.0-dist/js/bootstrap.bundle.min.js"></script>
    <title>区分コードマスタ</title>
</head>
<body class="bg-body-tertiary">
    <?php include __DIR__.'/login_user.php'; ?>
    <main class="container-fluid px-3 px-lg-4 py-4">
        <header class="card border-0 shadow-sm mb-4">
            <div class="card-body d-flex flex-column flex-md-row
                        align-items-md-center justify-content-between gap-3 p-4">
                <div>
                    <p class="text-primary fw-semibold mb-1">マスタ管理</p>
                    <h1 class="h2 mb-2">区分コードマスタ</h1>
                    <p class="text-body-secondary mb-0">
                        区分とコードの内容を確認・管理できます。
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="?action=main" class="btn btn-outline-secondary">一覧に戻る</a>
                    <a href="?action=add_kubun_code" class="btn btn-primary">＋ 新規追加</a>
                </div>
            </div>
        </header>

        <section class="card shadow-sm mb-4" aria-labelledby="filter-heading">
            <div class="card-header bg-white py-3">
                <h2 id="filter-heading" class="h5 mb-0">絞り込み</h2>
            </div>
            <div class="card-body">
                <form method="get" action="" class="row g-3 align-items-end">
                    <input type="hidden" name="action" value="kubun_codes">
                    <div class="col-12 col-md-6 col-lg-4">
                        <label for="kubun_code_filter" class="form-label">区分コード</label>
                        <select name="kubun_code_filter" id="kubun_code_filter"
                                class="form-select">
                            <option value="">すべて表示</option>
                            <?php foreach ($kubunCodes as $code) {
                                $selected = $filter === $code ? 'selected' : '';
                                echo '<option value="' . htmlspecialchars($code) . '" ' .
                                    $selected . '>' . htmlspecialchars($code) . '</option>';
                            } ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-auto d-flex gap-2">
                        <button type="submit" class="btn btn-outline-primary">
                            絞り込む
                        </button>
                        <a href="?action=kubun_codes" class="btn btn-outline-secondary">
                            クリア
                        </a>
                    </div>
                </form>
            </div>
        </section>

        <section class="card shadow-sm" aria-labelledby="records-heading">
            <div class="card-header bg-white d-flex flex-wrap
                        justify-content-between align-items-center gap-2 py-3">
                <h2 id="records-heading" class="h5 mb-0">登録内容</h2>
                <span class="badge rounded-pill text-bg-primary">
                    <?= count($visibleRecords) ?> 件
                </span>
            </div>
            <div class="table-responsive" style="max-height: 70vh;">
                <table class="table table-hover table-sm align-middle mb-0">
                    <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                        <tr>
                            <th scope="col"><?php echo sort_link_kubun('区分コード', '区分コード', $sort, $order); ?></th>
                            <th scope="col"><?php echo sort_link_kubun('区分名', '区分名', $sort, $order); ?></th>
                            <th scope="col"><?php echo sort_link_kubun('コード', 'コード', $sort, $order); ?></th>
                            <th scope="col"><?php echo sort_link_kubun('コード名', 'コード名', $sort, $order); ?></th>
                            <th scope="col"><?php echo sort_link_kubun('コード名2', 'コード名2', $sort, $order); ?></th>
                            <th scope="col"><?php echo sort_link_kubun('区分説明', '区分説明', $sort, $order); ?></th>
                            <th scope="col"><?php echo sort_link_kubun('設定値1', '設定値1', $sort, $order); ?></th>
                            <th scope="col"><?php echo sort_link_kubun('設定値2', '設定値2', $sort, $order); ?></th>
                            <th scope="col"><?php echo sort_link_kubun('設定値3', '設定値3', $sort, $order); ?></th>
                            <th scope="col">操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($visibleRecords as $record): ?>
                            <tr>
                                <td class="text-nowrap"><?php echo htmlspecialchars($record['区分コード'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($record['区分名'] ?? ''); ?></td>
                                <td class="text-nowrap"><?php echo htmlspecialchars($record['コード'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($record['コード名'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($record['コード名2'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($record['区分説明'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($record['設定値1'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($record['設定値2'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($record['設定値3'] ?? ''); ?></td>
                                <td class="text-nowrap">
                                    <a class="btn btn-sm btn-outline-primary"
                                       href="?action=edit_kubun_code&amp;id=<?php echo urlencode($record['連番']); ?>">
                                        編集
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($visibleRecords)): ?>
                            <tr>
                                <td colspan="10" class="text-center text-body-secondary py-5">
                                    該当する区分コードがありません。
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
