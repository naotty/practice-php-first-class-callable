<?php
// Lesson 02 - 練習問題3: デバッグ問題 ⚠️ (3分)
// 次のコードには古い処理が含まれています。見つけて修正してください

class Logger {
    public function log(string $message): void {
        echo "[LOG] {$message}\n";
    }

    public function error(string $message): void {
        echo "[ERROR] {$message}\n";
    }
}

$logger = new Logger();

// このコードは動くが、古い書き方が含まれている
$logFunc = [$logger, 'log'];
$errorFunc = array($logger, 'error'); // この行に注目

$logFunc('Application started');
$errorFunc('Something went wrong');
