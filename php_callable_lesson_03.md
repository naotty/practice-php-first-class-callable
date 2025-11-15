# 第一級callable入門 - Lesson 03: 静的メソッド&高階関数編

**所要時間: 15分**
**対象: PHP 8.1以降を使う個人開発者**
**前提: Lesson 01, 02を完了していること**

---

## このレッスンで学ぶこと

- 静的メソッドを第一級callableにする方法
- `array_map`、`array_filter`での活用
- 実践的な配列処理パターン

---

## 静的メソッドの第一級callable化

### 従来の方法

```php
<?php
class Math {
    public static function square(int $n): int {
        return $n * $n;
    }

    public static function cube(int $n): int {
        return $n * $n * $n;
    }
}

// ❌ 従来の方法1: 文字列
$func = 'Math::square';
echo $func(5); // 25

// ❌ 従来の方法2: 配列
$func = [Math::class, 'square'];
echo $func(5); // 25
```

### 第一級callable構文

```php
<?php
class Math {
    public static function square(int $n): int {
        return $n * $n;
    }

    public static function cube(int $n): int {
        return $n * $n * $n;
    }
}

// ✅ 新しい方法: クラス名::メソッド名(...)
$func = Math::square(...);
echo $func(5); // 25
```

---

## 基本構文

```php
<?php
// パターン: クラス名::メソッド名(...)
$callable = ClassName::methodName(...);
```

---

## 高階関数での活用

### array_map との組み合わせ

```php
<?php
class StringHelper {
    public static function truncate(string $text, int $length = 10): string {
        return strlen($text) > $length
            ? substr($text, 0, $length) . '...'
            : $text;
    }

    public static function addPrefix(string $text): string {
        return ">> {$text}";
    }
}

$texts = [
    'Hello',
    'This is a very long message',
    'Short',
];

// 従来の方法
$truncated = array_map([StringHelper::class, 'truncate'], $texts);

// ✅ 第一級callable構文
$truncated = array_map(StringHelper::truncate(...), $texts);

print_r($truncated);
// ['Hello', 'This is a ...', 'Short']
```

### array_filter との組み合わせ

```php
<?php
class Validator {
    public static function isPositive(int $n): bool {
        return $n > 0;
    }

    public static function isEven(int $n): bool {
        return $n % 2 === 0;
    }

    public static function isInRange(int $n): bool {
        return $n >= 10 && $n <= 100;
    }
}

$numbers = [-5, 0, 3, 10, 15, 42, 105];

// 正の数のみ
$positive = array_filter($numbers, Validator::isPositive(...));
print_r($positive); // [3, 10, 15, 42, 105]

// 偶数のみ
$even = array_filter($numbers, Validator::isEven(...));
print_r($even); // [0, 10, 42]

// 範囲内のみ
$inRange = array_filter($numbers, Validator::isInRange(...));
print_r($inRange); // [10, 15, 42]
```

---

## 写経タイム (5分)

次のコードを実際に書いて動かしてみましょう:

```php
<?php
// ファイル名: lesson03_practice.php

class DataProcessor {
    public static function normalizePrice(float $price): float {
        return round($price, 2);
    }

    public static function convertToYen(float $dollar): float {
        return $dollar * 150; // 1ドル=150円と仮定
    }

    public static function formatPrice(float $price): string {
        return '¥' . number_format($price);
    }
}

// ドル建ての価格データ
$pricesInDollar = [10.5, 25.99, 99.999, 5.1];

// パイプライン処理
$step1 = array_map(DataProcessor::convertToYen(...), $pricesInDollar);
echo "Step1 (円換算): ";
print_r($step1);

$step2 = array_map(DataProcessor::normalizePrice(...), $step1);
echo "Step2 (正規化): ";
print_r($step2);

$step3 = array_map(DataProcessor::formatPrice(...), $step2);
echo "Step3 (フォーマット): ";
print_r($step3);
```

---

## 練習問題

### 問題1: 基本 (3分)

次のコードを第一級callable構文に書き換えてください:

```php
<?php
class Helper {
    public static function double(int $n): int {
        return $n * 2;
    }
}

$numbers = [1, 2, 3, 4, 5];

// ❌ 従来の方法
$doubled = array_map([Helper::class, 'double'], $numbers);
print_r($doubled);
```

<details>
<summary>解答</summary>

```php
<?php
class Helper {
    public static function double(int $n): int {
        return $n * 2;
    }
}

$numbers = [1, 2, 3, 4, 5];

// ✅ 第一級callable構文
$doubled = array_map(Helper::double(...), $numbers);
print_r($doubled); // [2, 4, 6, 8, 10]
```

</details>

---

### 問題2: 実践 (7分)

商品データを処理する `ProductFilter` クラスを作成してください:

**要件:**
- `isInStock(array $product): bool` - 在庫があるか判定
- `isPremium(array $product): bool` - プレミアム商品か判定(価格が10000以上)
- `getName(array $product): string` - 商品名を取得
- サンプルデータで各フィルタを適用

**サンプルデータ:**
```php
$products = [
    ['name' => 'Laptop', 'price' => 50000, 'stock' => 5],
    ['name' => 'Mouse', 'price' => 2000, 'stock' => 0],
    ['name' => 'Keyboard', 'price' => 15000, 'stock' => 3],
    ['name' => 'USB Cable', 'price' => 500, 'stock' => 10],
];
```

