<?php
declare(strict_types=1);

/**
 * 输出安全的 HTML 文本
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * 把数字拆成 LED 计数器需要的单个数字
 *
 * @return array<int, string>
 */
function counter_digits(string $digits): array
{
    return str_split(str_pad($digits, 1, '0', STR_PAD_LEFT));
}
