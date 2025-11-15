<?php
// Lesson 01 - 練習問題1: 基本 (3分)
// 次のコードを第一級callable構文に書き換えてください

function square(int $n): int {
    return $n * $n;
}

// ❌ 従来の方法
$func = 'square';
echo $func(4); // 16
