<?php
$targetUrl = $databaseQuery['result'][0]['url'];
$seconds = (int) $JUMP_TIME;
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($TITLE) ?></title>
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            text-align: center;
            padding: 24px;
        }
        .card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 32px 24px;
            max-width: 420px;
            width: 100%;
        }
        .countdown { font-size: 48px; font-weight: 700; margin: 16px 0; }
        a { color: #fff; }
    </style>
</head>
<body>
<div class="card">
    <h1><?= htmlspecialchars($TITLE) ?></h1>
    <p>页面将在 <span class="countdown" id="countdown"><?= $seconds ?></span> 秒后跳转</p>
    <p><a href="<?= htmlspecialchars($targetUrl) ?>">立即跳转</a></p>
</div>
<script>
const target = <?= json_encode($targetUrl, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
let left = <?= $seconds ?>;
const el = document.getElementById('countdown');
const timer = setInterval(() => {
    left -= 1;
    el.textContent = left;
    if (left <= 0) {
        clearInterval(timer);
        window.location.href = target;
    }
}, 1000);
</script>
</body>
</html>
