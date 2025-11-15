<?php
// Lesson 03 - 練習問題2: 実践 (7分)
// 商品データを処理する ProductFilter クラスを作成してください

// TODO: ProductFilter クラスを作成
// - isInStock(array $product): bool - 在庫があるか判定
// - isPremium(array $product): bool - プレミアム商品か判定(価格が10000以上)
// - getName(array $product): string - 商品名を取得


// サンプルデータ
$products = [
    ['name' => 'Laptop', 'price' => 50000, 'stock' => 5],
    ['name' => 'Mouse', 'price' => 2000, 'stock' => 0],
    ['name' => 'Keyboard', 'price' => 15000, 'stock' => 3],
    ['name' => 'USB Cable', 'price' => 500, 'stock' => 10],
];

// TODO: 在庫あり商品をフィルタ
echo "在庫あり: ";
// ここにコードを書く

// TODO: プレミアム商品をフィルタ
echo "\nプレミアム: ";
// ここにコードを書く

// TODO: 在庫ありのプレミアム商品をフィルタ
echo "\n在庫あり&プレミアム: ";
// ここにコードを書く
