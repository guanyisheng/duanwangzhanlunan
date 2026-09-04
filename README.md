# DWZ - 轻量级短网址生成系统

基于 PHP + MySQL 的短链接生成与跳转系统，界面简洁，部署方便，适合个人搭建自用短链服务。

## 核心特性

- 长网址一键缩短，生成易传播的短链接
- 短链接自动跳转，支持倒计时跳转页或 301 直接跳转
- 基础用户体系（注册/登录），需登录后才能创建短链
- 可选图形验证码，防止恶意批量生成
- 支持 Apache `.htaccess` 伪静态

## 环境要求

- PHP 7.4+（需 PDO、GD 扩展）
- MySQL 5.7+ / MariaDB 10.3+
- Apache（推荐，已内置 `.htaccess`）或 Nginx

## 快速部署

### 1. 克隆仓库

```bash
git clone https://github.com/guanyisheng/duanwangzhanlunan.git
cd duanwangzhanlunan
```

### 2. 配置数据库

```bash
cp config.example.php config.php
# 编辑 config.php，填写数据库连接信息
mysql -u root -p < database/schema.sql
```

### 3. 注册账号

浏览器访问 `zc.php` 注册第一个账号，然后登录 `login.php` 即可生成短链。

### 4. 访问系统

- `index.php` — 短链生成（需登录）
- `?c=短码` — 短链跳转（如 `https://your-domain.com/AbCd12`）

## 目录结构

```
├── index.php          # 首页 + 短链跳转入口
├── submit.php         # 生成短链接口
├── login.php          # 登录
├── zc.php             # 注册
├── jump.php           # 倒计时跳转页
├── vcode.php          # 验证码（可选）
├── function.php       # 公共函数
├── config.example.php # 配置模板
├── database/schema.sql
└── .htaccess          # Apache 伪静态
```

## 配置说明

| 配置项 | 说明 |
|--------|------|
| `$JUMP_TIME` | 跳转倒计时秒数，`0` 为直接 301 跳转 |
| `$URL_SHORTENER_LENGHT` | 短码长度 |
| `$IMAGE_VERIFICATION` | 是否开启图形验证码 |
| `$REWRITE` | 是否启用伪静态（配合 `.htaccess`） |

## 注意事项

- 请勿用于违法违规网址缩短
- `config.php` 含数据库密码，勿提交到公开仓库
- 生产环境请使用 HTTPS

## 开源协议

MIT License，详见 [LICENSE](LICENSE)。
