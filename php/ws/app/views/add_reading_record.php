<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="/ws/vendor/bootstrap-5.3.0-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="/ws/vendor/bootstrap-5.3.0-dist/js/bootstrap.bundle.min.js"></script>
    <title>読書記録追加</title>
</head>
<body class="bg-body-tertiary">
    <?php include __DIR__.'/login_user.php'; ?>
    <main class="container py-4">
        <header class="mb-4">
            <p class="text-primary fw-semibold mb-1">読書記録</p>
            <h1 class="h2 mb-2">本を記録する</h1>
            <p class="text-body-secondary mb-0">
                書誌情報や読了日、評価を入力して記録に追加します。
            </p>
        </header>

        <form id="addForm" action="?action=insert_reading_record" method="post">
            <section class="card shadow-sm mb-4" aria-labelledby="book-info-heading">
                <div class="card-header bg-white py-3">
                    <h2 id="book-info-heading" class="h5 mb-0">本の情報</h2>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="title" class="form-label">タイトル</label>
                            <input type="text" class="form-control" id="title"
                                   name="タイトル" autocomplete="off">
                        </div>
                        <div class="col-md-6">
                            <label for="author" class="form-label">作者</label>
                            <input type="text" class="form-control" id="author"
                                   name="作者" autocomplete="off">
                        </div>
                        <div class="col-md-6">
                            <label for="publisher" class="form-label">出版社</label>
                            <input type="text" class="form-control" id="publisher"
                                   name="出版社" autocomplete="organization">
                        </div>
                        <div class="col-md-6">
                            <label for="format" class="form-label">形式</label>
                            <?php
                            require_once __DIR__ . '/../models/KubunCode.php';
                            $kubunModel = new KubunCode();
                            $formList = $kubunModel->getKubunCodes('区分コード', 'ASC');
                            ?>
                            <select class="form-select" id="format" name="形式">
                                <option value="">選択してください</option>
                                <?php foreach ($formList as $kubun) {
                                    if ($kubun['区分コード'] === '00100') {
                                        echo '<option value="' . htmlspecialchars($kubun['コード']) . '">' .
                                            htmlspecialchars($kubun['コード名']) . '</option>';
                                    }
                                } ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="genre" class="form-label">ジャンル</label>
                            <input type="text" class="form-control" id="genre" name="ジャンル">
                        </div>
                    </div>
                </div>
            </section>

            <section class="card shadow-sm mb-4" aria-labelledby="reading-info-heading">
                <div class="card-header bg-white py-3">
                    <h2 id="reading-info-heading" class="h5 mb-0">読書・出版情報</h2>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6 col-lg-3">
                            <label for="pages" class="form-label">ページ数</label>
                            <input type="number" class="form-control" id="pages"
                                   name="ページ数" min="0" inputmode="numeric">
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <label for="price" class="form-label">定価</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="price"
                                       name="定価" min="0" inputmode="numeric">
                                <span class="input-group-text">円</span>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <label for="first-edition" class="form-label">初版日</label>
                            <input type="date" class="form-control" id="first-edition"
                                   name="初版日">
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <label for="finished-date" class="form-label">読了日</label>
                            <input type="date" class="form-control" id="finished-date"
                                   name="読了日">
                        </div>
                        <div class="col-12">
                            <label for="award" class="form-label">受賞</label>
                            <input type="text" class="form-control" id="award" name="受賞">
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
                                        echo '<option value="' . htmlspecialchars($kubun['コード']) . '">' .
                                            htmlspecialchars($kubun['コード名']) . '</option>';
                                    }
                                } ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="cover-file" class="form-label">表紙ファイル名</label>
                            <input type="text" class="form-control" id="cover-file"
                                   name="表紙ファイル名">
                        </div>
                        <div class="col-12">
                            <label for="synopsis" class="form-label">あらすじ</label>
                            <textarea class="form-control" id="synopsis" name="あらすじ"
                                      rows="6" maxlength="5000"></textarea>
                            <div class="form-text">最大5000文字</div>
                        </div>
                        <div class="col-12">
                            <label for="notes" class="form-label">備考</label>
                            <textarea class="form-control" id="notes" name="備考"
                                      rows="4"></textarea>
                        </div>
                    </div>
                </div>
            </section>

            <div class="d-flex flex-column-reverse flex-sm-row justify-content-between gap-2">
                <a href="?action=reading_records" class="btn btn-outline-secondary">
                    一覧に戻る
                </a>
                <button type="submit" class="btn btn-primary px-4">記録を追加</button>
            </div>
        </form>
    </main>
</body>
</html>
