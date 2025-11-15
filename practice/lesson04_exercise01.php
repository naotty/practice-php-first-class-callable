<?php
// Lesson 04 - 練習問題1: バリデーションチェーン (5分)
// 複数のバリデーションを順次実行する Validator を実装してください

// TODO: Validator クラスを作成
// - addRule(callable $rule): self - ルール追加(チェーンメソッド)
// - validate(mixed $value): bool - すべてのルールをチェック


// TODO: ValidationRules クラスを作成
// - notEmpty(string $value): bool
// - minLength(int $min): callable  ※クロージャを返す
// - maxLength(int $max): callable  ※クロージャを返す
// - isEmail(string $value): bool


// 使用例
// $validator = (new Validator())
//     ->addRule(ValidationRules::notEmpty(...))
//     ->addRule(ValidationRules::minLength(5))
//     ->addRule(ValidationRules::maxLength(50))
//     ->addRule(ValidationRules::isEmail(...));

// テストデータ
$tests = [
    'test@example.com' => true,
    'a@b.c' => false, // 5文字未満
    '' => false, // 空
    'invalid-email' => false, // メール形式違反
];

// TODO: テストを実行
// foreach ($tests as $input => $expected) {
//     $result = $validator->validate($input);
//     $status = $result === $expected ? '✅' : '❌';
//     echo "{$status} '{$input}': " . ($result ? 'valid' : 'invalid') . "\n";
// }
