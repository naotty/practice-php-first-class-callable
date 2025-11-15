<?php
// Lesson 03 - 練習問題3: デバッグ問題 ⚠️ (3分)
// 次のコードには誤った処理が含まれています。見つけて修正してください

class Calculator {
    public static function add(int $a, int $b): int {
        return $a + $b;
    }
}

$numbers = [1, 2, 3, 4, 5];

// 各要素に10を足したい
$result = array_map(Calculator::add(...), $numbers);
print_r($result);
