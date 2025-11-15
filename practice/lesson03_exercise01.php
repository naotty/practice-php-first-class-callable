<?php
// Lesson 03 - 練習問題1: 基本 (3分)
// 次のコードを第一級callable構文に書き換えてください

class Helper {
    public static function double(int $n): int {
        return $n * 2;
    }
}

$numbers = [1, 2, 3, 4, 5];

// ❌ 従来の方法
$doubled = array_map([Helper::class, 'double'], $numbers);
print_r($doubled);
