# XZ·OS 千禧年个人主页（PHP 版）

一个 Win98 / QQ 空间 / 千禧年风格的个人主页，已拆分为 **PHP + HTML + CSS + JS**，可直接部署到 Ubuntu + Nginx 服务器。

- GitHub：<https://github.com/1522463898/xz-y2k-home>
- 静态前端预览（GitHub Pages）：<https://1522463898.github.io/xz-y2k-home/>
- 入口：`index.php`
- 配置：`inc/config.php`（改名字、QQ、邮箱、网站、友链都改这里）
- 样式：`assets/css/style.css`
- 脚本：`assets/js/main.js`
- 访客计数器：`inc/counter.php` + `data/counter.json`（无需数据库）

## 环境要求

- PHP **8.0+**（推荐 8.1 / 8.2 / 8.3）
- Nginx（或 Apache）
- 不需要 MySQL、不需要 Composer、不需要 Node

## 本地预览

在项目目录执行：

```bash
php -S 127.0.0.1:8000
```

然后打开 <http://127.0.0.1:8000/>。

## GitHub Pages 静态前端

`docs/` 是单文件静态前端，已配置为 GitHub Pages 发布目录，访问地址：

<https://1522463898.github.io/xz-y2k-home/>

它只包含 HTML/CSS/JS 和图片，不运行 PHP；访客计数器会走浏览器 `localStorage`。需要 PHP 计数器、服务端部署时，用根目录的 `index.php` + `inc/`。

## Ubuntu 部署（Nginx + PHP-FPM）

### 1. 安装环境

```bash
sudo apt update
sudo apt install -y nginx php-fpm php-mbstring
php -v
```

记下 PHP 版本，并确认 FPM socket 的实际路径：

```bash
ls /run/php/
# 常见：/run/php/php8.3-fpm.sock、/run/php/php8.2-fpm.sock
```

### 2. 上传站点

在本地电脑执行（把 `你的服务器IP` 换成实际地址）：

```bash
scp -r xz-y2k-home 你的用户名@你的服务器IP:/tmp/
```

登录服务器后：

```bash
sudo mkdir -p /var/www
sudo mv /tmp/xz-y2k-home /var/www/
sudo chown -R www-data:www-data /var/www/xz-y2k-home
sudo find /var/www/xz-y2k-home -type d -exec chmod 755 {} \;
sudo find /var/www/xz-y2k-home -type f -exec chmod 644 {} \;
sudo chmod 775 /var/www/xz-y2k-home/data
```

计数器需要 PHP 能写 `data/`，所以 `data/` 归属 `www-data` 且权限为 `775`。如果服务器开启了 `umask 022`，这样已经够用。

### 3. 配置 Nginx

复制示例并编辑：

```bash
sudo cp /var/www/xz-y2k-home/nginx.conf.example /etc/nginx/sites-available/xz-y2k-home
sudo nano /etc/nginx/sites-available/xz-y2k-home
```

至少改三处：

1. `server_name` 改成你的域名（没有域名就写服务器 IP）；
2. `root` 保持 `/var/www/xz-y2k-home`；
3. `fastcgi_pass` 改成上一步 `ls /run/php/` 看到的 socket，例如 `unix:/run/php/php8.3-fpm.sock;`。

启用站点并重载：

```bash
sudo ln -s /etc/nginx/sites-available/xz-y2k-home /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

浏览器访问 `http://你的域名或IP/` 即可。

### 4. HTTPS（可选，推荐）

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d 你的域名
```

### 5. 常见问题

- **502 Bad Gateway**：`fastcgi_pass` 的 socket 路径和实际 PHP-FPM 版本不一致。用 `ls /run/php/` 核对。
- **白屏 / 500**：看 `/var/log/nginx/error.log` 和 `/var/log/php*-fpm.log`；确认 PHP 版本 ≥ 8.0。
- **计数器不动**：`data/` 不可写。执行 `sudo chown -R www-data:www-data /var/www/xz-y2k-home/data && sudo chmod 775 /var/www/xz-y2k-home/data`。
- **计数器降级**：页面底部状态栏显示「本地计数」时，说明 PHP 写文件失败，前端会自动退回 localStorage，不影响浏览。
- **修改个人信息**：只改 `inc/config.php`，不要改 `index.php` 里的模板逻辑。

## 目录结构

```text
xz-y2k-home/
├── index.php              # 页面入口（PHP 模板）
├── inc/
│   ├── config.php         # 站点信息 / 导航 / 网站列表 / 友链
│   ├── helpers.php        # e() 转义、计数器数字拆分
│   └── counter.php        # 文件锁访客计数器
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── img/               # QQ 头像与千禧年 GIF
├── docs/                  # GitHub Pages 静态前端
│   ├── index.html
│   └── assets/
├── data/                  # 计数器数据（需可写）
│   ├── .htaccess          # Apache 下禁止直接访问
│   └── counter.json       # 首次访问自动生成
├── nginx.conf.example
├── LICENSE
└── README.md
```

## 数据与隐私

- 留言、点赞、投票、换肤、特效偏好保存在浏览器 `localStorage`，不上传服务器。
- 只有访客总数 / 今日访问 / 在线人数写入 `data/counter.json`，不含 IP、Cookie 或个人信息。
- `data/` 已通过 Nginx 配置和 `.htaccess` 禁止外部直接访问。
- 页脚默认显示「个人非经营性站点」。有备案号就在 `inc/config.php` 的 `$SITE['icp']` 里填写，会自动替换。

## 自定义速查

| 想改什么 | 改哪里 |
| --- | --- |
| 昵称、QQ、邮箱、坐标、格言 | `inc/config.php` 的 `$SITE` |
| 备案号 | `inc/config.php` 的 `$SITE['icp']`（留空则不显示） |
| 顶部导航 | `inc/config.php` 的 `$NAV` |
| 左栏「热门网站」 | `inc/config.php` 的 `$HOT_LINKS` |
| 「我的网站」表格 | `inc/config.php` 的 `$SITES` |
| 友情链接 | `inc/config.php` 的 `$FRIEND` |
| 颜色、字体、窗口样式 | `assets/css/style.css` |
| 日历、日记、留言、投票、音乐 | `assets/js/main.js` |
| 日记正文 / 留言种子 | `index.php`、`assets/js/main.js` |

## 许可

代码以 MIT License 开源，见 `LICENSE`。

`assets/img` 与 `docs/assets` 中的千禧年 GIF 来自参考项目，仅作个人主页装饰使用，不在 MIT 授权范围内。
