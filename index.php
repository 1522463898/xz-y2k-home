<?php
declare(strict_types=1);

require __DIR__ . '/inc/config.php';
require __DIR__ . '/inc/helpers.php';
require __DIR__ . '/inc/counter.php';

$counterOk = false;
$counter = xz_counter($counterOk);

$siteDays = max(1, (int) floor((time() - strtotime('2003-06-01')) / 86400));
$todayText = date('Y年n月j日') . ' 星期' . ['日', '一', '二', '三', '四', '五', '六'][(int) date('w')];
$weekendText = (function (): string {
    $w = (int) date('w');
    return ($w === 0 || $w === 6) ? '周末快乐！' : (6 - $w) . ' 天';
})();
$counterDigits = str_pad((string) $counter['total'], 7, '0', STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>★<?= e($SITE['name']) ?> 的个人主页★ ~欢迎光临哦~</title>
<meta name="description" content="<?= e($SITE['name']) ?>（<?= e($SITE['shortName']) ?>）的千禧年风格个人主页：Minecraft 建筑、Vibe Coding、全栈开发与网站作品。">
<meta name="author" content="<?= e($SITE['name']) ?>">
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' fill='%23001040'/%3E%3Crect x='2' y='2' width='60' height='60' fill='none' stroke='%2335d6ff' stroke-width='3'/%3E%3Ctext x='32' y='44' font-family='Arial' font-size='26' font-weight='700' fill='%23ffe066' text-anchor='middle'%3EXZ%3C/text%3E%3C/svg%3E">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body id="top" class="theme-ice" data-counter="<?= $counterOk ? 'server' : 'local' ?>">

<canvas id="fx" aria-hidden="true"></canvas>

<div id="deco" aria-hidden="true">
  <img class="f1" src="assets/img/float_music.gif" alt="">
  <img class="f2" src="assets/img/float_butterfly.gif" alt="">
  <img class="f3" src="assets/img/float_star.gif" alt="">
</div>
<img id="pendant" src="assets/img/pend_heart.gif" alt="" aria-hidden="true">

<div class="page-shell">

  <!-- ===== 假装是 IE6 ===== -->
  <div class="ie-menubar" aria-hidden="true">
    <span>文件(F)</span><span>编辑(E)</span><span>查看(V)</span><span>收藏(A)</span><span>工具(T)</span><span>帮助(H)</span>
  </div>
  <div class="ie-toolbar" aria-hidden="true">
    <span class="tb-btn">←</span><span class="tb-btn">→</span><span class="tb-btn">⟳</span><span class="tb-btn">🏠</span>
    <span class="tb-sep"></span>
    <div class="addr-row">
      <span class="addr-label">地址(D)</span>
      <span class="addr-box"><span class="ie-e">e</span>http://<?= e($_SERVER['HTTP_HOST'] ?? 'www.xiaozhouweb.com') ?>/</span>
      <span class="tb-btn tb-go">转到</span>
    </div>
  </div>

  <!-- ===== 顶部 Banner ===== -->
  <div class="site-banner">
    <div class="banner-inner">
      <div>
        <div class="site-title">❄ <?= e($SITE['title']) ?> ❄</div>
        <div class="banner-tagline">
          ~ 个人主页 HomePage since <?= (int) $SITE['sinceYear'] ?> · 用 FrontPage 2003 + 记事本 精心制作 ~
          <span class="ver-badge">2026 千禧重制版</span>
        </div>
      </div>
      <div class="banner-card">
        <div class="bc-title">📧 联系站长</div>
        <div>QQ：<b><?= e($SITE['qq']) ?></b>　群：<b><?= e($SITE['qqGroup']) ?></b></div>
        <div>邮箱：<a href="mailto:<?= e($SITE['email']) ?>"><?= e($SITE['email']) ?></a></div>
        <div class="bc-tip">♪ 加我时请注明：来自个人主页</div>
      </div>
    </div>

    <div class="marquee">
      <div class="marquee-track">
        <div class="mq-group">
          <span>★ 欢迎光临 <?= e($SITE['title']) ?> ★</span>
          <span class="hl">🎉 本站千禧年风格重制完成，Win98 窗口回来了！</span>
          <span class="gr">🧱 MC 建筑工具箱 2.0 已上线</span>
          <span class="bl">🔗 长期交换友情链接，来信必回</span>
          <span>💾 计数器 / 留言 / 投票均为本地存储</span>
          <span class="hl">📢 最佳浏览分辨率 1024×768</span>
          <span>♪ 千千静听 8-bit 试听已开播</span>
          <span class="gr">🧨 本站苦力怕君已实名上网，请勿投喂 TNT</span>
        </div>
        <div class="mq-group" aria-hidden="true">
          <span>★ 欢迎光临 <?= e($SITE['title']) ?> ★</span>
          <span class="hl">🎉 本站千禧年风格重制完成，Win98 窗口回来了！</span>
          <span class="gr">🧱 MC 建筑工具箱 2.0 已上线</span>
          <span class="bl">🔗 长期交换友情链接，来信必回</span>
          <span>💾 计数器 / 留言 / 投票均为本地存储</span>
          <span class="hl">📢 最佳浏览分辨率 1024×768</span>
          <span>♪ 千千静听 8-bit 试听已开播</span>
          <span class="gr">🧨 本站苦力怕君已实名上网，请勿投喂 TNT</span>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== 导航 ===== -->
  <nav class="site-nav">
<?php foreach ($NAV as $item): ?>
    <a href="<?= e($item['href']) ?>"<?= $item['current'] ? ' class="cur"' : '' ?><?= str_starts_with($item['href'], 'http') ? ' target="_blank" rel="noopener"' : '' ?>><?= e($item['label']) ?><?php if ($item['tag'] !== ''): ?><span class="nav-new"><?= e($item['tag']) ?></span><?php endif; ?></a>
<?php endforeach; ?>
  </nav>

  <div class="sys-strip">
    <span><span class="dot"></span>系统运行正常 · 站长在线</span>
    <span>🗄 访客计数：<span class="sys-badge"><?= $counterOk ? '⚙ PHP 服务端' : '💾 本地模式' ?></span> · 留言/投票保存在浏览器</span>
  </div>

  <!-- ===== 三栏 ===== -->
  <div class="main-grid">

    <!-- ================= 左栏 ================= -->
    <aside class="left-col">

      <div class="win98">
        <div class="win-title">
          <span class="wt-name"><span class="wt-icon">👤</span>个人资料</span>
          <span class="wt-btns"><span class="wt-btn">_</span><span class="wt-btn">▢</span><span class="wt-btn x">×</span></span>
        </div>
        <div class="win-body" style="padding:6px;">
          <div class="avatar-box">
            <div class="avatar-frame">
              <img src="assets/img/qq-avatar.jpg" alt="<?= e($SITE['name']) ?> 的 QQ 头像">
              <span class="spark sp1">✦</span>
              <span class="spark sp2">✦</span>
              <span class="online-pill">在线</span>
            </div>
            <div class="nickname"><?= e($SITE['nickname']) ?></div>
            <div class="nick-sub"><?= e($SITE['role']) ?> · <?= e($SITE['locationShort']) ?></div>
          </div>

          <div class="signature">
            在自己的世界里，写喜欢的代码，盖喜欢的房子。<br>
            欢迎光临，随便逛逛 ♡
          </div>

          <table class="info-tbl">
            <tr><td>昵称</td><td><?= e($SITE['nickname']) ?></td></tr>
            <tr><td>身份</td><td>站长 / <?= e($SITE['role']) ?></td></tr>
            <tr><td>坐标</td><td><?= e($SITE['location']) ?></td></tr>
            <tr><td>爱好</td><td><?= e($SITE['hobby']) ?></td></tr>
            <tr><td>本命</td><td>草方块 ▩</td></tr>
            <tr><td>格言</td><td><span class="rainbow-text" style="background:linear-gradient(90deg,#c00,#f80,#ed0,#0a0,#08f,#60c,#c00);background-size:200% 100%;-webkit-background-clip:text;background-clip:text;color:transparent;font-weight:bold;"><?= e($SITE['motto']) ?></span></td></tr>
            <tr><td>邮箱</td><td><a href="mailto:<?= e($SITE['email']) ?>"><?= e($SITE['email']) ?></a></td></tr>
            <tr><td>QQ群</td><td><a href="<?= e($SITE['qqGroupUrl']) ?>" target="_blank" rel="noopener"><?= e($SITE['qqGroup']) ?></a></td></tr>
          </table>

          <div class="counter-wrap">
            <div class="counter-label">★ 您是第 ★</div>
            <div class="counter-digits" id="counterDigits">
<?php foreach (counter_digits($counterDigits) as $digit): ?>
              <span class="digit"><?= e($digit) ?></span>
<?php endforeach; ?>
            </div>
            <div class="counter-label">★ 位访客 ★</div>
            <div class="counter-today">今日访问 <b id="todayCount"><?= (int) $counter['today'] ?></b> 人 · 当前在线 <b id="onlineNum"><?= (int) $counter['online'] ?></b> 人</div>
          </div>

          <div class="online-box">🟢 站点状态：<b>正常营业中</b> · 欢迎踩踩</div>
        </div>
      </div>

      <div class="win98">
        <div class="win-title">
          <span class="wt-name"><span class="wt-icon">🚩</span>热门网站导航</span>
          <span class="wt-btns"><span class="wt-btn">_</span><span class="wt-btn">▢</span><span class="wt-btn x">×</span></span>
        </div>
        <div class="win-body flush">
          <ul class="side-list">
<?php foreach ($HOT_LINKS as $link): ?>
            <li><a href="<?= e($link['url']) ?>" target="_blank" rel="noopener"><?= e($link['label']) ?><?php if ($link['tag'] !== ''): ?><span class="<?= e($link['tagClass']) ?>"><?= e($link['tag']) ?></span><?php endif; ?></a></li>
<?php endforeach; ?>
          </ul>
        </div>
      </div>

      <div class="win98" id="links">
        <div class="win-title">
          <span class="wt-name"><span class="wt-icon">💞</span>友情链接 · 互踩</span>
          <span class="wt-btns"><span class="wt-btn">_</span><span class="wt-btn">▢</span><span class="wt-btn x">×</span></span>
        </div>
        <div class="win-body" style="padding:6px;">
          <div class="blogroll-card">
            <div class="blogroll-avatar"><?= e($FRIEND['avatar']) ?></div>
            <div class="blogroll-info">
              <div class="blogroll-name"><a href="<?= e($FRIEND['url']) ?>" target="_blank" rel="noopener" style="background:linear-gradient(90deg,#ff0066,#ff9900,#0099ff,#9900ff);background-size:200% 100%;-webkit-background-clip:text;background-clip:text;color:transparent;text-decoration:none;font-weight:bold;"><?= e($FRIEND['name']) ?></a></div>
              <div class="blogroll-slogan"><?= e($FRIEND['slogan']) ?></div>
              <div class="blogroll-actions">
                <button class="press-btn" id="brPress" type="button">踩一下 💗</button>
                <span class="br-hits">已踩 <b id="brHits"><?= (int) $FRIEND['hits'] ?></b> 次</span>
              </div>
            </div>
          </div>
          <div style="font-size:10px;color:#666;line-height:1.7;">
            🔔 本站长期交换友链，要求：能打开、有内容、不挂马。<br>
            申请请 <a href="mailto:<?= e($SITE['email']) ?>?subject=<?= e(rawurlencode('申请友情链接')) ?>">写信给站长</a> ♡
          </div>
        </div>
      </div>

    </aside>

    <!-- ================= 中栏 ================= -->
    <main class="center-col">

      <div class="win98" id="home">
        <div class="win-title">
          <span class="wt-name"><span class="wt-icon">🏡</span>首页 · 欢迎光临寒舍</span>
          <span class="wt-btns"><span class="wt-btn">_</span><span class="wt-btn">▢</span><span class="wt-btn x">×</span></span>
        </div>
        <div class="win-body" style="padding:6px;">

          <div class="hero-postcard">
            <div class="hero-title">❀ 歡迎光臨 <?= e($SITE['name']) ?> 的個人主頁 ❀</div>
            <div class="hero-sub">
              📅 今天是 <b id="todayStr"><?= e($todayText) ?></b>
              　🌤 济南 · 晴
              　🎮 距离周末 <b id="weekendText"><?= e($weekendText) ?></b>
            </div>
            <div class="hero-tags">
              <span># 全栈开发</span><span># Minecraft</span><span># Vibe Coding</span><span># FPS 玩家</span><span># 开源折腾</span>
            </div>
          </div>

          <div class="typing-line" id="typingLine"><span class="cursor"></span></div>

          <div class="notice">
            <div class="notice-title">📌 站长公告</div>
            <ul>
              <li><b>2026-12-03</b>：本站千禧年风格重制完成，Win98 窗口 + LED 计数器 + 像素宠物全部回归！</li>
              <li><b>2026-12-01</b>：MC 建筑工具箱 2.0 上线 —— 格式互转 / 音乐制作 / 像素画，欢迎试用。</li>
              <li><b>长期</b>：交换友情链接 ing，来信必回；QQ 群 <b><?= e($SITE['qqGroup']) ?></b> 欢迎来玩。</li>
            </ul>
          </div>

          <div class="stats-row">
            <div class="stat"><span class="num" id="siteDays"><?= (int) $siteDays ?></span><span class="lbl">小窝开张天数</span></div>
            <div class="stat"><span class="num">3</span><span class="lbl">上线网站</span></div>
            <div class="stat"><span class="num">6</span><span class="lbl">开源仓库</span></div>
            <div class="stat"><span class="num" id="onlineNum2"><?= (int) $counter['online'] ?></span><span class="lbl">此刻在线</span></div>
          </div>

          <div style="font-size:12px;color:#444;line-height:1.9;">
            💡 <b>小提示：</b>右下角的 <b>🎨换肤</b> 可以切换冰蓝 / 樱粉 / 紫夜 / 草方块四套皮肤；
            <b>✨特效</b> 能切换星尘、飘雪、樱花和像素方块。留言和投票都会存在你自己的浏览器里。
          </div>

        </div>
      </div>

      <div class="bling-divider"></div>

      <div class="win98" id="about">
        <div class="win-title">
          <span class="wt-name"><span class="wt-icon">👨‍💻</span>关于我 · 我是谁？</span>
          <span class="wt-btns"><span class="wt-btn">_</span><span class="wt-btn">▢</span><span class="wt-btn x">×</span></span>
        </div>
        <div class="win-body">
          <p class="about-lead">
            你好！我是 <b><?= e($SITE['name']) ?></b> 的站长，叫我 <b><?= e($SITE['shortName']) ?></b> 就行。一名热爱
            <span class="hl-pink">MC</span> 与 <span class="hl-blue">Vibe Coding</span> 的全栈开发者。
          </p>
          <p style="margin:0 0 7px;font-size:13px;line-height:1.9;color:#333;">
            白天写 PHP / JavaScript，晚上在方块世界里盖房子；偶尔打两把 FPS，偶尔折腾服务器。
            相信「先跑起来，再优化」，也相信每个像素都值得被认真对待。硬盘里一半是代码，一半是建筑存档。
          </p>

          <div class="about-cols">
            <div>
              <div style="font-weight:bold;color:#000080;font-size:12px;margin-bottom:3px;">📊 技能点（自评，仅供参考）</div>

              <div class="skill-row">
                <div class="skill-label"><span>HTML / CSS</span><b>92%</b></div>
                <div class="skill-track"><div class="skill-fill" data-w="92"></div></div>
              </div>
              <div class="skill-row">
                <div class="skill-label"><span>JavaScript</span><b>88%</b></div>
                <div class="skill-track"><div class="skill-fill" data-w="88"></div></div>
              </div>
              <div class="skill-row">
                <div class="skill-label"><span>PHP</span><b>85%</b></div>
                <div class="skill-track"><div class="skill-fill pink" data-w="85"></div></div>
              </div>
              <div class="skill-row">
                <div class="skill-label"><span>MySQL</span><b>80%</b></div>
                <div class="skill-track"><div class="skill-fill pink" data-w="80"></div></div>
              </div>
              <div class="skill-row">
                <div class="skill-label"><span>Linux 运维</span><b>75%</b></div>
                <div class="skill-track"><div class="skill-fill green" data-w="75"></div></div>
              </div>
              <div class="skill-row">
                <div class="skill-label"><span>Minecraft 建筑</span><b>95%</b></div>
                <div class="skill-track"><div class="skill-fill green" data-w="95"></div></div>
              </div>
              <div class="skill-row">
                <div class="skill-label"><span>Vibe Coding</span><b>100%</b></div>
                <div class="skill-track"><div class="skill-fill" data-w="100"></div></div>
              </div>
            </div>

            <div class="gear-box">
              <h4>💾 我的装备栏</h4>
              <table>
                <tr><td>系统</td><td>Windows 11 / Ubuntu 26.04</td></tr>
                <tr><td>开发</td><td>VS Code + Vibe Coding</td></tr>
                <tr><td>服务</td><td>Nginx + PHP 8.2 + MySQL</td></tr>
                <tr><td>托管</td><td>GitHub @1522463898</td></tr>
                <tr><td>浏览器</td><td>Chrome（偶尔怀念 IE6）</td></tr>
              </table>
              <div class="mini-note">※ 以上配置真实有效，可接受建筑存档交换。</div>
            </div>
          </div>
        </div>
      </div>

      <div class="bling-divider"></div>

      <div class="win98" id="sites">
        <div class="win-title">
          <span class="wt-name"><span class="wt-icon">🧱</span>我的网站 · 作品展示</span>
          <span class="wt-btns"><span class="wt-btn">_</span><span class="wt-btn">▢</span><span class="wt-btn x">×</span></span>
        </div>
        <div class="win-body" style="padding:6px;">
          <table class="site-tbl">
            <thead>
              <tr>
                <th class="no">#</th>
                <th>网站名称</th>
                <th>一句话简介</th>
                <th style="width:76px;">状态</th>
                <th class="act">去看看</th>
              </tr>
            </thead>
            <tbody>
<?php foreach ($SITES as $index => $site): ?>
              <tr>
                <td class="no"><?= str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT) ?></td>
                <td class="name"><a href="<?= e($site['url']) ?>" target="_blank" rel="noopener"><?= e($site['name']) ?></a></td>
                <td class="desc"><?= e($site['desc']) ?></td>
                <td><span class="status-pill <?= e($site['statusClass']) ?>"><?= e($site['status']) ?></span></td>
                <td class="act"><a class="mini-link" href="<?= e($site['url']) ?>" target="_blank" rel="noopener"><?= e($site['cta']) ?></a></td>
              </tr>
