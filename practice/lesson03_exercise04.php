<?php
// Lesson 03 - 練習問題4: チャレンジ (2分)
// 次のコードの実行結果を予想してください

class Transform {
    public static function process(string $text): string {
        return strtoupper(trim($text));
    }
}

$data = ['  hello  ', '  world  ', '  php  '];
$result = array_map(Transform::process(...), $data);
print_r($result);

// 予想:
//
//
//
