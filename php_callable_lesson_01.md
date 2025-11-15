# 第一級callable入門 - Lesson 01: 基礎編

**所要時間: 15分**
**対象: PHP 8.1以降を使う個人開発者**

---

## このレッスンで学ぶこと

- 第一級callableとは何か
- なぜ必要なのか
- 関数を変数に格納する方法

---

## 第一級callableとは？

PHP 8.1で導入された**関数やメソッドへの参照を作る新しい構文**です。

### 従来の問題点

```php
<?php
// 従来: 文字列で関数名を指定
$func = 'strlen';
echo $func('hello'); // 5

// 問題点:
// ❌ タイポしてもエラーにならない(実行時まで)
$func = 'strln'; // typo!
// ❌ IDEの補完が効かない
// ❌ リファクタリングで関数名が変わっても追従できない
```

### 第一級callableの解決策

```php
<?php
// 新しい方法: callable参照を作る
$func = strlen(...);
echo $func('hello'); // 5

// メリット:
// ✅ 存在しない関数を指定するとエラー
// ✅ IDEの補完が効く
// ✅ リファクタリング時に自動で追従
```

---

## 基本構文: 関数編

関数名の後に `(...)` を付けるだけです:

```php
<?php
// パターン: 関数名(...)
$callable = 関数名(...);
```

### 実践例

```php
<?php
// 例1: 組み込み関数
$upper = strtoupper(...);
echo $upper('hello'); // HELLO

// 例2: ユーザー定義関数
function greet(string $name): string {
    return "Hello, {$name}!";
}

$greeter = greet(...);
echo $greeter('Alice'); // Hello, Alice!
```

---

## 写経タイム (5分)

次のコードを実際に書いて動かしてみましょう:

```php
<?php
// ファイル名: lesson01_practice.php

// 1. 組み込み関数を変数に格納
$trimmer = trim(...);
$text = "  hello world  ";
echo $trimmer($text); // "hello world"
echo "\n";

// 2. 自作関数を変数に格納
function double(int $n): int {
    return $n * 2;
}

$doubler = double(...);
echo $doubler(5); // 10
echo "\n";

// 3. 複数の関数を配列に格納
$formatters = [
    'upper' => strtoupper(...),
    'lower' => strtolower(...),
    'capitalize' => ucfirst(...),
];

$text = 'hello world';
foreach ($formatters as $name => $formatter) {
    echo "{$name}: {$formatter($text)}\n";
}
// upper: HELLO WORLD
// lower: hello world
// capitalize: Hello world
```

---

## 練習問題

### 問題1: 基本 (3分)

次のコードを第一級callable構文に書き換えてください:

```php
<?php
function square(int $n): int {
    return $n * $n;
}

// ❌ 従来の方法
$func = 'square';
echo $func(4); // 16
```

<details>
<summary>解答</summary>

```php
<?php
function square(int $n): int {
    return $n * $n;
}

// ✅ 第一級callable構文
$func = square(...);
echo $func(4); // 16
```

</details>

---

### 問題2: 応用 (5分)

温度変換関数を作成し、callable配列で管理してください:

**要件:**
- 摂氏→華氏変換関数 `celsiusToFahrenheit`
- 華氏→摂氏変換関数 `fahrenheitToCelsius`
- 配列 `$converters` に格納
- 配列から取り出して実行

<details>
<summary>解答例</summary>

```php
<?php
function celsiusToFahrenheit(float $celsius): float {
    return ($celsius * 9/5) + 32;
}

function fahrenheitToCelsius(float $fahrenheit): float {
    return ($fahrenheit - 32) * 5/9;
}

$converters = [
    'c_to_f' => celsiusToFahrenheit(...),
    'f_to_c' => fahrenheitToCelsius(...),
];

// 使用例
echo $converters['c_to_f'](100); // 212 (水の沸点)
echo "\n";
echo $converters['f_to_c'](32);  // 0 (水の氷点)
```

</details>

---

### 問題3: デバッグ問題 ⚠️ (2分)

次のコードにはバグがあります。見つけて修正してください:

```php
<?php
function addTax(float $price): float {
    return $price * 1.1;
}

// このコードは動きません
$calculator = 'add_tax';
echo $calculator(1000); // エラー!
```

<details>
<summary>解答</summary>

```php
<?php
function addTax(float $price): float {
    return $price * 1.1;
}

// 問題点: 関数名はキャメルケースなのにスネークケースで指定している
// 修正1: 文字列を正しい関数名に修正
$calculator = 'addTax';
echo $calculator(1000); // 1100

// 修正2: 第一級callable構文を使う(推奨)
$calculator = addTax(...);
echo $calculator(1000); // 1100
```

**学び**: 文字列指定はタイポに弱い。第一級callable構文なら存在チェックされる！

</details>

---

## まとめ

✅ **第一級callable構文** = `関数名(...)`
✅ **メリット**: 型安全、IDE補完、リファクタリング対応
✅ **使いどころ**: 関数を値として扱いたいとき

---

## 次のレッスンへ

Lesson 02では、**クラスメソッド**を第一級callableとして扱う方法を学びます。

**お疲れ様でした！ 🎉**