<?php endforeach; ?>
            </tbody>
          </table>
          <div class="tbl-foot">💡 更多项目持续更新中… 想看源码？去 GitHub 逛逛 →</div>
        </div>
      </div>

      <div class="bling-divider"></div>

      <div class="win98" id="diary">
        <div class="win-title">
          <span class="wt-name"><span class="wt-icon">📔</span>网络日记 · 小周的心情手记</span>
          <span class="wt-btns"><span class="wt-btn">_</span><span class="wt-btn">▢</span><span class="wt-btn x">×</span></span>
        </div>
        <div class="win-body" style="padding:6px;">
          <div class="diary-tabs">
            <button class="d-tab active" type="button" data-cat="全部">全部</button>
            <button class="d-tab" type="button" data-cat="技术">技术</button>
            <button class="d-tab" type="button" data-cat="MC">MC</button>
            <button class="d-tab" type="button" data-cat="游戏">游戏</button>
            <button class="d-tab" type="button" data-cat="生活">生活</button>
          </div>

          <div id="diaryList">
            <div class="diary-card" data-cat="技术">
              <div class="d-head">
                <span class="cat-tag 技术">技术</span>
                <span class="d-title">把个人主页做回了 2003 年的样子</span>
                <span class="d-mood">😆</span>
              </div>
              <div class="d-meta">2026-12-03<span class="sep">|</span>作者：小周<span class="sep">|</span>阅读(238)<span class="sep">|</span>评论(12)</div>
              <div class="d-body">
                折腾了一晚上：Win98 窗口、LED 计数器、还有会自己飘的星星。朋友说像他小时候上的个人主页，我说这就是目的。代码是新的，情怀是旧的。
              </div>
              <div class="d-actions">
                <button class="like-btn" type="button" data-id="d1" data-count="12">♡ 赞 <span>12</span></button>
                <a href="#guestbook">💬 去留言</a>
              </div>
            </div>

            <div class="diary-card" data-cat="MC">
              <div class="d-head">
                <span class="cat-tag MC">MC</span>
                <span class="d-title">生存服第 37 天：像素塔封顶</span>
                <span class="d-mood">🥳</span>
              </div>
              <div class="d-meta">2026-11-28<span class="sep">|</span>作者：小周<span class="sep">|</span>阅读(412)<span class="sep">|</span>评论(28)</div>
              <div class="d-body">
                在服务器里用羊毛搭了一座 64×64 的像素塔，从底下看就是一个超大苦力怕脸。下一步准备把存档丢到 MC 建筑分享站，欢迎大家来拆（不是）。
              </div>
              <div class="d-actions">
                <button class="like-btn" type="button" data-id="d2" data-count="28">♡ 赞 <span>28</span></button>
                <a href="#guestbook">💬 去留言</a>
              </div>
            </div>

            <div class="diary-card" data-cat="游戏">
              <div class="d-head">
                <span class="cat-tag 游戏">游戏</span>
                <span class="d-title">排位日记：就差那一枪</span>
                <span class="d-mood">😤</span>
              </div>
              <div class="d-meta">2026-11-20<span class="sep">|</span>作者：小周<span class="sep">|</span>阅读(356)<span class="sep">|</span>评论(19)</div>
              <div class="d-body">
                昨晚 12 点打到 1 点，最后一局 14:16 输了。队友说我枪法像洒水，我反驳说这是火力压制。今晚继续，谁也别拦我。
              </div>
              <div class="d-actions">
                <button class="like-btn" type="button" data-id="d3" data-count="9">♡ 赞 <span>9</span></button>
                <a href="#guestbook">💬 去留言</a>
              </div>
            </div>

            <div class="diary-card" data-cat="生活">
              <div class="d-head">
                <span class="cat-tag 生活">生活</span>
                <span class="d-title">给服务器搬了个新家</span>
                <span class="d-mood">😌</span>
              </div>
              <div class="d-meta">2026-11-15<span class="sep">|</span>作者：小周<span class="sep">|</span>阅读(189)<span class="sep">|</span>评论(16)</div>
              <div class="d-body">
                周末把几个站点从旧机器迁到 Ubuntu 26.04，Nginx + PHP 8.2 一把过。迁移完盯着 uptime 一路上涨，比打游戏还爽。
              </div>
              <div class="d-actions">
                <button class="like-btn" type="button" data-id="d4" data-count="16">♡ 赞 <span>16</span></button>
                <a href="#guestbook">💬 去留言</a>
              </div>
            </div>
          </div>

          <div style="margin-top:8px;text-align:right;font-size:11px;color:#888;">
            📝 日记本由站长手动更新 · 最近更新 2026-12-03
          </div>
        </div>
      </div>

      <div class="bling-divider"></div>

      <div class="win98" id="guestbook">
        <div class="win-title">
          <span class="wt-name"><span class="wt-icon">✍</span>留言板 · 大家都在说什么？<span class="gb-count" id="gbCount">3 条</span></span>
          <span class="wt-btns"><span class="wt-btn">_</span><span class="wt-btn">▢</span><span class="wt-btn x">×</span></span>
        </div>
        <div class="win-body" style="padding:7px;">
          <div id="gbList"></div>

          <div class="gb-form">
            <div class="gb-form-title">📝 我要留言：</div>
            <div class="gb-form-grid">
              <label for="gbUser">昵称：</label>
              <div>
                <input id="gbUser" type="text" maxlength="12" value="匿名网友" style="width:150px;">
                <span style="font-size:11px;color:#666;margin-left:6px;">表情：</span>
                <select id="gbFace" aria-label="选择表情">
                  <option value="😊">😊 微笑</option>
                  <option value="😂">😂 大笑</option>
                  <option value="😭">😭 哭泣</option>
                  <option value="💕">💕 爱心</option>
                  <option value="🌹">🌹 玫瑰</option>
                  <option value="🐱">🐱 猫咪</option>
                  <option value="🧱">🧱 方块</option>
                </select>
              </div>
              <label for="gbMsg" class="full" style="grid-column:1/-1;">内容：</label>
              <textarea id="gbMsg" class="full" rows="3" maxlength="200" placeholder="写点什么给小周~（最多 200 字，支持换行）"></textarea>
            </div>
            <div class="gb-form-actions" style="margin-top:5px;">
              <button class="old-btn primary" id="gbSubmit" type="button">✍ 提交留言</button>
              <button class="old-btn" id="gbClear" type="button">🗑 清空</button>
              <span id="gbResult" role="status"></span>
              <span class="hint">（留言保存在本机浏览器，刷新不丢）</span>
            </div>
          </div>
        </div>
      </div>

    </main>

    <!-- ================= 右栏 ================= -->
    <aside class="right-col">

      <div class="win98">
        <div class="win-title">
          <span class="wt-name"><span class="wt-icon">🎵</span>千千静听 · 播放中</span>
          <span class="wt-btns"><span class="wt-btn">_</span><span class="wt-btn">▢</span><span class="wt-btn x">×</span></span>
        </div>
        <div class="win-body" style="padding:4px;background:#222;">
          <div class="player" id="player">
            <div class="pl-title"><span>♪ TTPlayer v5.0.1</span><span class="pl-state" id="plState">■ 已停止</span></div>
            <div class="pl-lcd">
              <div class="pl-title"><span id="plIdx">曲目 01 / 03</span><span>8-BIT</span></div>
              <div class="pl-song"><span id="songText">C418 - Sweden (Minecraft OST)　♡ 献给方块世界</span></div>
              <div class="spectrum" id="plSpec" aria-hidden="true">
                <div class="bar"></div><div class="bar"></div><div class="bar"></div><div class="bar"></div>
                <div class="bar"></div><div class="bar"></div><div class="bar"></div><div class="bar"></div>
                <div class="bar"></div><div class="bar"></div><div class="bar"></div><div class="bar"></div>
              </div>
              <div class="pl-time" id="plTime">00:00 / 03:35</div>
            </div>
            <div class="pl-controls">
              <button class="pl-btn" id="plPrev" type="button" title="上一首">⏮</button>
              <button class="pl-btn play" id="plPlay" type="button" title="播放 / 暂停">▶</button>
              <button class="pl-btn stop" id="plStop" type="button" title="停止">⏹</button>
              <button class="pl-btn" id="plNext" type="button" title="下一首">⏭</button>
            </div>
            <ul class="playlist" id="playlist">
              <li class="active" data-track="0"><span class="idx">01</span>C418 - Sweden</li>
              <li data-track="1"><span class="idx">02</span>C418 - Minecraft</li>
              <li data-track="2"><span class="idx">03</span>周杰伦 - 七里香</li>
            </ul>
            <div class="pl-note">♪ 8-bit 试听为原创小循环，非原曲</div>
          </div>
        </div>
      </div>

      <div class="win98">
        <div class="win-title">
          <span class="wt-name"><span class="wt-icon">📅</span>万年历</span>
          <span class="wt-btns"><span class="wt-btn">_</span><span class="wt-btn">▢</span><span class="wt-btn x">×</span></span>
        </div>
        <div class="win-body" style="padding:5px;">
          <div class="cal-head">
            <button id="calPrev" type="button" aria-label="上个月">◀</button>
            <span id="calCaption">2026 年 12 月</span>
            <button id="calNext" type="button" aria-label="下个月">▶</button>
          </div>
          <table class="mini-cal">
            <thead><tr><th class="sun">日</th><th>一</th><th>二</th><th>三</th><th>四</th><th>五</th><th class="sat">六</th></tr></thead>
            <tbody id="calBody"></tbody>
          </table>
          <div class="cal-tip">今天用红色闪烁显示</div>
        </div>
      </div>

      <div class="win98">
        <div class="win-title">
          <span class="wt-name"><span class="wt-icon">🌤</span>天气预报</span>
          <span class="wt-btns"><span class="wt-btn">_</span><span class="wt-btn">▢</span><span class="wt-btn x">×</span></span>
        </div>
        <div class="win-body" style="padding:5px;">
          <div class="weather-box">
            <div class="weather-city">🏙 山东 · 济南</div>
            <div class="weather-icon">☀️</div>
            <div class="weather-temp">-1°C / 8°C</div>
            <div class="weather-desc">晴 · 西北风 3 级</div>
            <div class="weather-extra">紫外线：弱　穿衣：羽绒服</div>
          </div>
          <div class="weather-days">
            <div>明天<br>⛅<br><b>9 / -2</b></div>
            <div>后天<br>☀️<br><b>7 / -3</b></div>
            <div>周日<br>🌨<br><b>3 / -4</b></div>
          </div>
          <div class="weather-note">※ 站长目测，仅供参考（逃</div>
        </div>
      </div>

      <div class="win98">
        <div class="win-title">
          <span class="wt-name"><span class="wt-icon">📊</span>本周小调查</span>
          <span class="wt-btns"><span class="wt-btn">_</span><span class="wt-btn">▢</span><span class="wt-btn x">×</span></span>
        </div>
        <div class="win-body" style="padding:6px;">
          <div class="poll-q">Q：你最喜欢 MC 的哪种玩法？</div>
          <label class="poll-opt"><input type="radio" name="poll" value="0">建筑<span class="poll-bar-wrap"><span class="poll-bar" id="pollBar0"></span></span><span class="poll-pct" id="pollPct0">0%</span></label>
          <label class="poll-opt"><input type="radio" name="poll" value="1">红石<span class="poll-bar-wrap"><span class="poll-bar" id="pollBar1"></span></span><span class="poll-pct" id="pollPct1">0%</span></label>
          <label class="poll-opt"><input type="radio" name="poll" value="2">生存<span class="poll-bar-wrap"><span class="poll-bar" id="pollBar2"></span></span><span class="poll-pct" id="pollPct2">0%</span></label>
          <label class="poll-opt"><input type="radio" name="poll" value="3">模组<span class="poll-bar-wrap"><span class="poll-bar" id="pollBar3"></span></span><span class="poll-pct" id="pollPct3">0%</span></label>
          <label class="poll-opt"><input type="radio" name="poll" value="4">全都爱<span class="poll-bar-wrap"><span class="poll-bar" id="pollBar4"></span></span><span class="poll-pct" id="pollPct4">0%</span></label>
          <div class="poll-total">已有 <b id="pollTotal">0</b> 人参与</div>
          <div class="poll-actions">
            <button class="old-btn" id="pollVote" type="button">✅ 投票</button>
            <button class="old-btn" id="pollView" type="button">📊 查看</button>
          </div>
          <div id="pollMsg" role="status"></div>
        </div>
      </div>

      <div class="win98 pet-win">
        <div class="win-title">
          <span class="wt-name"><span class="wt-icon">🐛</span>本站宠物 · 苦力怕君</span>
          <span class="wt-btns"><span class="wt-btn">_</span><span class="wt-btn">▢</span><span class="wt-btn x">×</span></span>
        </div>
        <div class="win-body" style="padding:5px;">
          <div class="pet-stage">
            <div class="creeper" id="creeper" title="点我喂 TNT"></div>
            <div class="pet-name">苦力怕君 · Creeper</div>
          </div>
          <div class="pet-say" id="petSay">Sssss… 记得备份存档！</div>
          <div class="pet-actions">
            <button class="old-btn pink" id="petFeed" type="button" style="font-size:11px;">🧨 喂它 TNT</button>
          </div>
          <div class="pet-info">
            饥饿度：<span style="color:#2f8f3f;">██████████</span> 100%<br>
            亲密度：<span class="pet-heart">♥♥♥</span>♡♡　危险度：★★★★★
          </div>
        </div>
      </div>

    </aside>

  </div><!-- /main-grid -->

  <!-- ===== 页脚 ===== -->
  <footer class="site-footer">
    <div>
      <a href="#about">关于我</a><span class="sep">|</span>
      <a href="mailto:<?= e($SITE['email']) ?>">联系方式</a><span class="sep">|</span>
      <a href="#guestbook">给我留言</a><span class="sep">|</span>
      <a href="#links">友情链接</a><span class="sep">|</span>
      <a href="#top">返回顶部 ↑</a>
    </div>
    <div style="margin-top:5px;">
      © <?= (int) $SITE['sinceYear'] ?>-<?= date('Y') ?> ❄ <?= e($SITE['name']) ?> ❄ Personal Homepage. All Rights Reserved.
      <span class="sep">|</span>
      用 ❤ + 记事本 + Vibe Coding 制作
    </div>
    <div>
