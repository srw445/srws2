<?php
$feedUrls = $feedUrls ?? [];
$rssItems = $rssItems ?? [];
$kubunList = $kubunList ?? [];
$selectedKubun = $_GET['kubun00900'] ?? '';
$currentSort = $_GET['sort'] ?? 'pubDate';
$currentOrder = $_GET['order'] ?? 'DESC';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RSSリーダー</title>
    <link href="/ws/vendor/bootstrap-5.3.0-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="/ws/vendor/bootstrap-5.3.0-dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .rss-content {
            min-width: 18rem;
            max-width: 60rem;
            overflow-wrap: anywhere;
        }
        .rss-content img,
        .rss-content video {
            max-width: 100%;
            height: auto;
        }
        .rss-items-scroll {
            max-height: 82vh;
            overflow-y: auto;
        }
        @media (max-width: 767.98px) {
            .rss-items-scroll {
                max-height: 76vh;
            }
        }
    </style>
</head>
<body class="bg-body-tertiary">
    <?php include __DIR__.'/login_user.php'; ?>
    <main class="container-fluid px-3 px-lg-4 py-4">
        <header class="card border-0 shadow-sm mb-4">
            <div class="card-body d-flex flex-column flex-md-row
                        align-items-md-center justify-content-between gap-3 p-3">
                <div>
                    <p class="text-primary fw-semibold small mb-1">ニュース・記事</p>
                    <h1 class="h4 mb-0">RSSリーダー</h1>
                </div>
                <a href="?action=main" class="btn btn-outline-secondary">
                    メニューに戻る
                </a>
            </div>
        </header>

        <section class="card shadow-sm mb-4" aria-labelledby="feed-filter-heading">
            <div class="card-body p-3">
                <form method="get" class="row g-2 align-items-center">
                    <input type="hidden" name="action" value="rss_feed">
                    <div class="col-12 col-md-auto">
                        <label for="kubun00900" class="col-form-label fw-semibold">
                            フィードの種類
                        </label>
                    </div>
                    <div class="col-12 col-md-5 col-lg-4">
                        <select id="kubun00900" name="kubun00900" class="form-select">
                            <option value="">すべてのフィード</option>
                            <?php foreach ($kubunList as $row): ?>
                                <option value="<?php echo htmlspecialchars($row['コード']); ?>"
                                    <?php echo $selectedKubun === $row['コード'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($row['コード名']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-auto d-flex gap-2">
                        <button type="submit" class="btn btn-primary">表示</button>
                        <a href="?action=rss_feed" class="btn btn-outline-secondary">
                            クリア
                        </a>
                    </div>
                </form>
            </div>
        </section>

        <?php if (empty($feedUrls) || !is_array($feedUrls)): ?>
            <div class="alert alert-info" role="status">
                表示できるフィードがありません。フィードの設定を確認してください。
            </div>
        <?php elseif (!empty($rssItems) && is_array($rssItems)): ?>
            <section class="card shadow-sm" aria-labelledby="feed-items-heading">
                <div class="card-header bg-white d-flex flex-wrap
                            justify-content-between align-items-center gap-2 py-3">
                    <h2 id="feed-items-heading" class="h5 mb-0">記事一覧</h2>
                    <span class="badge rounded-pill text-bg-primary">
                        <?= count($rssItems) ?> 件
                    </span>
                </div>
                <div class="table-responsive rss-items-scroll">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"
                               style="position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <?php
                                $headers = [
                                    'feed_name' => 'フィード名',
                                    'title' => '記事内容',
                                    'pubDate' => '公開日時',
                                ];
                                foreach ($headers as $key => $label) {
                                    $order = ($currentSort === $key && $currentOrder === 'ASC')
                                        ? 'DESC'
                                        : 'ASC';
                                    $params = $_GET;
                                    $params['sort'] = $key;
                                    $params['order'] = $order;
                                    $query = http_build_query($params);
                                    $arrow = '';
                                    if ($currentSort === $key) {
                                        $arrow = $currentOrder === 'ASC' ? ' ▲' : ' ▼';
                                    }
                                    echo '<th scope="col"><a class="link-dark text-decoration-none" href="?' .
                                        htmlspecialchars($query) . '">' . htmlspecialchars($label) .
                                        $arrow . '</a></th>';
                                }
                                ?>
                                <th scope="col">リンク</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rssItems as $item): ?>
                                <tr>
                                    <td class="text-nowrap">
                                        <?php echo htmlspecialchars($item['feed_name'] ?? ''); ?>
                                    </td>
                                    <td>
                                        <div class="rss-content">
                                            <?php echo html_entity_decode(
                                                $item['content'] ?? '',
                                                ENT_QUOTES | ENT_HTML5,
                                                'UTF-8'
                                            ); ?>
                                        </div>
                                    </td>
                                    <td class="text-nowrap">
                                        <?php
                                        $pubDate = $item['pubDate'] ?? '';
                                        if ($pubDate) {
                                            $dt = new DateTime($pubDate);
                                            $weekdays = ['日', '月', '火', '水', '木', '金', '土'];
                                            $weekday = $weekdays[(int)$dt->format('w')];
                                            echo $dt->format("Y年m月d日($weekday) H:i:s");
                                        }
                                        ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <a class="btn btn-sm btn-outline-primary"
                                           href="<?php echo htmlspecialchars($item['link'] ?? ''); ?>"
                                           target="_blank" rel="noopener noreferrer">
                                            記事を開く
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php else: ?>
            <div class="alert alert-warning" role="status">
                記事を取得できませんでした。フィードの設定や接続を確認してください。
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
