<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="/ws/vendor/bootstrap-5.3.0-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="/ws/vendor/bootstrap-5.3.0-dist/js/bootstrap.bundle.min.js"></script>
    <title>ユーザー追加</title>
</head>
<body class="bg-body-tertiary">
    <?php include __DIR__.'/login_user.php'; ?>
    <main class="container py-4">
        <header class="mb-4">
            <p class="text-primary fw-semibold mb-1">ユーザー管理</p>
            <h1 class="h2 mb-2">ユーザーを追加</h1>
            <p class="text-body-secondary mb-0">
                ログインIDとパスワードを設定してください。
            </p>
        </header>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="?action=insert_user_management">
            <input type="hidden" name="csrf_token"
                   value="<?php echo htmlspecialchars($csrfToken); ?>">
            <section class="card shadow-sm mb-4" aria-labelledby="account-heading">
                <div class="card-header bg-white py-3">
                    <h2 id="account-heading" class="h5 mb-0">ログイン情報</h2>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="user-id" class="form-label">ID</label>
                            <input type="text" name="ID" id="user-id" class="form-control"
                                   maxlength="200" autocomplete="username" required
                                   value="<?php echo htmlspecialchars($formData['ID'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="password" class="form-label">パスワード</label>
                            <input type="password" name="パスワード" id="password"
                                   class="form-control" maxlength="200"
                                   autocomplete="new-password" required>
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
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <?php $field = '設定値' . $i; ?>
                            <div class="col-sm-6 col-lg-4">
                                <label for="setting<?= $i ?>" class="form-label">
                                    <?= $field ?>
                                </label>
                                <input type="text" name="<?= $field ?>"
                                       id="setting<?= $i ?>" class="form-control"
                                       maxlength="1"
                                       value="<?php echo htmlspecialchars($formData[$field] ?? ''); ?>">
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </section>

            <div class="d-flex flex-column-reverse flex-sm-row
                        justify-content-between gap-2">
                <a href="?action=user_management" class="btn btn-outline-secondary">
                    一覧に戻る
                </a>
                <button type="submit" class="btn btn-primary px-4">
                    ユーザーを追加
                </button>
            </div>
        </form>
    </main>
</body>
</html>
