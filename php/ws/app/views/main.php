<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <link href="/ws/vendor/bootstrap-5.3.0-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="/ws/vendor/bootstrap-5.3.0-dist/js/bootstrap.bundle.min.js"></script>
    <title>メインメニュー</title>
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .header-container h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            background: white;
            padding: 10px 20px;
            border-radius: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .user-profile-name {
            font-size: 0.95rem;
            color: #495057;
        }
        
        .logout-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
            color: white;
            text-decoration: none;
        }
        
        .message-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            font-size: 1rem;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            line-height: 1.6;
        }
        
        .category-section {
            margin-bottom: 40px;
        }
        
        .category-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 3px solid #667eea;
        }
        
        .category-icon {
            font-size: 1.8rem;
            margin-right: 10px;
        }
        
        .category-title {
            font-size: 1.3rem;
            font-weight: bold;
            color: #2c3e50;
            margin: 0;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .menu-btn {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: center;
        }
        
        .menu-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
            border-color: #667eea;
            background: #f8f9ff;
            color: inherit;
            text-decoration: none;
        }
        
        .menu-btn-icon {
            font-size: 2rem;
            line-height: 1;
        }
        
        .menu-btn-label {
            font-size: 0.95rem;
            font-weight: 500;
            color: #2c3e50;
        }
        
        /* カテゴリーごとの色分け */
        .category-record .menu-btn {
            border-left: 4px solid #3498db;
        }
        
        .category-record .menu-btn:hover {
            border-color: #3498db;
        }
        
        .category-master .menu-btn {
            border-left: 4px solid #e74c3c;
        }
        
        .category-master .menu-btn:hover {
            border-color: #e74c3c;
        }
        
        .category-asset .menu-btn {
            border-left: 4px solid #f39c12;
        }
        
        .category-asset .menu-btn:hover {
            border-color: #f39c12;
        }
        
        .category-other .menu-btn {
            border-left: 4px solid #9b59b6;
        }
        
        .category-other .menu-btn:hover {
            border-color: #9b59b6;
        }
        
        .container-wrapper {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        @media (max-width: 768px) {
            .menu-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }
            
            .header-container {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .header-container h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__.'/login_user.php'; ?>
    
    <div class="container-wrapper">
        <!-- ヘッダー部分 -->
        <div class="header-container">
            <h1>📊 メインメニュー</h1>
            <div class="user-profile">
                <span class="user-profile-name">ユーザー: <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'ゲスト') ?></strong></span>
                <form method="get" action="" style="display:inline; margin:0;">
                    <input type="hidden" name="action" value="logout">
                    <button type="submit" class="logout-btn">ログアウト</button>
                </form>
            </div>
        </div>
        
        <!-- メッセージボックス -->
        <?php
        require_once __DIR__.'/../models/Message.php';
        $userId = $_SESSION['user_id'] ?? '';
        $msg = Message::getRandomMessage($userId);
        if ($msg) {
            echo '<div class="message-box">💬 ' . nl2br(htmlspecialchars($msg)) . '</div>';
        }
        ?>
        
        <!-- 記録管理 -->
        <div class="category-section category-record">
            <div class="category-header">
                <span class="category-icon">📚</span>
                <h2 class="category-title">記録管理</h2>
            </div>
            <div class="menu-grid">
                <a href="?action=reading_records" class="menu-btn">
                    <div class="menu-btn-icon">📖</div>
                    <div class="menu-btn-label">読書記録</div>
                </a>
                <a href="?action=video_records" class="menu-btn">
                    <div class="menu-btn-icon">🎬</div>
                    <div class="menu-btn-label">映像記録</div>
                </a>
                <a href="?action=health_check" class="menu-btn">
                    <div class="menu-btn-icon">❤️</div>
                    <div class="menu-btn-label">健康管理</div>
                </a>
            </div>
        </div>
        
        <!-- マスタ管理 -->
        <div class="category-section category-master">
            <div class="category-header">
                <span class="category-icon">⚙️</span>
                <h2 class="category-title">マスタ管理</h2>
            </div>
            <div class="menu-grid">
                <a href="?action=kubun_codes" class="menu-btn">
                    <div class="menu-btn-icon">🏷️</div>
                    <div class="menu-btn-label">区分コード</div>
                </a>
                <a href="?action=asset_kubun_master" class="menu-btn">
                    <div class="menu-btn-icon">📋</div>
                    <div class="menu-btn-label">資産区分マスタ</div>
                </a>
                <a href="?action=asset_master" class="menu-btn">
                    <div class="menu-btn-icon">💎</div>
                    <div class="menu-btn-label">資産マスタ</div>
                </a>
                <a href="?action=user_management" class="menu-btn">
                    <div class="menu-btn-icon">👤</div>
                    <div class="menu-btn-label">ユーザー管理</div>
                </a>
            </div>
        </div>
        
        <!-- 資産管理 -->
        <div class="category-section category-asset">
            <div class="category-header">
                <span class="category-icon">💰</span>
                <h2 class="category-title">資産管理</h2>
            </div>
            <div class="menu-grid">
                <a href="?action=asset_summary" class="menu-btn">
                    <div class="menu-btn-icon">📊</div>
                    <div class="menu-btn-label">資産管理</div>
                </a>
                <a href="?action=freee_transaction" class="menu-btn">
                    <div class="menu-btn-icon">💳</div>
                    <div class="menu-btn-label">freee取引確認</div>
                </a>
                <a href="?action=freee_transaction_summary" class="menu-btn">
                    <div class="menu-btn-icon">📈</div>
                    <div class="menu-btn-label">freee集計</div>
                </a>
            </div>
        </div>
        
        <!-- その他 -->
        <div class="category-section category-other">
            <div class="category-header">
                <span class="category-icon">🔧</span>
                <h2 class="category-title">その他</h2>
            </div>
            <div class="menu-grid">
                <a href="?action=rss_feed" class="menu-btn">
                    <div class="menu-btn-icon">📰</div>
                    <div class="menu-btn-label">RSSリーダー</div>
                </a>
                <a href="?action=calendar" class="menu-btn">
                    <div class="menu-btn-icon">📅</div>
                    <div class="menu-btn-label">カレンダー</div>
                </a>
                <a href="?action=exam_study" class="menu-btn">
                    <div class="menu-btn-icon">✏️</div>
                    <div class="menu-btn-label">試験学習</div>
                </a>
                <a href="?action=resident_tax" class="menu-btn">
                    <div class="menu-btn-icon">🏛️</div>
                    <div class="menu-btn-label">住民税</div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>