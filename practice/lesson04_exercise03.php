<?php
// Lesson 04 - 練習問題3: パフォーマンス問題 ⚠️ (3分)
// 次のコードのパフォーマンス問題を指摘してください

class Heavy {
    public static function process(int $n): int {
        // sleep(1); // 重い処理のシミュレーション(コメントアウト)
        return $n * 2;
    }
}

$numbers = range(1, 10); // 100だと遅いので10に変更

// このコードは遅い
foreach ($numbers as $n) {
    $callable = Heavy::process(...); // ループ内で毎回生成
    echo $callable($n) . "\n";
}

// TODO: 上記のコードの問題点を指摘し、修正してください
