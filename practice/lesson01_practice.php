<?php
// Lesson 01 写経タイム: ここにコードを書いてください

// 1. 組み込み関数を変数に格納
$trimmer = trim(...);
$text = ' hoge world!! ';
echo $trimmer($text);
echo PHP_EOL;

// 2. 自作関数を変数に格納
function double(int $n): int {
    return $n * 2;
}

$doubler = double(...);
echo $doubler(5);
echo PHP_EOL;

// 3. 複数の関数を配列に格納
$formatters = [
    'upper' => strtoupper(...),
    'lower' => strtolower(...),
    'capitalize' => ucfirst(...),    
];

$text = 'hoge world';
foreach ($formatters as $name => $formatter) {
    echo "{$name}: {$formatter($text)}" . PHP_EOL;
}

