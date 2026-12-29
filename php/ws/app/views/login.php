<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="/ws/vendor/bootstrap-5.3.0-dist/css/bootstrap.min.css" rel="stylesheet">
    <title>ログイン</title>
    <style>
        .login-card {
            max-width: 440px;
        }
    </style>
</head>
<body class="bg-body-tertiary">
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
        <section class="card login-card border-0 shadow-sm w-100"
                 aria-labelledby="login-heading">
            <div class="card-body p-4 p-sm-5">
                <div class="text-center mb-4">
                    <div class="text-primary fw-semibold small mb-2">SRWS</div>
                    <h1 id="login-heading" class="h3 mb-2">ログイン</h1>
                    <p class="text-body-secondary mb-0">
                        ユーザーIDとパスワードを入力してください。
                    </p>
                </div>

                <?php if (!empty($loginError)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo htmlspecialchars($loginError); ?>
                    </div>
                <?php endif; ?>

                <form action="?action=authenticate" method="post">
                    <div class="mb-3">
                        <label for="login-user-id" class="form-label">ユーザーID</label>
                        <input type="text" name="user_id" id="login-user-id"
                               class="form-control form-control-lg"
                               autocomplete="username" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label for="login-password" class="form-label">パスワード</label>
                        <input type="password" name="password" id="login-password"
                               class="form-control form-control-lg"
                               autocomplete="current-password" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100"
                            id="login-submit">
                        ログイン
                    </button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
