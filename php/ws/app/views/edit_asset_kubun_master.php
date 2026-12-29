<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="/ws/vendor/bootstrap-5.3.0-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="/ws/vendor/bootstrap-5.3.0-dist/js/bootstrap.bundle.min.js"></script>
    <title>資産区分マスタ編集</title>
</head>
<body class="bg-body-tertiary">
    <?php include __DIR__.'/login_user.php'; ?>
    <main class="container py-4">
        <header class="mb-4">
            <p class="text-primary fw-semibold mb-1">資産区分マスタ</p>
            <h1 class="h2 mb-2">資産区分を編集</h1>
            <p class="text-body-secondary mb-0">
                区分の基本情報や設定値を更新できます。
            </p>
        </header>

        <form id="editForm" method="post" action="?action=update_asset_kubun_master">
            <section class="card shadow-sm mb-4" aria-labelledby="category-info-heading">
                <div class="card-header bg-white py-3">
                    <h2 id="category-info-heading" class="h5 mb-0">区分情報</h2>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="asset-category-code" class="form-label">
                                資産区分コード
                            </label>
                            <input type="text" name="資産区分コード"
                                   id="asset-category-code" class="form-control"
                                   value="<?php echo htmlspecialchars($record['資産区分コード'] ?? ''); ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="asset-category-name" class="form-label">
                                資産区分名
                            </label>
                            <input type="text" name="資産区分名"
                                   id="asset-category-name" class="form-control"
                                   value="<?php echo htmlspecialchars($record['資産区分名'] ?? ''); ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="asset-category-short-name" class="form-label">
                                資産区分略名
                            </label>
                            <input type="text" name="資産区分略名"
                                   id="asset-category-short-name" class="form-control"
                                   value="<?php echo htmlspecialchars($record['資産区分略名'] ?? ''); ?>">
                        </div>
                    </div>
                </div>
            </section>

            <section class="card shadow-sm mb-4" aria-labelledby="settings-heading">
                <div class="card-header bg-white py-3">
                    <h2 id="settings-heading" class="h5 mb-0">設定値</h2>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="setting1" class="form-label">設定値1</label>
                            <input type="text" name="設定値1" id="setting1"
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($record['設定値1'] ?? ''); ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="setting2" class="form-label">設定値2</label>
                            <input type="text" name="設定値2" id="setting2"
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($record['設定値2'] ?? ''); ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="setting3" class="form-label">設定値3</label>
                            <input type="text" name="設定値3" id="setting3"
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($record['設定値3'] ?? ''); ?>">
                        </div>
                    </div>
                </div>
            </section>

            <div class="d-flex flex-column-reverse flex-sm-row justify-content-between gap-2">
                <a href="?action=asset_kubun_master" class="btn btn-outline-secondary">
                    一覧に戻る
                </a>
                <button type="submit" class="btn btn-primary px-4">変更を保存</button>
            </div>
        </form>
    </main>
</body>
</html>
