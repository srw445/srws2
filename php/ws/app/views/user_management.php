<?php
$users = $users ?? [];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="/ws/vendor/bootstrap-5.3.0-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="/ws/vendor/bootstrap-5.3.0-dist/js/bootstrap.bundle.min.js"></script>
    <title>ユーザー管理</title>
</head>
<body class="bg-body-tertiary">
    <?php include __DIR__.'/login_user.php'; ?>
    <main class="container-fluid px-3 px-lg-4 py-4">
        <header class="card border-0 shadow-sm mb-4">
            <div class="card-body d-flex flex-column flex-md-row
                        align-items-md-center justify-content-between gap-3 p-4">
                <div>
                    <p class="text-primary fw-semibold mb-1">マスタ管理</p>
                    <h1 class="h2 mb-2">ユーザー管理</h1>
                    <p class="text-body-secondary mb-0">
                        登録ユーザーと設定値を管理できます。
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="?action=main" class="btn btn-outline-secondary">
                        メニューに戻る
                    </a>
                    <a href="?action=add_user_management" class="btn btn-primary">
                        ＋ ユーザー追加
                    </a>
                </div>
            </div>
        </header>

        <?php if (!empty($message)): ?>
            <div class="alert alert-info" role="status">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <section class="card shadow-sm" aria-labelledby="users-heading">
            <div class="card-header bg-white d-flex flex-wrap
                        justify-content-between align-items-center gap-2 py-3">
                <h2 id="users-heading" class="h5 mb-0">登録ユーザー</h2>
                <span class="badge rounded-pill text-bg-primary">
                    <?= count($users) ?> 件
                </span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">パスワード</th>
                            <th scope="col">設定値1</th>
                            <th scope="col">設定値2</th>
                            <th scope="col">設定値3</th>
                            <th scope="col">設定値4</th>
                            <th scope="col">設定値5</th>
                            <th scope="col">操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td class="text-nowrap">
                                    <?php echo htmlspecialchars($user['ID'] ?? ''); ?>
                                </td>
                                <td class="text-nowrap">
                                    <?php if (!empty($user['パスワード設定済み'])): ?>
                                        <span aria-label="パスワード設定済み">••••••</span>
                                    <?php else: ?>
                                        <span class="text-body-secondary">未設定</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($user['設定値1'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($user['設定値2'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($user['設定値3'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($user['設定値4'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($user['設定値5'] ?? ''); ?></td>
                                <td class="text-nowrap">
                                    <div class="d-flex gap-2">
                                        <a class="btn btn-sm btn-outline-primary"
                                           href="?action=edit_user_management&amp;serial=<?php echo urlencode($user['連番']); ?>">
                                            編集
                                        </a>
                                        <?php if ($user['ID'] === ($_SESSION['user_id'] ?? '')): ?>
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                    disabled title="ログイン中のユーザーは削除できません。">
                                                削除不可
                                            </button>
                                        <?php else: ?>
                                            <form method="post"
                                                  action="?action=delete_user_management">
                                                <input type="hidden" name="csrf_token"
                                                       value="<?php echo htmlspecialchars($csrfToken); ?>">
                                                <input type="hidden" name="serial"
                                                       value="<?php echo htmlspecialchars($user['連番']); ?>">
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('このユーザーを無効化しますか？');">
                                                    削除
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="8" class="text-center text-body-secondary py-5">
                                    登録ユーザーがいません。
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
