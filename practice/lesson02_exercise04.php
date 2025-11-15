<?php
// Lesson 02 - 練習問題4: チャレンジ (2分)
// 次のコードの出力は何でしょうか？
// 実行する前に予想してから実行してください

class Counter {
    private int $count = 0;

    public function increment(): int {
        return ++$this->count;
    }
}

$counter = new Counter();
$inc = $counter->increment(...);

echo $inc() . "\n";
echo $inc() . "\n";
echo $inc() . "\n";

// 予想:
//
//
//
