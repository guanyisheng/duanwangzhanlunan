<?php
session_start();
include('config.php');

try {
    $pdo = new PDO(
        "mysql:host=".$DB_HOST.";dbname=".$DB_NAME.";charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (Exception $e) {
    die("数据库连接失败");
}

$msg = '';

// 注册逻辑
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    $user = trim($_POST['username'] ?? '');
    $pwd  = trim($_POST['password'] ?? '');

    if (strlen($user) < 3) {
        $msg = "账号至少3位";
    } elseif (strlen($pwd) < 6) {
        $msg = "密码至少6位";
    } else {
        // 检查账号是否已存在
        $stmt = $pdo->prepare("SELECT id FROM lunan_user WHERE username = ?");
        $stmt->execute([$user]);
        if ($stmt->fetch()) {
            $msg = "账号已存在";
        } else {
            $hash = password_hash($pwd, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO lunan_user (username, password) VALUES (?, ?)');
            $stmt->execute([$user, $hash]);
            $msg = "注册成功！<a href='login.php' style='color:#667eea'>去登录</a>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>注册 - 路南短链</title>
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/mdui@1.0.0/dist/css/mdui.min.css">
    <style>
        body{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:20px;
            background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);
        }
        .card-box{
            width:100%;
            max-width:380px;
            background:#fff;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.15);
            overflow:hidden;
        }
        .card-header{
            padding:26px 30px 10px;
            text-align:center;
        }
        .card-header h2{
            margin:0;
            font-size:22px;
            color:#333;
        }
        .form-wrap{
            padding:30px;
        }
        .form-item{
            margin-bottom:20px;
        }
        .btn-submit{
            width:100%;
            border-radius:12px;
            height:46px;
            font-weight:bold;
            background:linear-gradient(135deg,#667eea,#764ba2);
            color:#fff !important;
        }
        .msg{
            background:#f0f9ff;
            color:#0284c7;
            padding:10px 14px;
            border-radius:8px;
            margin-bottom:16px;
            font-size:14px;
        }
        .to-login{
            text-align:center;
            margin-top:16px;
            font-size:14px;
            color:#666;
        }
        .to-login a{
            color:#667eea;
            text-decoration:none;
            font-weight:bold;
        }
    </style>
</head>
<body class="mdui-theme-accent-pink">

<div class="card-box">
    <div class="card-header">
        <h2>账号注册</h2>
    </div>

    <div class="form-wrap">
        <?php if($msg):?>
        <div class="msg"><?=$msg?></div>
        <?php endif;?>

        <form method="post">
            <input type="hidden" name="action" value="register">
            <div class="form-item">
                <div class="mdui-textfield mdui-textfield-floating-label" style="width:100%">
                    <label class="mdui-textfield-label">账号（至少3位）</label>
                    <input class="mdui-textfield-input" type="text" name="username" required value="<?=htmlspecialchars($_POST['username'] ?? '')?>">
                </div>
            </div>
            <div class="form-item">
                <div class="mdui-textfield mdui-textfield-floating-label" style="width:100%">
                    <label class="mdui-textfield-label">密码（至少6位）</label>
                    <input class="mdui-textfield-input" type="password" name="password" required>
                </div>
            </div>
            <button class="mdui-btn btn-submit mdui-ripple">注册</button>
        </form>

        <div class="to-login">
            已有账号？<a href="login.php">立即登录</a>
        </div>
    </div>
</div>

<script src="//cdn.jsdelivr.net/npm/mdui@1.0.0/dist/js/mdui.min.js"></script>
</body>
</html>
