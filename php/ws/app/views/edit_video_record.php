<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="/ws/vendor/bootstrap-5.3.0-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="/ws/vendor/bootstrap-5.3.0-dist/js/bootstrap.bundle.min.js"></script>
    <title>映像記録編集</title>
</head>
<body class="bg-body-tertiary">
    <?php include __DIR__.'/login_user.php'; ?>
    <main class="container py-4">
        <header class="mb-4">
            <p class="text-primary fw-semibold mb-1">映像記録</p>
            <h1 class="h2 mb-2">記録を編集</h1>
            <p class="text-body-secondary mb-0">
                作品情報や鑑賞メモを更新できます。
            </p>
        </header>

        <form id="editForm" action="?action=update_video_record" method="post">
            <input type="hidden" name="id"
                   value="<?php echo htmlspecialchars($record['連番']); ?>">
            <section class="card shadow-sm mb-4" aria-labelledby="work-info-heading">
                <div class="card-header bg-white py-3">
                    <h2 id="work-info-heading" class="h5 mb-0">作品情報</h2>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="title" class="form-label">タイトル</label>
                            <input type="text" class="form-control" id="title"
                                   name="タイトル"
                                   value="<?php echo htmlspecialchars($record['タイトル'] ?? ''); ?>"
                                   autocomplete="off">
                        </div>
                        <div class="col-md-6">
                            <label for="director" class="form-label">監督</label>
                            <input type="text" class="form-control" id="director"
                                   name="監督"
                                   value="<?php echo htmlspecialchars($record['監督'] ?? ''); ?>"
                                   autocomplete="off">
                        </div>
                        <div class="col-md-6">
                            <label for="lead-actor" class="form-label">主演</label>
                            <input type="text" class="form-control" id="lead-actor"
                                   name="主演"
                                   value="<?php echo htmlspecialchars($record['主演'] ?? ''); ?>"
                                   autocomplete="off">
                        </div>
                    </div>
                </div>
            </section>

            <section class="card shadow-sm mb-4" aria-labelledby="viewing-info-heading">
                <div class="card-header bg-white py-3">
                    <h2 id="viewing-info-heading" class="h5 mb-0">鑑賞情報</h2>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="viewing-date" class="form-label">年月日</label>
                            <input type="date" class="form-control" id="viewing-date"
                                   name="年月日"
                                   value="<?php echo htmlspecialchars($record['年月日'] ?? ''); ?>">
                        </div>
                        <div class="col-sm-6">
                            <label for="video-type" class="form-label">映像区分</label>
                            <?php
                            require_once __DIR__ . '/../models/KubunCode.php';
                            $kubunModel = new KubunCode();
                            $kubunList = $kubunModel->getKubunCodes('区分コード', 'ASC');
                            ?>
                            <select class="form-select" id="video-type" name="映像区分">
                                <option value="">選択してください</option>
                                <?php foreach ($kubunList as $kubun) {
                                    if ($kubun['区分コード'] === '00800') {
                                        $selected = ($record['映像区分'] ?? '') == $kubun['コード']
                                            ? 'selected'
                                            : '';
                                        echo '<option value="' . htmlspecialchars($kubun['コード']) .
                                            '" ' . $selected . '>' .
                                            htmlspecialchars($kubun['コード名']) . '</option>';
                                    }
                                } ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="cinema" class="form-label">映画館</label>
                            <input type="text" class="form-control" id="cinema" name="映画館"
                                   value="<?php echo htmlspecialchars($record['映画館'] ?? ''); ?>">
                        </div>
                    </div>
                </div>
            </section>

            <section class="card shadow-sm mb-4" aria-labelledby="notes-heading">
                <div class="card-header bg-white py-3">
                    <h2 id="notes-heading" class="h5 mb-0">評価・メモ</h2>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="rating" class="form-label">評価</label>
                            <?php
                            $evalList = $kubunModel->getKubunCodes('区分コード', 'ASC');
                            ?>
                            <select class="form-select" id="rating" name="評価">
                                <option value="">選択してください</option>
                                <?php foreach ($evalList as $kubun) {
                                    if ($kubun['区分コード'] === '00200') {
                                        $selected = ($record['評価'] ?? '') == $kubun['コード']
                                            ? 'selected'
                                            : '';
                                        echo '<option value="' . htmlspecialchars($kubun['コード']) .
                                            '" ' . $selected . '>' .
                                            htmlspecialchars($kubun['コード名']) . '</option>';
                                    }
                                } ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="synopsis" class="form-label">あらすじ</label>
                            <textarea class="form-control" id="synopsis" name="あらすじ"
                                      rows="6" maxlength="5000"><?php echo htmlspecialchars($record['あらすじ'] ?? ''); ?></textarea>
                            <div class="form-text">最大5000文字</div>
                        </div>
                        <div class="col-12">
                            <label for="notes" class="form-label">備考</label>
                            <textarea class="form-control" id="notes" name="備考"
                                      rows="4"><?php echo htmlspecialchars($record['備考'] ?? ''); ?></textarea>
                        </div>
                    </div>
                </div>
            </section>

            <div class="d-flex flex-column-reverse flex-sm-row justify-content-between gap-2">
                <a href="?action=video_records" class="btn btn-outline-secondary">
                    一覧に戻る
                </a>
                <button type="submit" class="btn btn-primary px-4">変更を保存</button>
            </div>
        </form>

        <section class="card border-danger-subtle mt-5" aria-labelledby="delete-heading">
            <div class="card-body d-flex flex-column flex-sm-row
                        align-items-sm-center justify-content-between gap-3">
                <div>
                    <h2 id="delete-heading" class="h6 text-danger mb-1">記録の削除</h2>
                    <p class="text-body-secondary small mb-0">
                        この映像記録を削除します。削除後は元に戻せません。
                    </p>
                </div>
                <form id="deleteForm" action="?action=delete_video_record" method="post">
                    <input type="hidden" name="id"
                           value="<?php echo htmlspecialchars($record['連番']); ?>">
                    <button type="submit" class="btn btn-outline-danger"
                            onclick="return confirm('本当に削除しますか？');">
                        この記録を削除
                    </button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
