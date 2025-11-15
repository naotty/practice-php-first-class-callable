<?php
// Lesson 04 - 練習問題2: デバッグ問題 ⚠️ (5分)
// 次のコードには古い処理が含まれています。すべて見つけて修正してください

class OldStyle {
    public function processData($data) {
        return strtoupper($data);
    }

    public static function formatData($data) {
        return trim($data);
    }
}

$processor = new OldStyle();
$data = ['  hello  ', '  world  '];

// 古い書き方が複数含まれている
$step1 = array_map(array($processor, 'processData'), $data);
$step2 = array_map('OldStyle::formatData', $step1);

print_r($step2);