<details>
<summary>解答例</summary>

```php
<?php
class ProductFilter {
    public static function isInStock(array $product): bool {
        return $product['stock'] > 0;
    }

    public static function isPremium(array $product): bool {
        return $product['price'] >= 10000;
    }

    public static function getName(array $product): string {
        return $product['name'];
    }
}

$products = [
    ['name' => 'Laptop', 'price' => 50000, 'stock' => 5],
    ['name' => 'Mouse', 'price' => 2000, 'stock' => 0],
    ['name' => 'Keyboard', 'price' => 15000, 'stock' => 3],
    ['name' => 'USB Cable', 'price' => 500, 'stock' => 10],
];

// 在庫あり商品
$inStock = array_filter($products, ProductFilter::isInStock(...));
echo "在庫あり: ";
print_r(array_map(ProductFilter::getName(...), $inStock));
// ['Laptop', 'Keyboard', 'USB Cable']

// プレミアム商品
$premium = array_filter($products, ProductFilter::isPremium(...));
echo "プレミアム: ";
print_r(array_map(ProductFilter::getName(...), $premium));
// ['Laptop', 'Keyboard']

// 在庫ありのプレミアム商品
$premiumInStock = array_filter(
    $products,
    fn($p) => ProductFilter::isInStock($p) && ProductFilter::isPremium($p)
);
echo "在庫あり&プレミアム: ";
print_r(array_map(ProductFilter::getName(...), $premiumInStock));
// ['Laptop', 'Keyboard']
```

</details>

---

### 問題3: デバッグ問題 ⚠️ (3分)

次のコードには誤った処理が含まれています。見つけて修正してください:

```php
<?php
class Calculator {
    public static function add(int $a, int $b): int {
        return $a + $b;
    }
}

$numbers = [1, 2, 3, 4, 5];

// 各要素に10を足したい
$result = array_map(Calculator::add(...), $numbers);
print_r($result);
```

<details>
<summary>解答</summary>

```php
<?php
class Calculator {
    public static function add(int $a, int $b): int {
        return $a + $b;
    }

    // 追加: 単一引数版のメソッド
    public static function addTen(int $n): int {
        return $n + 10;
    }
}

$numbers = [1, 2, 3, 4, 5];

// 問題点: add() は2つの引数が必要だが、array_map は1つしか渡さない

// 修正1: 専用メソッドを作る
$result = array_map(Calculator::addTen(...), $numbers);
print_r($result); // [11, 12, 13, 14, 15]

// 修正2: クロージャを使う
$result = array_map(fn($n) => Calculator::add($n, 10), $numbers);
print_r($result); // [11, 12, 13, 14, 15]

// 修正3: アロー関数と第一級callableの組み合わせ
$addTen = fn($n) => Calculator::add($n, 10);
$result = array_map($addTen, $numbers);
print_r($result); // [11, 12, 13, 14, 15]
```

**学び**: 第一級callableは引数の数を変更できない。必要に応じてラッパー関数を作る。

</details>

---

### 問題4: チャレンジ (2分)

次のコードの実行結果を予想してください:

```php
<?php
class Transform {
    public static function process(string $text): string {
        return strtoupper(trim($text));
    }
}

$data = ['  hello  ', '  world  ', '  php  '];
$result = array_map(Transform::process(...), $data);
print_r($result);
```

<details>
<summary>解答</summary>

```
Array
(
    [0] => HELLO
    [1] => WORLD
    [2] => PHP
)
```

**解説**: 各要素に対して `trim` → `strtoupper` が適用される。

</details>

---

## 実践パターン: 複数フィルタの組み合わせ

```php
<?php
class UserFilter {
    public static function isActive(array $user): bool {
        return $user['active'] === true;
    }

    public static function isAdmin(array $user): bool {
        return $user['role'] === 'admin';
    }

    public static function hasEmail(array $user): bool {
        return !empty($user['email']);
    }
}

$users = [
    ['name' => 'Alice', 'active' => true, 'role' => 'admin', 'email' => 'alice@example.com'],
    ['name' => 'Bob', 'active' => false, 'role' => 'user', 'email' => 'bob@example.com'],
    ['name' => 'Charlie', 'active' => true, 'role' => 'user', 'email' => ''],
    ['name' => 'Dave', 'active' => true, 'role' => 'admin', 'email' => 'dave@example.com'],
];

// フィルタを組み合わせる
$filters = [
    UserFilter::isActive(...),
    UserFilter::isAdmin(...),
    UserFilter::hasEmail(...),
];

$result = $users;
foreach ($filters as $filter) {
    $result = array_filter($result, $filter);
}

echo "アクティブな管理者(メールあり): \n";
print_r(array_column($result, 'name')); // ['Alice', 'Dave']
```

---

## まとめ

✅ **静的メソッド** = `ClassName::method(...)`
✅ **高階関数**(`array_map`, `array_filter`)で威力を発揮
✅ **複数フィルタの組み合わせ**でデータ処理が簡潔に

---

## 次のレッスンへ

Lesson 04では、**実践的なユースケース**と**アンチパターン**を学びます。

**お疲れ様でした！ 🎉**
