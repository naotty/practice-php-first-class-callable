# 第一級callable入門 - Lesson 02: インスタンスメソッド編

**所要時間: 15分**
**対象: PHP 8.1以降を使う個人開発者**
**前提: Lesson 01を完了していること**

---

## このレッスンで学ぶこと

- インスタンスメソッドを第一級callableにする方法
- 配列構文との違い
- 実用的なユースケース

---

## インスタンスメソッドの第一級callable化

### 従来の方法(配列構文)

```php
<?php
class Greeter {
    public function hello(string $name): string {
        return "Hello, {$name}!";
    }
}

$greeter = new Greeter();

// ❌ 従来: 配列で[オブジェクト, メソッド名]を指定
$method = [$greeter, 'hello'];
echo $method('Alice'); // Hello, Alice!

// 問題点:
// ❌ メソッド名が文字列なのでタイポに弱い
// ❌ IDEの補完が効きにくい
```

### 第一級callable構文

```php
<?php
class Greeter {
    public function hello(string $name): string {
        return "Hello, {$name}!";
    }
}

$greeter = new Greeter();

// ✅ 新しい方法: オブジェクト->メソッド名(...)
$method = $greeter->hello(...);
echo $method('Alice'); // Hello, Alice!
```

---

## 基本構文

```php
<?php
// パターン: $オブジェクト->メソッド名(...)
$callable = $object->method(...);
```

---

## 実用例: バリデーター

個人開発でよく使うバリデーターの例:

```php
<?php
class Validator {
    private int $minLength;

    public function __construct(int $minLength = 3) {
        $this->minLength = $minLength;
    }

    public function validateEmail(string $email): bool {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public function validateLength(string $text): bool {
        return strlen($text) >= $this->minLength;
    }

    public function validateNotEmpty(string $text): bool {
        return trim($text) !== '';
    }
}

// 使用例
$validator = new Validator(5);

$rules = [
    'email' => $validator->validateEmail(...),
    'length' => $validator->validateLength(...),
    'not_empty' => $validator->validateNotEmpty(...),
];

// テストデータ
$tests = [
    ['email', 'test@example.com', true],
    ['email', 'invalid-email', false],
    ['length', 'hello', true],
    ['length', 'hi', false],
    ['not_empty', 'text', true],
    ['not_empty', '   ', false],
];

foreach ($tests as [$rule, $input, $expected]) {
    $result = $rules[$rule]($input);
    $status = $result === $expected ? '✅' : '❌';
    echo "{$status} {$rule}('{$input}'): " . ($result ? 'valid' : 'invalid') . "\n";
}
```

---

## 写経タイム (5分)

次のコードを実際に書いて動かしてみましょう:

```php
<?php
// ファイル名: lesson02_practice.php

class Calculator {
    private float $taxRate;

    public function __construct(float $taxRate = 0.1) {
        $this->taxRate = $taxRate;
    }

    public function addTax(float $price): float {
        return $price * (1 + $this->taxRate);
    }

    public function removeTax(float $priceWithTax): float {
        return $priceWithTax / (1 + $this->taxRate);
    }

    public function calculateDiscount(float $price, float $rate): float {
        return $price * (1 - $rate);
    }
}

// 消費税10%の計算機
$calc = new Calculator(0.1);

// メソッドをcallableとして取得
$addTax = $calc->addTax(...);
$removeTax = $calc->removeTax(...);

echo "税抜1000円 → 税込: " . $addTax(1000) . "円\n";     // 1100
echo "税込1100円 → 税抜: " . $removeTax(1100) . "円\n";  // 1000

// 配列で管理
$operations = [
    'add_tax' => $calc->addTax(...),
    'remove_tax' => $calc->removeTax(...),
];

$price = 1500;
foreach ($operations as $name => $operation) {
    echo "{$name}: {$operation($price)}\n";
}
```

---

## 練習問題

### 問題1: 基本 (3分)

次のコードを第一級callable構文に書き換えてください:

```php
<?php
class StringFormatter {
    public function toUpperCase(string $text): string {
        return strtoupper($text);
    }
}

$formatter = new StringFormatter();

// ❌ 従来の方法
$func = [$formatter, 'toUpperCase'];
echo $func('hello'); // HELLO
```

<details>
<summary>解答</summary>

```php
<?php
class StringFormatter {
    public function toUpperCase(string $text): string {
        return strtoupper($text);
    }
}

$formatter = new StringFormatter();

// ✅ 第一級callable構文
$func = $formatter->toUpperCase(...);
echo $func('hello'); // HELLO
```

</details>

---

### 問題2: 実践 (7分)

ユーザー登録処理で使う `UserService` クラスを作成してください:

**要件:**
- `sanitizeEmail(string $email): string` - メールアドレスをトリム+小文字化
- `sanitizeUsername(string $username): string` - ユーザー名をトリム
- `hashPassword(string $password): string` - パスワードをハッシュ化(今回は簡易的に `md5` でOK)
- 各メソッドをcallableとして配列に格納
- サンプルデータで動作確認

<details>
<summary>解答例</summary>

```php
<?php
class UserService {
    public function sanitizeEmail(string $email): string {
        return strtolower(trim($email));
    }

    public function sanitizeUsername(string $username): string {
        return trim($username);
    }

    public function hashPassword(string $password): string {
        // 本番環境では password_hash() を使用
        return md5($password);
    }
}

$service = new UserService();

$sanitizers = [
    'email' => $service->sanitizeEmail(...),
    'username' => $service->sanitizeUsername(...),
    'password' => $service->hashPassword(...),
];

// テストデータ
$userData = [
    'email' => '  User@Example.COM  ',
    'username' => '  alice123  ',
    'password' => 'secret',
];

echo "=== サニタイズ前 ===\n";
print_r($userData);

echo "\n=== サニタイズ後 ===\n";
foreach ($userData as $field => $value) {
    if (isset($sanitizers[$field])) {
        $userData[$field] = $sanitizers[$field]($value);
    }
}
print_r($userData);
```

</details>

---

### 問題3: デバッグ問題 ⚠️ (3分)

次のコードには古い処理が含まれています。見つけて修正してください:

```php
<?php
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
```

<details>
<summary>解答</summary>

```php
<?php
class Logger {
    public function log(string $message): void {
        echo "[LOG] {$message}\n";
    }

    public function error(string $message): void {
        echo "[ERROR] {$message}\n";
    }
}

$logger = new Logger();

// 問題点1: array() は古い配列構文
// 問題点2: 配列構文自体が古い callable 指定方法

// ✅ 修正版: 第一級callable構文
$logFunc = $logger->log(...);
$errorFunc = $logger->error(...);

$logFunc('Application started');
$errorFunc('Something went wrong');
```

**学び**:
- `array()` → `[]` (PHP 5.4以降)
- `[$obj, 'method']` → `$obj->method(...)` (PHP 8.1以降)

</details>

---

### 問題4: チャレンジ (2分)

次のコードの出力は何でしょうか？

```php
<?php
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
```

<details>
<summary>解答</summary>

```
1
2
3
```

**解説**: callableは参照を保持するため、同じオブジェクトの状態を更新し続けます。

</details>

---

## まとめ

✅ **インスタンスメソッド** = `$object->method(...)`
✅ **オブジェクトの状態を保持**したまま callable化できる
✅ **実用例**: バリデーター、サニタイザー、ロガーなど

---

## 次のレッスンへ

Lesson 03では、**静的メソッド**と**高階関数での活用**を学びます。

**お疲れ様でした！ 🎉**
