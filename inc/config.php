<?php
declare(strict_types=1);

/**
 * XZ·OS 千禧年主页 · 站点配置
 * 想改名字、QQ、邮箱、友链、网站列表，改这里就行。
 */

date_default_timezone_set('Asia/Shanghai');

$SITE = [
    'name'       => 'XZ·OS',
    'title'      => 'XZ·OS 的小窝',
    'nickname'   => 'XZ·小周',
    'shortName'  => '小周',
    'role'       => '全栈开发者',
    'location'   => '山东 · 济南',
    'locationShort' => '山东济南',
    'hobby'      => 'MC、Vibe Coding、FPS、开源折腾',
    'motto'      => '先跑起来，再优化。',
    'qq'         => '1522463898',
    'qqGroup'    => '535414127',
    'qqGroupUrl' => 'https://qm.qq.com/q/nATEioyb9S',
    'email'      => '1522463898@qq.com',
    'github'     => 'https://github.com/1522463898',
    'homeUrl'    => 'https://1522463898.github.io/xz-os/',
    'icp'        => '', // 有备案号就填，例如「鲁ICP备12345678号-1」；留空显示「个人非经营性站点」
    'sinceYear'  => 2003,
];

$NAV = [
    ['label' => '🏠 首页', 'href' => '#top', 'tag' => '', 'current' => true],
    ['label' => '👨‍💻 关于我', 'href' => '#about', 'tag' => '', 'current' => false],
    ['label' => '🧱 我的网站', 'href' => '#sites', 'tag' => 'NEW', 'current' => false],
    ['label' => '📔 网络日记', 'href' => '#diary', 'tag' => '', 'current' => false],
    ['label' => '✍ 留言板', 'href' => '#guestbook', 'tag' => '', 'current' => false],
    ['label' => '🔗 友情链接', 'href' => '#links', 'tag' => '', 'current' => false],
    ['label' => '📮 加 QQ 群', 'href' => $SITE['qqGroupUrl'], 'tag' => '', 'current' => false],
];

$HOT_LINKS = [
    ['label' => '百度一下，你就知道', 'url' => 'https://www.baidu.com', 'tag' => '', 'tagClass' => ''],
    ['label' => '网易 163.com', 'url' => 'https://www.163.com', 'tag' => '', 'tagClass' => ''],
    ['label' => '搜狐 ChinaRen', 'url' => 'https://www.sohu.com', 'tag' => '', 'tagClass' => ''],
    ['label' => '腾讯 QQ.com', 'url' => 'https://www.qq.com', 'tag' => '', 'tagClass' => ''],
    ['label' => '哔哩哔哩 B站', 'url' => 'https://www.bilibili.com', 'tag' => '', 'tagClass' => ''],
    ['label' => 'Minecraft Wiki', 'url' => 'https://zh.minecraft.wiki', 'tag' => 'NEW', 'tagClass' => 'tag-new'],
    ['label' => 'GitHub · 小周', 'url' => $SITE['github'], 'tag' => 'HOT', 'tagClass' => 'tag-new'],
    ['label' => '淘宝网', 'url' => 'https://www.taobao.com', 'tag' => '', 'tagClass' => ''],
    ['label' => '知乎', 'url' => 'https://www.zhihu.com', 'tag' => '', 'tagClass' => ''],
    ['label' => '互联网档案馆', 'url' => 'https://web.archive.org', 'tag' => '考古', 'tagClass' => 'muted'],
];

$SITES = [
    [
        'name' => 'XZ·OS 个人主页',
        'url' => $SITE['homeUrl'],
        'desc' => '你正在看的这个站，千禧年重制版',
        'status' => '🟢 运行中',
        'statusClass' => 'on',
        'cta' => '访问',
    ],
    [
        'name' => 'MC 建筑工具箱',
        'url' => 'https://buildtool.xiaozhouweb.com/',
        'desc' => '格式互转 · 音乐制作 · 像素画',
        'status' => '🟢 运行中',
        'statusClass' => 'on',
        'cta' => '访问',
    ],
    [
        'name' => 'MC 建筑分享站',
        'url' => 'https://tool.xiaozhouweb.com/',
        'desc' => '建筑图册 · 玩家投稿 · 一键导入',
        'status' => '🟢 运行中',
        'statusClass' => 'on',
        'cta' => '访问',
    ],
    [
        'name' => 'XZ 网盘 xz-pan',
        'url' => 'https://github.com/1522463898/xz-pan',
        'desc' => 'PHP + OpenList 自建网盘 · GPL-3.0',
        'status' => '🟠 开源',
        'statusClass' => 'open',
        'cta' => 'GitHub',
    ],
    [
        'name' => 'XZ 社区',
        'url' => 'https://github.com/1522463898/xz-community',
        'desc' => 'PHP + MySQL 社区站 · GPL-3.0',
        'status' => '🟠 开源',
        'statusClass' => 'open',
        'cta' => 'GitHub',
    ],
    [
        'name' => 'GitHub @1522463898',
        'url' => $SITE['github'],
        'desc' => '全部开源项目与代码，欢迎 Star',
        'status' => '⚪ 主页',
        'statusClass' => 'gh',
        'cta' => '访问',
    ],
];

$FRIEND = [
    'name'   => 'lucky 学习笔记分享',
    'url'    => 'https://luckyos.top/index.lucky',
    'slogan' => '网络安全 / 教程 / 基础知识摘要',
    'avatar' => '🍀',
    'hits'   => 128,
];
