<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="/ws/vendor/bootstrap-5.3.0-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="/ws/vendor/bootstrap-5.3.0-dist/js/bootstrap.bundle.min.js"></script>
    <title>区分コード編集</title>
</head>
<body class="bg-body-tertiary">
    <?php include __DIR__.'/login_user.php'; ?>
    <main class="container py-4">
        <header class="mb-4">
            <p class="text-primary fw-semibold mb-1">区分コードマスタ</p>
            <h1 class="h2 mb-2">コードを編集</h1>
            <p class="text-body-secondary mb-0">
                コードの名称や補足情報を更新できます。
            </p>
        </header>

        <form id="editForm" action="?action=update_kubun_code" method="post">
            <input type="hidden" name="id"
                   value="<?php echo htmlspecialchars($record['連番'] ?? ''); ?>">
            <section class="card shadow-sm mb-4" aria-labelledby="identity-heading">
                <div class="card-header bg-white py-3">
                    <h2 id="identity-heading" class="h5 mb-0">識別情報</h2>
                </div>
                <div class="card-body">
                    <p class="form-text mb-3">
                        区分コードとコードは登録後に変更できません。
                    </p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="kubun-code" class="form-label">区分コード</label>
                            <input type="text" name="区分コード" id="kubun-code"
                                   class="form-control bg-body-secondary" readonly
                                   value="<?php echo htmlspecialchars($record['区分コード'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="kubun-name" class="form-label">区分名</label>
                            <input type="text" name="区分名" id="kubun-name"
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($record['区分名'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="code" class="form-label">コード</label>
                            <input type="text" name="コード" id="code"
                                   class="form-control bg-body-secondary" readonly
                                   value="<?php echo htmlspecialchars($record['コード'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="code-name" class="form-label">コード名</label>
                            <input type="text" name="コード名" id="code-name"
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($record['コード名'] ?? ''); ?>">
                        </div>
                    </div>
                </div>
            </section>

            <section class="card shadow-sm mb-4" aria-labelledby="details-heading">
                <div class="card-header bg-white py-3">
                    <h2 id="details-heading" class="h5 mb-0">補足情報</h2>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="code-name2" class="form-label">コード名2</label>
                            <input type="text" name="コード名2" id="code-name2"
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($record['コード名2'] ?? ''); ?>">
                        </div>
                        <div class="col-12">
                            <label for="kubun-description" class="form-label">区分説明</label>
                            <input type="text" name="区分説明" id="kubun-description"
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($record['区分説明'] ?? ''); ?>">
                        </div>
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
                <a href="?action=kubun_codes" class="btn btn-outline-secondary">
                    一覧に戻る
                </a>
                <button type="submit" class="btn btn-primary px-4">変更を保存</button>
            </div>
        </form>
    </main>
</body>
</html>
