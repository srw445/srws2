<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="/ws/vendor/bootstrap-5.3.0-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="/ws/vendor/bootstrap-5.3.0-dist/js/bootstrap.bundle.min.js"></script>
    <title>資産マスタ編集</title>
</head>
<body class="bg-body-tertiary">
    <?php include __DIR__.'/login_user.php'; ?>
    <main class="container py-4">
        <header class="mb-4">
            <p class="text-primary fw-semibold mb-1">資産マスタ</p>
            <h1 class="h2 mb-2">資産を編集</h1>
            <p class="text-body-secondary mb-0">
                資産の基本情報や各種区分を更新できます。
            </p>
        </header>

        <form id="editForm" method="post" action="?action=update_asset_master">
            <input type="hidden" name="連番"
                   value="<?php echo htmlspecialchars($record['連番'] ?? ''); ?>">
            <section class="card shadow-sm mb-4" aria-labelledby="asset-info-heading">
                <div class="card-header bg-white py-3">
                    <h2 id="asset-info-heading" class="h5 mb-0">資産情報</h2>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="asset-category" class="form-label">資産区分</label>
                            <?php
                            require_once __DIR__ . '/../models/AssetKubunMaster.php';
                            $kubunModel = new AssetKubunMaster();
                            $kubunList = $kubunModel->getAll();
                            ?>
                            <select name="資産区分コード" id="asset-category"
                                    class="form-select">
                                <option value="">選択してください</option>
                                <?php foreach ($kubunList as $kubun) {
                                    $selected = ($record['資産区分コード'] ?? '') ==
                                        $kubun['資産区分コード'] ? 'selected' : '';
                                    echo '<option value="' .
                                        htmlspecialchars($kubun['資産区分コード']) . '" ' .
                                        $selected . '>' .
                                        htmlspecialchars($kubun['資産区分名']) . '</option>';
                                } ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="asset-code" class="form-label">資産コード</label>
                            <input type="text" name="資産コード" id="asset-code"
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($record['資産コード'] ?? ''); ?>">
                        </div>
                        <div class="col-md-8">
                            <label for="asset-name" class="form-label">資産名</label>
                            <input type="text" name="資産名" id="asset-name"
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($record['資産名'] ?? ''); ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="asset-short-name" class="form-label">資産略名</label>
                            <input type="text" name="資産略名" id="asset-short-name"
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($record['資産略名'] ?? ''); ?>">
                        </div>
                    </div>
                </div>
            </section>

            <section class="card shadow-sm mb-4" aria-labelledby="category-settings-heading">
                <div class="card-header bg-white py-3">
                    <h2 id="category-settings-heading" class="h5 mb-0">区分設定</h2>
                </div>
                <div class="card-body">
                    <?php
                    require_once __DIR__ . '/../models/KubunCode.php';
                    $kubunCodeModel = new KubunCode();
                    $kubunCodes = $kubunCodeModel->getKubunCodes('区分コード', 'ASC');
                    function kubunSelect($name, $id, $kubunCode, $selectedValue, $kubunCodes) {
                        echo '<select name="' . $name . '" id="' . $id .
                            '" class="form-select">';
                        echo '<option value="">選択してください</option>';
                        foreach ($kubunCodes as $kubun) {
                            if ($kubun['区分コード'] === $kubunCode) {
                                $selected = ($selectedValue == $kubun['コード'])
                                    ? 'selected'
                                    : '';
                                echo '<option value="' . htmlspecialchars($kubun['コード']) .
                                    '" ' . $selected . '>' .
                                    htmlspecialchars($kubun['コード名']) . '</option>';
                            }
                        }
                        echo '</select>';
                    }
                    ?>
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-4">
                            <label for="domestic-foreign" class="form-label">国内外区分</label>
                            <?php
                            kubunSelect(
                                '国内外区分',
                                'domestic-foreign',
                                '00300',
                                $record['国内外区分'] ?? '',
                                $kubunCodes
                            );
                            ?>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label for="currency-type" class="form-label">通貨区分</label>
                            <?php
                            kubunSelect(
                                '通貨区分',
                                'currency-type',
                                '00400',
                                $record['通貨区分'] ?? '',
                                $kubunCodes
                            );
                            ?>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label for="account-type" class="form-label">口座区分</label>
                            <?php
                            kubunSelect(
                                '口座区分',
                                'account-type',
                                '00500',
                                $record['口座区分'] ?? '',
                                $kubunCodes
                            );
                            ?>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label for="term-type" class="form-label">長短区分</label>
                            <?php
                            kubunSelect(
                                '長短区分',
                                'term-type',
                                '00600',
                                $record['長短区分'] ?? '',
                                $kubunCodes
                            );
                            ?>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label for="trade-type" class="form-label">売買区分</label>
                            <?php
                            kubunSelect(
                                '売買区分',
                                'trade-type',
                                '00700',
                                $record['売買区分'] ?? '',
                                $kubunCodes
                            );
                            ?>
                        </div>
                    </div>
                </div>
            </section>

            <div class="d-flex flex-column-reverse flex-sm-row justify-content-between gap-2">
                <a href="?action=asset_master" class="btn btn-outline-secondary">
                    一覧に戻る
                </a>
                <button type="submit" class="btn btn-primary px-4">変更を保存</button>
            </div>
        </form>
    </main>
</body>
</html>
