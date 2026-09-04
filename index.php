<?php
session_start();

// 加载配置
include('config.php');
include('function.php');
error_reporting(0);

// 标准数据库连接（读取 config 常量）
try {
    $pdo = new PDO(
        "mysql:host=".$DB_HOST.";dbname=".$DB_NAME.";charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $databaseQuery = databaseQuery($pdo, "code", str_replace("/", "", $_GET['c']));
} 
catch (Exception $e) {
    ?>
    <!DOCTYPE html>
    <head>
        <meta charset="UTF-8">
        <title>出错</title>
        <style>body{background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;text-align:center;padding-top:60px;}</style>
    </head>
    <body><h1>数据库连接错误</h1></body>
    <?
    exit();
}

if ($databaseQuery['num'] != 0) {
    if ($JUMP_TIME > 0) {
        include('jump.php');
        exit();
    } else {
        header('HTTP/1.1 301 Moved Permanently');
        header('Location: '.$databaseQuery['result'][0]['url']);
        exit();
    }
}

if (!isset($_SESSION['lunan_admin_login'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>路南短链生成器</title>
    <link rel="stylesheet" href="//static.llilii.cn/css/other/background.css">
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/mdui@1.0.0/dist/css/mdui.min.css">
    <script src="https://static.llilii.cn/libs/jquery/3.5.1/jquery.min.js"></script>
    <style>
        body{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:20px;
            background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);
        }
        .container{
            max-width:380px;
            width:100%;
        }
        .card{
            background:#fff;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.15);
            overflow:hidden;
        }
        .logo-bar{
            height:130px;
            background:linear-gradient(135deg,#667eea,#764ba2);
            display:flex;
            align-items:center;
            justify-content:center;
        }
        .logo{
            height:70px;
            border-radius:10px;
            box-shadow:0 6px 12px rgba(0,0,0,0.2);
        }
        .title{
            text-align:center;
            padding:24px 16px 8px;
        }
        .title h1{
            font-size:24px;
            font-weight:bold;
            margin:0;
            color:#222;
        }
        .title p{
            color:#888;
            margin-top:6px;
            font-size:14px;
        }
        .form-body{
            padding:0 30px 26px;
        }
        .btn-submit{
            width:100%;
            border-radius:12px;
            height:46px;
            font-weight:bold;
            background:linear-gradient(135deg,#667eea,#764ba2);
            color:#fff !important;
        }
        .logout{
            position:fixed;
            top:20px;
            right:20px;
            background:rgba(255,255,255,0.9);
            backdrop-filter:blur(6px);
            border-radius:20px;
            padding:0 16px;
            height:36px;
            font-size:13px;
            font-weight:bold;
            color:#667eea;
        }
        footer{
            text-align:center;
            margin-top:24px;
            color:rgba(255,255,255,0.8);
            font-size:13px;
        }
        footer a{
            color:#fff;
        }
    </style>
</head>

<body class="mdui-theme-accent-pink">

<button class="mdui-btn logout mdui-ripple" onclick="logout()">退出登录</button>

<div class="container">
    <div class="card">
        <div class="logo-bar">
            <img src="https://lunanwordpress-1301153132.cos.ap-chengdu.myqcloud.com/%E5%85%BD%E8%AE%BE/logo.png" class="logo">
        </div>
        <div class="title">
            <h1>路南短链生成器</h1>
            <p>一键生成简洁好用的短链接</p>
        </div>
        <div class="form-body">
            <div class="mdui-textfield mdui-textfield-floating-label" style="width:100%;margin-bottom:24px">
                <label class="mdui-textfield-label">输入需要缩短的网址</label>
                <input class="mdui-textfield-input" id="url" type="text" autocomplete="off">
            </div>
            <button class="mdui-btn btn-submit mdui-ripple" id="submitbtn" onclick="submit()">生成短链</button>
        </div>
    </div>

    <footer>
        &copy; 2026 <a href="https://www.lunan.cloud" target="_blank">Lunan cloud</a>
    </footer>
</div>

<script src="//cdn.jsdelivr.net/npm/mdui@1.0.0/dist/js/mdui.min.js"></script>
<script>
function submit(){
    $("#submitbtn").attr("disabled",true);
    let url = $("#url").val();
    <?php if($IMAGE_VERIFICATION): ?>
    imageVerification(ans=>{request(url,ans)});
    <?php else: ?>
    request(url,'0000');
    <?php endif; ?>
}

function imageVerification(callback){
    mdui.dialog({
        title:'请输入验证码',
        content:`<center>
            <div class="mdui-row">
                <div class="mdui-col-xs-9">
                    <div class="mdui-textfield">
                        <input class="mdui-textfield-input" id="answer" placeholder="验证码">
                    </div>
                </div>
                <div class="mdui-col-xs-3">
                    <img src="./vcode.php" style="position:relative;top:16px">
                </div>
            </div>
        </center>`,
        buttons:[
            {text:'取消'},
            {text:'确认',onClick:()=>callback(document.getElementById('answer').value)}
        ]
    })
}

function request(url,code){
    $.post('./submit.php',{url,code},data=>{
        data = JSON.parse(data);
        if(data.code == 1){
            mdui.alert(`短链：<a href="${data.result}" target="_blank">${data.result}</a>`,'生成成功');
            $("#url").val('');
        }else{
            mdui.snackbar({message:data.msg,position:'right-top'});
        }
        $("#submitbtn").attr("disabled",false);
    }).fail(()=>{
        mdui.snackbar({message:'请求失败',position:'right-top'});
        $("#submitbtn").attr("disabled",false);
    })
}

function logout(){
    if(confirm('确定退出？')) location.href='?logout=1';
}
</script>

<div id="background">
    <div class="bg-image" style="background:url(//static.llilii.cn/images/kagamine/32639516_p2.jpg) no-repeat center center; background-size:cover;"></div>
</div>

</body>
</html>

<?php
if (@$_GET['logout']) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>