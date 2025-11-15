<?php
// Lesson 02 - 練習問題2: 実践 (7分)
// ユーザー登録処理で使う UserService クラスを作成してください

// TODO: UserService クラスを作成
// - sanitizeEmail(string $email): string - メールアドレスをトリム+小文字化
// - sanitizeUsername(string $username): string - ユーザー名をトリム
// - hashPassword(string $password): string - パスワードをハッシュ化(md5でOK)


// TODO: 各メソッドをcallableとして配列に格納


// テストデータ
$userData = [
    'email' => '  User@Example.COM  ',
    'username' => '  alice123  ',
    'password' => 'secret',
];

// TODO: サニタイズ処理を実装
echo "=== サニタイズ前 ===\n";
print_r($userData);

echo "\n=== サニタイズ後 ===\n";
// ここにコードを書く
