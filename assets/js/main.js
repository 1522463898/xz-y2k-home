/* ==========================================================
   XZ·OS · 千禧年主页脚本
   纯原生 JS，无依赖；数据存 localStorage
   ========================================================== */
(function () {
  'use strict';

  var $ = function (s, p) { return (p || document).querySelector(s); };
  var $$ = function (s, p) { return Array.prototype.slice.call((p || document).querySelectorAll(s)); };
  var pad2 = function (n) { return String(n).padStart(2, '0'); };
  var WEEK = ['星期日','星期一','星期二','星期三','星期四','星期五','星期六'];

  function lsGet(key, fallback) {
    try {
      var raw = localStorage.getItem(key);
      return raw === null ? fallback : JSON.parse(raw);
    } catch (e) { return fallback; }
  }
  function lsSet(key, val) {
    try { localStorage.setItem(key, JSON.stringify(val)); } catch (e) {}
  }
  function dayKey(d) {
    d = d || new Date();
    return d.getFullYear() + '-' + pad2(d.getMonth() + 1) + '-' + pad2(d.getDate());
  }
  function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, function (c) {
      return { '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[c];
    });
  }
  var toastTimer;
  function toast(msg) {
    var el = $('#toast');
    if (!el) return;
    el.textContent = msg;
    el.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { el.classList.remove('show'); }, 1900);
  }

  /* ---------------- 今天 / 周末 / 开站天数 ---------------- */
  var now = new Date();
  var todayStr = $('#todayStr');
  if (todayStr) {
    todayStr.textContent = now.getFullYear() + '年' + (now.getMonth() + 1) + '月' + now.getDate() + '日 ' + WEEK[now.getDay()];
  }
  var weekendText = $('#weekendText');
  if (weekendText) {
    var wd = now.getDay();
    if (wd === 0 || wd === 6) weekendText.textContent = '周末快乐！';
    else weekendText.textContent = (6 - wd) + ' 天';
  }
  var siteDays = $('#siteDays');
  if (siteDays) {
    var born = new Date(2003, 5, 1);
    siteDays.textContent = Math.max(1, Math.floor((now - born) / 86400000));
  }

  /* ---------------- 访客计数器 ---------------- */
  (function initCounter() {
    var serverMode = document.body.getAttribute('data-counter') === 'server';

    var onlineEl = $('#onlineNum');
    var online = parseInt(onlineEl ? onlineEl.textContent : '', 10);
    if (!online || isNaN(online)) online = 26 + Math.floor(Math.random() * 19);

    function paintOnline() {
      var a = $('#onlineNum'), b = $('#onlineNum2');
      if (a) a.textContent = online;
      if (b) b.textContent = online;
    }
    paintOnline();
    setInterval(function () {
      online = Math.max(18, Math.min(64, online + (Math.random() < 0.5 ? -1 : 1) * (1 + Math.floor(Math.random() * 3))));
      paintOnline();
    }, 18000);

    // 服务端已经用 PHP 记过数了，前端不再重复 +1
    if (serverMode) return;

    var KEY = 'xz_y2k_visit_v1';
    var v = lsGet(KEY, null) || { total: 52018, today: 128, date: '' };
    if (v.date === dayKey(now)) {
      v.today += 1;
    } else {
      v.today = 129;
      v.date = dayKey(now);
    }
    v.total += 1;
    lsSet(KEY, v);

    var digits = $('#counterDigits');
    if (digits) {
      var str = String(v.total).padStart(7, '0');
      digits.innerHTML = str.split('').map(function (ch) {
        return '<span class="digit">' + ch + '</span>';
      }).join('');
    }
    var tc = $('#todayCount');
    if (tc) tc.textContent = v.today;
  })();

  /* ---------------- 状态栏时钟 ---------------- */
  (function clock() {
    var el = $('#clock');
    if (!el) return;
    function tick() {
      var d = new Date();
      el.textContent = pad2(d.getHours()) + ':' + pad2(d.getMinutes()) + ':' + pad2(d.getSeconds());
    }
    tick();
    setInterval(tick, 1000);
  })();

  /* ---------------- DOS 打字效果 ---------------- */
  (function typing() {
    var box = $('#typingLine');
    if (!box) return;
    var lines = [
      'Microsoft Windows XP [版本 5.1.2600]',
      '(C) 版权所有 1985-2001 Microsoft Corp.',
      '',
      'C:\\Documents and Settings\\XZ> cd 个人主页',
      'C:\\Documents and Settings\\XZ\\个人主页> start index.html',
      '',
      '√ 正在连接 XZ·OS 小窝 ... 连接成功！',
      '√ 带宽 10Mbps · 延迟 12ms · 心情良好',
      '→ 欢迎光临，随便逛逛吧~'
    ];
    var text = lines.join('\n');
    var i = 0;
    var cursor = document.createElement('span');
    cursor.className = 'cursor';
    var textNode = document.createTextNode('');
    box.innerHTML = '';
    box.appendChild(textNode);
    box.appendChild(cursor);

    function step() {
      if (i >= text.length) return;
      textNode.nodeValue += text.charAt(i);
      i++;
      var delay = 20;
      if (text.charAt(i - 1) === '\n') delay = 160;
      setTimeout(step, delay);
    }
    setTimeout(step, 450);
  })();

  /* ---------------- 技能条 ---------------- */
  (function skills() {
    var bars = $$('.skill-fill');
    if (!bars.length) return;
    setTimeout(function () {
      bars.forEach(function (bar) {
        var w = bar.getAttribute('data-w') || '0';
        bar.style.width = w + '%';
      });
    }, 350);
  })();

  /* ---------------- 换肤 ---------------- */
  var THEMES = [
    { id: 'ice', label: '冰蓝' },
    { id: 'pink', label: '樱粉' },
    { id: 'violet', label: '紫夜' },
    { id: 'grass', label: '草方块' }
  ];
  var themeIndex = 0;
  (function themeInit() {
    var saved = lsGet('xz_theme', 'ice');
    var idx = THEMES.findIndex(function (t) { return t.id === saved; });
    themeIndex = idx < 0 ? 0 : idx;
    applyTheme();
    var btn = $('#themeBtn');
    if (btn) {
      btn.addEventListener('click', function () {
        themeIndex = (themeIndex + 1) % THEMES.length;
        applyTheme();
        lsSet('xz_theme', THEMES[themeIndex].id);
        toast('已切换到「' + THEMES[themeIndex].label + '」皮肤');
      });
    }
  })();
  function applyTheme() {
    document.body.className = 'theme-' + THEMES[themeIndex].id;
    var label = $('#themeLabel');
    if (label) label.textContent = THEMES[themeIndex].label;
  }

  /* ---------------- Canvas 飘落特效 ---------------- */
  var FX_MODES = [
    { id: 'star', label: '星尘' },
    { id: 'snow', label: '飘雪' },
    { id: 'sakura', label: '樱花' },
    { id: 'pixel', label: '方块' }
  ];
  var fxMode = 0;
  (function fxInit() {
    var canvas = $('#fx');
    if (!canvas) return;
    var ctx = canvas.getContext('2d');
    var dpr = Math.min(window.devicePixelRatio || 1, 2);
    var W = 0, H = 0;
    var particles = [];
    var trail = [];
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    var saved = lsGet('xz_fx', 'star');
    var idx = FX_MODES.findIndex(function (m) { return m.id === saved; });
    fxMode = idx < 0 ? 0 : idx;
    var label = $('#fxLabel');
    if (label) label.textContent = FX_MODES[fxMode].label;

    function size() {
      W = window.innerWidth;
      H = window.innerHeight;
      canvas.width = Math.floor(W * dpr);
      canvas.height = Math.floor(H * dpr);
      canvas.style.width = W + 'px';
      canvas.style.height = H + 'px';
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }
    size();
    window.addEventListener('resize', size);

    function makeParticle(initial) {
      var mode = FX_MODES[fxMode].id;
      var p = {
        x: Math.random() * W,
        y: initial ? Math.random() * H : -20 - Math.random() * 60,
        size: 2 + Math.random() * 3,
        vy: .3 + Math.random() * .8,
        vx: -.25 + Math.random() * .5,
        rot: Math.random() * Math.PI * 2,
        vr: (-.02 + Math.random() * .04),
        alpha: .35 + Math.random() * .55,
        color: '#fff',
        shape: mode
      };
      if (mode === 'snow') {
        p.size = 1.4 + Math.random() * 2.6;
        p.color = 'rgba(255,255,255,' + p.alpha + ')';
        p.vy = .5 + Math.random() * 1.1;
      } else if (mode === 'sakura') {
        p.size = 3 + Math.random() * 4;
        p.color = ['#ffb7d5','#ff8fc0','#ffd6e8','#f7a8c9'][Math.floor(Math.random() * 4)];
        p.vy = .5 + Math.random() * .9;
        p.vx = -.5 + Math.random();
        p.alpha = .5 + Math.random() * .4;
      } else if (mode === 'pixel') {
        p.size = 3 + Math.floor(Math.random() * 5);
        p.color = ['#6fbf4a','#8fdc5a','#4e9b35','#8a6642','#c9a06a'][Math.floor(Math.random() * 5)];
        p.vy = .7 + Math.random() * 1.2;
        p.alpha = .55 + Math.random() * .35;
        p.vr = 0;
      } else {
        p.size = 1.5 + Math.random() * 3;
        p.color = ['#ffffff','#ffe066','#8ff7ff','#ffb3e6'][Math.floor(Math.random() * 4)];
        p.vy = .18 + Math.random() * .5;
        p.alpha = .25 + Math.random() * .55;
      }
      return p;
    }

    function resetParticles() {
      var count = W < 700 ? 26 : 48;
      particles = [];
      for (var i = 0; i < count; i++) particles.push(makeParticle(true));
    }
    resetParticles();

    function drawStar(p) {
      var s = p.size;
      ctx.save();
      ctx.translate(p.x, p.y);
      ctx.rotate(p.rot);
      ctx.globalAlpha = p.alpha;
      ctx.fillStyle = p.color;
      ctx.beginPath();
      ctx.moveTo(0, -s * 2);
      ctx.quadraticCurveTo(0, 0, s * 2, 0);
      ctx.quadraticCurveTo(0, 0, 0, s * 2);
      ctx.quadraticCurveTo(0, 0, -s * 2, 0);
      ctx.quadraticCurveTo(0, 0, 0, -s * 2);
      ctx.fill();
      ctx.restore();
    }

    function render() {
      ctx.clearRect(0, 0, W, H);
      var mode = FX_MODES[fxMode].id;
      particles.forEach(function (p) {
        p.x += p.vx;
        p.y += p.vy;
        p.rot += p.vr;
        if (p.y > H + 30) { p.y = -20; p.x = Math.random() * W; }
        if (p.x < -30) p.x = W + 20;
        if (p.x > W + 30) p.x = -20;

        if (mode === 'snow') {
          ctx.globalAlpha = p.alpha;
          ctx.fillStyle = p.color;
          ctx.beginPath();
          ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
          ctx.fill();
        } else if (mode === 'sakura') {
          ctx.save();
          ctx.translate(p.x, p.y);
          ctx.rotate(p.rot);
          ctx.globalAlpha = p.alpha;
          ctx.fillStyle = p.color;
          ctx.beginPath();
          ctx.ellipse(0, 0, p.size, p.size * .55, 0, 0, Math.PI * 2);
          ctx.fill();
          ctx.restore();
        } else if (mode === 'pixel') {
          ctx.globalAlpha = p.alpha;
          ctx.fillStyle = p.color;
          ctx.fillRect(Math.round(p.x), Math.round(p.y), p.size, p.size);
          ctx.globalAlpha = p.alpha * .25;
          ctx.fillRect(Math.round(p.x) + p.size, Math.round(p.y), 1, p.size);
        } else {
          drawStar(p);
        }
      });

      // 鼠标尾迹
      for (var i = trail.length - 1; i >= 0; i--) {
        var t = trail[i];
        t.life -= .016;
        if (t.life <= 0) { trail.splice(i, 1); continue; }
        ctx.save();
        ctx.globalAlpha = Math.max(0, t.life) * .85;
        ctx.fillStyle = '#fff7b0';
        ctx.beginPath();
        ctx.arc(t.x, t.y, t.r * t.life, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();
      }
      ctx.globalAlpha = 1;
      requestAnimationFrame(render);
    }

    if (!reduce) {
      requestAnimationFrame(render);
      window.addEventListener('mousemove', function (e) {
        trail.push({ x: e.clientX, y: e.clientY, r: 2 + Math.random() * 2, life: 1 });
        if (trail.length > 46) trail.shift();
      }, { passive: true });
    } else {
      // 尊重减少动效：只画静态星点
      particles.forEach(function (p) {
        ctx.globalAlpha = p.alpha * .5;
        ctx.fillStyle = p.color;
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.size * .5, 0, Math.PI * 2);
        ctx.fill();
      });
    }

    var fxBtn = $('#fxBtn');
    if (fxBtn) {
      fxBtn.addEventListener('click', function () {
        fxMode = (fxMode + 1) % FX_MODES.length;
        lsSet('xz_fx', FX_MODES[fxMode].id);
        if (label) label.textContent = FX_MODES[fxMode].label;
        resetParticles();
        toast('飘落特效：' + FX_MODES[fxMode].label);
      });
    }
  })();

  /* ---------------- 友链互踩 ---------------- */
  (function blogroll() {
    var KEY = 'xz_br_lucky_v1';
    var hits = lsGet(KEY, null);
    var obj = hits || { count: 128, pressed: false };
    var hitsEl = $('#brHits');
    var btn = $('#brPress');
    if (hitsEl) hitsEl.textContent = obj.count;
    if (!btn) return;
    if (obj.pressed) {
      btn.disabled = true;
      btn.textContent = '已踩 ✓';
    }
    btn.addEventListener('click', function () {
      if (obj.pressed) return;
      obj.count += 1;
      obj.pressed = true;
      lsSet(KEY, obj);
      if (hitsEl) hitsEl.textContent = obj.count;
      btn.disabled = true;
      btn.textContent = '已踩 ✓';
      toast('感谢踩踩！lucky 的小窝已收到你的脚印 ~');
    });
  })();

  /* ---------------- 万年历 ---------------- */
  (function calendar() {
    var body = $('#calBody');
    var cap = $('#calCaption');
    if (!body || !cap) return;
    var view = new Date(now.getFullYear(), now.getMonth(), 1);

    function render() {
      var y = view.getFullYear(), m = view.getMonth();
      cap.textContent = y + ' 年 ' + (m + 1) + ' 月';
      var first = new Date(y, m, 1).getDay();
      var days = new Date(y, m + 1, 0).getDate();
      var html = '';
      var day = 1;
      for (var r = 0; r < 6; r++) {
        html += '<tr>';
        for (var c = 0; c < 7; c++) {
          if ((r === 0 && c < first) || day > days) {
            html += '<td class="empty"></td>';
          } else {
            var cls = [];
            if (c === 0) cls.push('sun');
            if (c === 6) cls.push('sat');
            if (day === now.getDate() && m === now.getMonth() && y === now.getFullYear()) cls.push('today');
            html += '<td class="' + cls.join(' ') + '">' + day + '</td>';
            day++;
          }
        }
        html += '</tr>';
        if (day > days) break;
      }
      body.innerHTML = html;
    }
    render();
    var prev = $('#calPrev'), next = $('#calNext');
    if (prev) prev.addEventListener('click', function () { view = new Date(view.getFullYear(), view.getMonth() - 1, 1); render(); });
    if (next) next.addEventListener('click', function () { view = new Date(view.getFullYear(), view.getMonth() + 1, 1); render(); });
  })();

  /* ---------------- 投票 ---------------- */
  (function poll() {
    var KEY = 'xz_poll_v1';
    var defaultData = { votes: [128, 96, 210, 154, 88], day: '', choice: null };
    var data = lsGet(KEY, null) || defaultData;
    if (!data.votes || data.votes.length !== 5) data = defaultData;

    function total() { return data.votes.reduce(function (a, b) { return a + b; }, 0); }

    function render() {
      var t = total();
      var totalEl = $('#pollTotal');
      if (totalEl) totalEl.textContent = t;
      data.votes.forEach(function (v, i) {
        var pct = t ? Math.round(v / t * 100) : 0;
        var bar = $('#pollBar' + i);
        var pctEl = $('#pollPct' + i);
        if (bar) bar.style.width = pct + '%';
        if (pctEl) pctEl.textContent = pct + '%';
      });
      if (data.choice !== null && data.choice !== undefined) {
        var radio = document.querySelector('input[name="poll"][value="' + data.choice + '"]');
        if (radio) radio.checked = true;
      }
    }
    render();

    var voteBtn = $('#pollVote');
    if (voteBtn) {
      voteBtn.addEventListener('click', function () {
        var sel = document.querySelector('input[name="poll"]:checked');
        var msg = $('#pollMsg');
        if (!sel) { if (msg) msg.textContent = '先选一个再投嘛~ (｡•́︿•̀｡)'; return; }
        if (data.day === dayKey()) {
          if (msg) msg.textContent = '今天已经投过啦，明天再来 ♡';
          toast('一天只能投一次哦~');
          return;
        }
        var idx = parseInt(sel.value, 10);
        data.votes[idx] += 1;
        data.day = dayKey();
        data.choice = idx;
        lsSet(KEY, data);
        render();
        if (msg) msg.textContent = '投票成功！谢谢参与 ♡';
        toast('投票成功，感谢参与！');
      });
    }
    var viewBtn = $('#pollView');
    if (viewBtn) {
      viewBtn.addEventListener('click', function () {
        render();
        var msg = $('#pollMsg');
        if (msg) msg.textContent = '结果已刷新，共 ' + total() + ' 人参与。';
      });
    }
  })();

  /* ---------------- 日记筛选 / 点赞 ---------------- */
  (function diary() {
    var tabs = $$('.d-tab');
    var cards = $$('#diaryList .diary-card');
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        tabs.forEach(function (t) { t.classList.remove('active'); });
        tab.classList.add('active');
        var cat = tab.getAttribute('data-cat');
        cards.forEach(function (card) {
          card.style.display = (cat === '全部' || card.getAttribute('data-cat') === cat) ? '' : 'none';
        });
      });
    });

    var LIKE_KEY = 'xz_diary_likes_v1';
    var likes = lsGet(LIKE_KEY, {});
    $$('.like-btn').forEach(function (btn) {
      var id = btn.getAttribute('data-id');
      var base = parseInt(btn.getAttribute('data-count') || '0', 10);
      var span = btn.querySelector('span');
      if (likes[id]) {
        btn.classList.add('liked');
        btn.disabled = true;
        btn.innerHTML = '♥ 已赞 <span>' + (base + 1) + '</span>';
      }
      btn.addEventListener('click', function () {
        if (likes[id]) return;
        likes[id] = true;
        lsSet(LIKE_KEY, likes);
        if (span) span.textContent = base + 1;
        btn.classList.add('liked');
        btn.disabled = true;
        btn.innerHTML = '♥ 已赞 <span>' + (base + 1) + '</span>';
        toast('已点赞，谢谢喜欢这篇日记 ♡');
      });
    });
  })();

  /* ---------------- 留言板 ---------------- */
  (function guestbook() {
    var KEY = 'xz_guestbook_v1';
    var SEEDS = [
      {
        floor: 3, user: 'Lucky', face: '🍀', ip: '113.128.xx.xx',
        time: '2026-12-03 09:12',
        text: '从 luckyos.top 过来踩踩～ 小周的新主页太有那味儿了，Win98 窗口直接给我看哭了。友链已挂！',
        reply: '谢谢 Lucky！友链已回访，笔记站做得很用心，一起加油 ♡'
      },
      {
        floor: 2, user: '跑路科技·FHB', face: '🧪', ip: '27.211.xx.xx',
        time: '2026-12-02 23:47',
        text: 'FHB UI 用户前来报到！工具箱什么时候更新？MC 建筑群 500 人等你发版 (๑•̀ㅂ•́)و'
      },
      {
        floor: 1, user: '阿豆', face: '🐱', ip: '61.50.xx.xx',
        time: '2026-12-02 20:05',
        text: '路过～ 这个 LED 计数器居然真的会加 1，太感动了。已加入收藏夹！'
      }
    ];
    var userPosts = lsGet(KEY, []);
    if (!Array.isArray(userPosts)) userPosts = [];

    var list = $('#gbList');
    var countEl = $('#gbCount');
    if (!list) return;

    function floorBadge(n) {
      if (n === 1) return '沙发 1F';
      if (n === 2) return '板凳 2F';
      if (n === 3) return '地板 3F';
      return n + 'F';
    }
    function avatarStyle(i) {
      var bgs = [
        'linear-gradient(135deg,#fff6c9,#ffd6ec)',
        'linear-gradient(135deg,#d9f2ff,#c7d2fe)',
        'linear-gradient(135deg,#e6ffd9,#bbf7d0)',
        'linear-gradient(135deg,#ffe0e0,#ffc9c9)'
      ];
      return bgs[i % bgs.length];
    }

    function render(freshFloor) {
      var all = userPosts.concat(SEEDS);
      all.sort(function (a, b) { return b.floor - a.floor; });
      list.innerHTML = all.map(function (p, i) {
        var fresh = (freshFloor && p.floor === freshFloor) ? ' fresh' : '';
        return '<div class="gb-post' + fresh + '">' +
          '<div class="gb-avatar" style="background:' + avatarStyle(i) + ';">' + (p.face || '😊') + '</div>' +
          '<div class="gb-main">' +
            '<div class="gb-head">' +
              '<span class="user">' + escapeHtml(p.user) + '</span> ' +
              '<span>(' + escapeHtml(p.ip || '127.0.0.1') + ')</span>' +
              '<span class="gb-floor">' + floorBadge(p.floor) + '</span>' +
              '<span class="gb-time">' + escapeHtml(p.time) + '</span>' +
            '</div>' +
            '<div class="gb-body">' + escapeHtml(p.text).replace(/\n/g, '<br>') + '</div>' +
            (p.reply ? '<div class="gb-owner-reply"><b>🛠 站长回复：</b>' + escapeHtml(p.reply) + '</div>' : '') +
          '</div>' +
        '</div>';
      }).join('');
      if (countEl) countEl.textContent = all.length + ' 条';
    }
    render();

    var submit = $('#gbSubmit');
    var clear = $('#gbClear');
    var result = $('#gbResult');

    if (clear) {
      clear.addEventListener('click', function () {
        var msg = $('#gbMsg');
        if (msg) msg.value = '';
        if (result) result.textContent = '';
      });
    }

    if (submit) {
      submit.addEventListener('click', function () {
        var user = ($('#gbUser').value || '匿名网友').trim().slice(0, 12) || '匿名网友';
        var face = $('#gbFace').value || '😊';
        var text = ($('#gbMsg').value || '').trim();
        if (text.length < 2) {
          if (result) result.textContent = '至少写两个字嘛~';
          toast('留言太短啦，再写一点吧');
          return;
        }
        if (text.length > 200) text = text.slice(0, 200);
        var maxFloor = SEEDS.reduce(function (m, p) { return Math.max(m, p.floor); }, 0);
        userPosts.forEach(function (p) { if (p.floor > maxFloor) maxFloor = p.floor; });
        var d = new Date();
        var post = {
          floor: maxFloor + 1,
          user: user,
          face: face,
          ip: '127.0.0.1',
          time: dayKey(d) + ' ' + pad2(d.getHours()) + ':' + pad2(d.getMinutes()),
          text: text
        };
        userPosts.push(post);
        lsSet(KEY, userPosts);
        render(post.floor);
        $('#gbMsg').value = '';
        if (result) result.textContent = '留言成功！谢谢你的脚印 ♡';
        toast('留言已发布，感谢来访！');
      });
    }
  })();

  /* ---------------- 苦力怕宠物 ---------------- */
  (function pet() {
    var creeper = $('#creeper');
    if (!creeper) return;
    var ROWS = [
      'abbbbbaa',
      'bbabbbbb',
      'bkkbbkkb',
      'bkkbbkkb',
      'bbbkkbbb',
      'bbkkkkbb',
      'bbkkkkbb',
      'bbkbbkbb'
    ];
    var PALETTE = { a: '#8fdc5a', b: '#6cc247', k: '#1d2b16' };
    var html = '';
    ROWS.forEach(function (row) {
      row.split('').forEach(function (ch) {
        html += '<span style="background:' + (PALETTE[ch] || '#6cc247') + '"></span>';
      });
    });
    creeper.innerHTML = html;
    creeper.style.gridTemplateRows = 'repeat(8, 1fr)';
    $$('span', creeper).forEach(function (cell) {
      cell.style.display = 'block';
    });

    var busy = false;
    var feed = $('#petFeed');
    var say = $('#petSay');
    function trigger() {
      if (busy) return;
      busy = true;
      creeper.classList.add('shake');
      if (say) say.textContent = 'Sssss… 不要喂 TNT 啊！(╯°□°）╯';
      toast('苦力怕君：要炸啦要炸啦！');
      setTimeout(function () {
        creeper.classList.remove('shake');
        if (say) say.textContent = 'Sssss… 记得备份存档！';
        busy = false;
      }, 2300);
    }
    creeper.addEventListener('click', trigger);
    if (feed) feed.addEventListener('click', trigger);
  })();

  /* ---------------- 千千静听（8-bit 试听） ---------------- */
  (function player() {
    var player = $('#player');
    if (!player) return;
    var TRACKS = [
      { name: 'C418 - Sweden (Minecraft OST)　♡ 献给方块世界', len: 215, tempo: 215, root: 261.63 },
      { name: 'C418 - Minecraft　♡ 那个熟悉的钢琴，8-bit 版', len: 254, tempo: 245, root: 293.66 },
      { name: '周杰伦 - 七里香　♡ 窗外的麻雀，在电线杆上多嘴', len: 299, tempo: 200, root: 261.63 }
    ];
    var MELODY = [0, 7, 12, 7, 3, 10, 15, 10, 5, 12, 17, 12];
    var idx = 0;
    var elapsed = 0;
    var playing = false;
    var audioCtx = null;
    var master = null;
    var noteTimer = null;
    var timeTimer = null;
    var noteStep = 0;

    var stateEl = $('#plState');
    var idxEl = $('#plIdx');
    var songEl = $('#songText');
    var timeEl = $('#plTime');
    var playBtn = $('#plPlay');
    var playlist = $('#playlist');

    function fmt(sec) {
      sec = Math.max(0, Math.floor(sec));
      return pad2(Math.floor(sec / 60)) + ':' + pad2(sec % 60);
    }
    function paintTrack() {
      var t = TRACKS[idx];
      if (songEl) songEl.textContent = t.name + '　　';
      if (idxEl) idxEl.textContent = '曲目 ' + pad2(idx + 1) + ' / ' + pad2(TRACKS.length);
      if (timeEl) timeEl.textContent = fmt(elapsed) + ' / ' + fmt(t.len);
      if (playlist) {
        $$('li', playlist).forEach(function (li, i) {
          li.classList.toggle('active', i === idx);
        });
      }
    }
    function setState(txt) {
      if (stateEl) stateEl.textContent = txt;
    }
    function ensureAudio() {
      if (!audioCtx) {
        var AC = window.AudioContext || window.webkitAudioContext;
        if (!AC) return false;
        audioCtx = new AC();
        master = audioCtx.createGain();
        master.gain.value = 0.55;
        var filter = audioCtx.createBiquadFilter();
        filter.type = 'lowpass';
        filter.frequency.value = 2100;
        master.connect(filter);
        filter.connect(audioCtx.destination);
      }
      if (audioCtx.state === 'suspended') audioCtx.resume();
      return true;
    }
    function beep(freq, dur, type, vol) {
      if (!audioCtx || !master) return;
      var t = audioCtx.currentTime;
      var osc = audioCtx.createOscillator();
      var gain = audioCtx.createGain();
      osc.type = type || 'square';
      osc.frequency.value = freq;
      gain.gain.setValueAtTime(0.0001, t);
      gain.gain.exponentialRampToValueAtTime(vol || 0.045, t + 0.012);
      gain.gain.exponentialRampToValueAtTime(0.0001, t + dur);
      osc.connect(gain);
      gain.connect(master);
      osc.start(t);
      osc.stop(t + dur + 0.02);
    }
    function noteTick() {
      if (!playing) return;
      var t = TRACKS[idx];
      var semi = MELODY[noteStep % MELODY.length];
      var freq = t.root * Math.pow(2, semi / 12);
      beep(freq, 0.17, 'square', 0.04);
      if (noteStep % 4 === 0) {
        beep(t.root / 2, 0.26, 'triangle', 0.035);
      }
      noteStep++;
    }
    function startNoteLoop() {
      clearInterval(noteTimer);
      noteStep = 0;
      noteTick();
      noteTimer = setInterval(noteTick, TRACKS[idx].tempo);
    }
    function stopNoteLoop() { clearInterval(noteTimer); noteTimer = null; }

    function startTimeLoop() {
      clearInterval(timeTimer);
      timeTimer = setInterval(function () {
        if (!playing) return;
        elapsed += 1;
        if (elapsed > TRACKS[idx].len) elapsed = 0;
        paintTrack();
      }, 1000);
    }
    function stopTimeLoop() { clearInterval(timeTimer); timeTimer = null; }

    function play() {
      if (!ensureAudio()) { toast('当前浏览器不支持 WebAudio，播放器只能看不能听~'); return; }
      if (playing) {
        playing = false;
        player.classList.remove('playing');
        stopNoteLoop();
        stopTimeLoop();
        setState('⏸ 暂停');
        if (playBtn) playBtn.textContent = '▶';
        return;
      }
      playing = true;
      player.classList.add('playing');
      setState('▶ 播放中');
      if (playBtn) playBtn.textContent = '⏸';
      startNoteLoop();
      startTimeLoop();
    }
    function stopAll() {
      playing = false;
      player.classList.remove('playing');
      stopNoteLoop();
      stopTimeLoop();
      elapsed = 0;
      setState('■ 已停止');
      if (playBtn) playBtn.textContent = '▶';
      paintTrack();
    }
    function selectTrack(i) {
      idx = (i + TRACKS.length) % TRACKS.length;
      elapsed = 0;
      paintTrack();
      if (playing) {
        startNoteLoop();
        startTimeLoop();
      }
    }

    paintTrack();
    if (playBtn) playBtn.addEventListener('click', play);
    var stopBtn = $('#plStop');
    if (stopBtn) stopBtn.addEventListener('click', function () { stopAll(); toast('播放器已停止'); });
    var prevBtn = $('#plPrev');
    if (prevBtn) prevBtn.addEventListener('click', function () { selectTrack(idx - 1); });
    var nextBtn = $('#plNext');
    if (nextBtn) nextBtn.addEventListener('click', function () { selectTrack(idx + 1); });
    if (playlist) {
      playlist.addEventListener('click', function (e) {
        var li = e.target.closest('li[data-track]');
        if (!li) return;
        selectTrack(parseInt(li.getAttribute('data-track'), 10));
        toast('已切换到：' + TRACKS[idx].name.split('　')[0]);
      });
    }
    // 页面隐藏时暂停音符，避免后台一直响
    document.addEventListener('visibilitychange', function () {
      if (document.hidden && playing) {
        playing = false;
        player.classList.remove('playing');
        stopNoteLoop();
        stopTimeLoop();
        setState('⏸ 暂停');
        if (playBtn) playBtn.textContent = '▶';
      }
    });
  })();

  /* ---------------- 广告关闭 ---------------- */
  (function ad() {
    var ad = $('#floatAd');
    var close = $('#adClose');
    if (!ad || !close) return;
    function bye() { ad.style.display = 'none'; }
    close.addEventListener('click', bye);
    close.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); bye(); }
    });
  })();

  /* ---------------- 导航高亮（滚动时） ---------------- */
  (function navHighlight() {
    var links = $$('.site-nav a[href^="#"]');
    if (!links.length) return;
    var map = {};
    links.forEach(function (a) {
      var id = a.getAttribute('href').slice(1);
      if (id && id !== 'top') map[id] = a;
    });
    var sections = Object.keys(map).map(function (id) { return document.getElementById(id); }).filter(Boolean);
    if (!('IntersectionObserver' in window) || !sections.length) return;
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          links.forEach(function (a) { a.classList.remove('cur'); });
          var a = map[entry.target.id];
          if (a) a.classList.add('cur');
        }
      });
    }, { rootMargin: '-45% 0px -50% 0px', threshold: 0 });
    sections.forEach(function (s) { io.observe(s); });
  })();

})();
