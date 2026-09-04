<?php
session_start();
include 'config.php';
include 'function.php';

if (isset($_SESSION['lunan_admin_login'])) {
    header('Location: index.php');
    exit;
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $msg = '请输入账号和密码';
    } else {
        try {
            $pdo = pdoConnect();
            $stmt = $pdo->prepare('SELECT id, username, password FROM lunan_user WHERE username = ? LIMIT 1');
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['lunan_admin_login'] = $user['username'];
                header('Location: index.php');
                exit;
            }

            $msg = '账号或密码错误';
        } catch (Exception $e) {
            $msg = '数据库连接失败，请检查 config.php';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登录 - 路南短链</title>
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/mdui@1.0.0/dist/css/mdui.min.css">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-box {
            width: 100%;
            max-width: 380px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }
        .card-header {
            padding: 26px 30px 10px;
            text-align: center;
        }
        .card-header h2 {
            margin: 0;
            font-size: 22px;
            color: #333;
        }
        .form-wrap { padding: 30px; }
        .form-item { margin-bottom: 20px; }
        .btn-submit {
            width: 100%;
            border-radius: 12px;
            height: 46px;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff !important;
        }
        .msg {
            background: #fef2f2;
            color: #dc2626;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        .to-register {
            text-align: center;
            margin-top: 16px;
            font-size: 14px;
            color: #666;
        }
        .to-register a {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body class="mdui-theme-accent-pink">
<div class="card-box">
    <div class="card-header"><h2>账号登录</h2></div>
    <div class="form-wrap">
        <?php if ($msg): ?><div class="msg"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
        <form method="post">
            <div class="form-item">
                <div class="mdui-textfield mdui-textfield-floating-label" style="width:100%">
                    <label class="mdui-textfield-label">账号</label>
                    <input class="mdui-textfield-input" type="text" name="username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                </div>
            </div>
            <div class="form-item">
                <div class="mdui-textfield mdui-textfield-floating-label" style="width:100%">
                    <label class="mdui-textfield-label">密码</label>
                    <input class="mdui-textfield-input" type="password" name="password" required>
                </div>
            </div>
            <button class="mdui-btn btn-submit mdui-ripple">登录</button>
        </form>
        <div class="to-register">没有账号？<a href="zc.php">立即注册</a></div>
    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/mdui@1.0.0/dist/js/mdui.min.js"></script>
</body>
</html>
