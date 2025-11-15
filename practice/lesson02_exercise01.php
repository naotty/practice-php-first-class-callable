<?php
// Lesson 02 - 練習問題1: 基本 (3分)
// 次のコードを第一級callable構文に書き換えてください

class StringFormatter {
    public function toUpperCase(string $text): string {
        return strtoupper($text);
    }
}

$formatter = new StringFormatter();

// ❌ 従来の方法
$func = [$formatter, 'toUpperCase'];
echo $func('hello'); // HELLO