<?php if ($SITE['icp'] !== ''): ?>
      <?= e($SITE['icp']) ?><span class="sep">|</span>
<?php else: ?>
      个人非经营性站点<span class="sep">|</span>
<?php endif; ?>
      邮箱：<a href="mailto:<?= e($SITE['email']) ?>"><?= e($SITE['email']) ?></a>
      <span class="sep">|</span>
      QQ 群：<a href="<?= e($SITE['qqGroupUrl']) ?>" target="_blank" rel="noopener"><?= e($SITE['qqGroup']) ?></a>
    </div>
    <div class="powered">
      Powered by HomePage V3.2 · PHP <?= e(PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION) ?> · 页面生成耗时 <?= e(number_format((microtime(true) - (float) ($_SERVER['REQUEST_TIME_FLOAT'] ?? microtime(true))) * 1000, 1)) ?> ms · 最佳分辨率 1024×768 · IE6.0+ / Netscape 7.0
    </div>
    <div class="footer-badges">
      <span class="web-badge b1"><small>BEST VIEWED</small><b>IE 6.0</b><small>1024 × 768</small></span>
      <span class="web-badge b2"><small>POWERED BY</small><b>NOTEPAD</b><small>no framework</small></span>
      <span class="web-badge b3"><small>MADE IN</small><b>JINAN · CN</b><small>since 2003</small></span>
    </div>
  </footer>

  <div class="ie-statusbar" aria-hidden="true">
    <span class="cell">✅ 完成</span>
    <span class="cell zone">⚙ PHP <?= e(PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION) ?> · Nginx</span>
    <span class="cell">🛡 <?= $counterOk ? '服务端计数' : '本地计数' ?></span>
    <span class="grow"></span>
    <span class="cell">🔒 Internet</span>
    <span class="cell" id="clock">21:30:00</span>
  </div>

