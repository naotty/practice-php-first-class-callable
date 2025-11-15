<?php
// Lesson 01 - 練習問題3: デバッグ問題 ⚠️ (2分)
// 次のコードにはバグがあります。見つけて修正してください

function addTax(float $price): float {
    return $price * 1.1;
}

// このコードは動きません
$calculator = 'add_tax';
echo $calculator(1000); // エラー!
