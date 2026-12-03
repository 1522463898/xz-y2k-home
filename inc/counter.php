<?php
declare(strict_types=1);

/**
 * 文件锁计数器（PHP 服务端）
 * ------------------------------------------------------------
 * - 不需要数据库，数据存在 data/counter.json
 * - 需要 PHP 对 data/ 目录有写权限；不可写时自动降级为本地 localStorage
 * - 用 flock 防止并发写坏 JSON
 */
function xz_counter(?bool &$ok = null): array
{
    $ok = false;

    $dir = dirname(__DIR__) . '/data';
    $file = $dir . '/counter.json';
    $today = date('Y-m-d');

    $defaults = [
        'total'  => 52018,
        'today'  => 128,
        'date'   => $today,
        'online' => random_int(26, 48),
    ];

    if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
        return $defaults;
    }

    $fp = @fopen($file, 'c+');
    if ($fp === false) {
        return $defaults;
    }

    if (!flock($fp, LOCK_EX)) {
        fclose($fp);
        return $defaults;
    }

    $raw = stream_get_contents($fp);
    $data = json_decode($raw !== false ? $raw : '', true);
    if (!is_array($data)) {
        $data = $defaults;
    }

    $data['total'] = max(0, (int) ($data['total'] ?? 52018)) + 1;
    if (($data['date'] ?? '') !== $today) {
        $data['today'] = 1;
        $data['date'] = $today;
    } else {
        $data['today'] = max(0, (int) ($data['today'] ?? 0)) + 1;
    }
    $data['online'] = random_int(26, 48);

    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    if ($json !== false) {
        ftruncate($fp, 0);
        rewind($fp);
        if (fwrite($fp, $json) !== false) {
            fflush($fp);
            $ok = true;
        }
    }

    flock($fp, LOCK_UN);
    fclose($fp);

    return [
        'total'  => (int) $data['total'],
        'today'  => (int) $data['today'],
        'date'   => (string) $data['date'],
        'online' => (int) $data['online'],
    ];
}