</div><!-- /page-shell -->

<!-- 右下角浮动小广告 -->
<div class="floating-ad" id="floatAd">
  <span class="ad-x" id="adClose" role="button" tabindex="0" aria-label="关闭广告">×</span>
  <div class="ad-title">🔥 友情推荐 🔥</div>
  <div><b>MC 建筑工具箱</b><br>格式互转 / 音乐制作 / 像素画<br>建筑党的瑞士军刀！</div>
  <div style="margin-top:3px;"><a href="https://buildtool.xiaozhouweb.com/" target="_blank" rel="noopener">→ 点我前往 ←</a></div>
  <div style="margin-top:2px;color:#999;font-size:9px;">点击右上角 × 关闭</div>
</div>

<!-- 右下角换肤 / 特效 -->
<div id="fxToolbar">
  <button class="fx-btn" id="themeBtn" type="button" title="换肤：冰蓝 / 樱粉 / 紫夜 / 草方块">
    <span class="ico">🎨</span><span class="lbl" id="themeLabel">冰蓝</span>
  </button>
  <button class="fx-btn" id="fxBtn" type="button" title="飘落特效：星尘 / 飘雪 / 樱花 / 方块">
    <span class="ico">✨</span><span class="lbl" id="fxLabel">星尘</span>
  </button>
</div>

<div id="toast" role="status" aria-live="polite"></div>

<script src="assets/js/main.js"></script>
</body>
</html>
