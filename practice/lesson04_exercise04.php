<?php
// Lesson 04 - 練習問題4: 実践チャレンジ (2分)
// 次の要件を満たすコードを書いてください

// TODO: Transformer クラスを作成
// - 複数の変換処理をチェーンで適用できる
// - add(callable $transformer): self
// - transform(string $input): string


// TODO: StringTransformers クラスを作成
// - trim(string $s): string
// - uppercase(string $s): string
// - replaceSpaces(string $s): string - スペースをアンダースコアに


// テストデータ
$input = "  Hello World  ";
// 期待する出力: "HELLO_WORLD"

// TODO: Transformerを使って変換処理を実装
