<?php
$records = $records ?? [];
$currentSort = $_GET['sort'] ?? '資産コード';
$currentOrder = $_GET['order'] ?? 'ASC';
$headers = [
    '資産区分名' => '資産区分名',
    '資産コード' => '資産コード',
    '資産名' => '資産名',
    '資産略名' => '資産略名',
    '国内外区分名' => '国内外区分',
    '通貨区分名' => '通貨区分',
    '口座区分名' => '口座区分',
    '長短区分名' => '長短区分',
    '売買区分名' => '売買区分',
];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="/ws/vendor/bootstrap-5.3.0-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="/ws/vendor/bootstrap-5.3.0-dist/js/bootstrap.bundle.min.js"></script>
    <title>資産マスタ</title>
</head>
<body class="bg-body-tertiary">
    <?php include __DIR__.'/login_user.php'; ?>
    <main class="container-fluid px-3 px-lg-4 py-4">
        <header class="card border-0 shadow-sm mb-4">
            <div class="card-body d-flex flex-column flex-md-row
                        align-items-md-center justify-content-between gap-3 p-4">
                <div>
                    <p class="text-primary fw-semibold mb-1">マスタ管理</p>
                    <h1 class="h2 mb-2">資産マスタ</h1>
                    <p class="text-body-secondary mb-0">
                        資産の基本情報と各種区分を確認・管理できます。
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="?action=main" class="btn btn-outline-secondary">
                        メニューに戻る
                    </a>
                    <a href="?action=add_asset_master" class="btn btn-primary">
                        ＋ 新規追加
                    </a>
                </div>
            </div>
        </header>

        <section class="card shadow-sm" aria-labelledby="records-heading">
            <div class="card-header bg-white d-flex flex-wrap
                        justify-content-between align-items-center gap-2 py-3">
                <h2 id="records-heading" class="h5 mb-0">登録内容</h2>
                <span class="badge rounded-pill text-bg-primary">
                    <?= count($records) ?> 件
                </span>
            </div>
            <div class="table-responsive" style="max-height: 70vh;">
                <table class="table table-hover table-sm align-middle mb-0">
                    <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                        <tr>
                            <?php foreach ($headers as $key => $label) {
                                $order = ($currentSort === $key && $currentOrder === 'ASC')
                                    ? 'DESC'
                                    : 'ASC';
                                $url = '?' . http_build_query([
                                    'action' => 'asset_master',
                                    'sort' => $key,
                                    'order' => $order,
                                ]);
                                $arrow = '';
                                if ($currentSort === $key) {
                                    $arrow = $currentOrder === 'ASC' ? ' ▲' : ' ▼';
                                }
                                echo '<th scope="col"><a class="link-dark text-decoration-none" href="' .
                                    htmlspecialchars($url) . '">' . htmlspecialchars($label) .
                                    $arrow . '</a></th>';
                            } ?>
                            <th scope="col">操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $record): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($record['資産区分名'] ?? ''); ?></td>
                                <td class="text-nowrap">
                                    <?php echo htmlspecialchars($record['資産コード'] ?? ''); ?>
                                </td>
                                <td><?php echo htmlspecialchars($record['資産名'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($record['資産略名'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($record['国内外区分名'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($record['通貨区分名'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($record['口座区分名'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($record['長短区分名'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($record['売買区分名'] ?? ''); ?></td>
                                <td class="text-nowrap">
                                    <a class="btn btn-sm btn-outline-primary"
                                       href="?action=edit_asset_master&amp;id=<?php echo urlencode($record['連番']); ?>">
                                        編集
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($records)): ?>
                            <tr>
                                <td colspan="10" class="text-center text-body-secondary py-5">
                                    資産が登録されていません。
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
