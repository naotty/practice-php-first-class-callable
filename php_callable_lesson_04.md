# 第一級callable入門 - Lesson 04: 実践パターン&アンチパターン編

**所要時間: 15分**
**対象: PHP 8.1以降を使う個人開発者**
**前提: Lesson 01, 02, 03を完了していること**

---

## このレッスンで学ぶこと

- 実践的なユースケース
- やってはいけないアンチパターン
- パフォーマンスの考慮点

---

## 実践ユースケース1: イベントリスナー

個人開発でよく使うイベントシステム:

```php
<?php
class Event {
    private array $listeners = [];

    public function on(string $event, callable $listener): void {
        $this->listeners[$event][] = $listener;
    }

    public function trigger(string $event, mixed $data = null): void {
        if (!isset($this->listeners[$event])) {
            return;
        }

        foreach ($this->listeners[$event] as $listener) {
            $listener($data);
        }
    }
}

class Logger {
    public function logInfo(string $message): void {
        echo "[INFO] {$message}\n";
    }

    public function logError(string $message): void {
        echo "[ERROR] {$message}\n";
    }
}

class Mailer {
    public static function sendNotification(string $message): void {
        echo "[EMAIL] {$message}\n";
    }
}

// 使用例
$event = new Event();
$logger = new Logger();

// リスナー登録
$event->on('user.created', $logger->logInfo(...));
$event->on('user.created', Mailer::sendNotification(...));
$event->on('error', $logger->logError(...));

// イベント発火
$event->trigger('user.created', 'New user: Alice');
$event->trigger('error', 'Database connection failed');
```

---

## 実践ユースケース2: コマンドパターン

```php
<?php
class CommandRunner {
    private array $commands = [];

    public function register(string $name, callable $command): void {
        $this->commands[$name] = $command;
    }

    public function run(string $name, array $args = []): mixed {
        if (!isset($this->commands[$name])) {
            throw new Exception("Command not found: {$name}");
        }

        return ($this->commands[$name])(...$args);
    }

    public function listCommands(): array {
        return array_keys($this->commands);
    }
}

class DatabaseCommands {
    public function migrate(): string {
        return "Running migrations...";
    }

    public function seed(): string {
        return "Seeding database...";
    }

    public static function backup(): string {
        return "Creating backup...";
    }
}

// 使用例
$runner = new CommandRunner();
$db = new DatabaseCommands();

// コマンド登録
$runner->register('db:migrate', $db->migrate(...));
$runner->register('db:seed', $db->seed(...));
$runner->register('db:backup', DatabaseCommands::backup(...));

// コマンド実行
echo $runner->run('db:migrate') . "\n";
echo $runner->run('db:seed') . "\n";
echo $runner->run('db:backup') . "\n";

echo "Available commands: " . implode(', ', $runner->listCommands()) . "\n";
```

---

## 写経タイム (5分)

次のコードを実際に書いて動かしてみましょう:

```php
<?php
// ファイル名: lesson04_practice.php

// パイプラインパターン
class Pipeline {
    private array $stages = [];

    public function pipe(callable $stage): self {
        $this->stages[] = $stage;
        return $this;
    }

    public function process(mixed $input): mixed {
        $result = $input;
        foreach ($this->stages as $stage) {
            $result = $stage($result);
        }
        return $result;
    }
}

class TextProcessor {
    public static function trim(string $text): string {
        return trim($text);
    }

    public static function lowercase(string $text): string {
        return strtolower($text);
    }

    public static function removeSpaces(string $text): string {
        return str_replace(' ', '', $text);
    }

    public static function addPrefix(string $text): string {
        return "processed_{$text}";
    }
}

// パイプライン構築
$pipeline = (new Pipeline())
    ->pipe(TextProcessor::trim(...))
    ->pipe(TextProcessor::lowercase(...))
    ->pipe(TextProcessor::removeSpaces(...))
    ->pipe(TextProcessor::addPrefix(...));

// テスト
$input = "  Hello World  ";
$output = $pipeline->process($input);
echo "Input: '{$input}'\n";
echo "Output: '{$output}'\n"; // processed_helloworld
```

---

## アンチパターン集

### ❌ アンチパターン1: 不必要な複雑化

```php
<?php
// 悪い例: シンプルな処理に callable を使う
class Bad {
    public static function addOne(int $n): int {
        return $n + 1;
    }
}

$func = Bad::addOne(...);
echo $func(5); // 6

// 良い例: 直接呼び出す
echo Bad::addOne(5); // 6

// callable が適切な場合:
$numbers = [1, 2, 3];
$result = array_map(Bad::addOne(...), $numbers); // これはOK
```

### ❌ アンチパターン2: 引数不一致

```php
<?php
class Wrong {
    // 2つの引数が必要
    public static function add(int $a, int $b): int {
        return $a + $b;
    }
}

$numbers = [1, 2, 3];

// エラー: array_map は1つの引数しか渡さない
// $result = array_map(Wrong::add(...), $numbers); // エラー!

// 修正: ラッパーを使う
$result = array_map(fn($n) => Wrong::add($n, 10), $numbers);
print_r($result); // [11, 12, 13]
```

### ❌ アンチパターン3: 循環参照

```php
<?php
class Circular {
    private array $callbacks = [];

    public function register(callable $callback): void {
        $this->callbacks[] = $callback;
    }

    public function execute(): void {
        foreach ($this->callbacks as $callback) {
            $callback($this); // 自分自身を渡す
        }
    }
}

// 悪い例: メモリリークの危険性
$obj = new Circular();
$obj->register(function($self) use ($obj) { // 循環参照
    // ...
});

// 良い例: WeakMap を使うか、参照を避ける
```

---

## 練習問題

### 問題1: バリデーションチェーン (5分)

複数のバリデーションを順次実行する `Validator` を実装してください:

**要件:**
- `addRule(callable $rule): self` - ルール追加(チェーンメソッド)
- `validate(mixed $value): bool` - すべてのルールをチェック

<details>
<summary>解答例</summary>

```php
<?php
class Validator {
    private array $rules = [];

    public function addRule(callable $rule): self {
        $this->rules[] = $rule;
        return $this;
    }

    public function validate(mixed $value): bool {
        foreach ($this->rules as $rule) {
            if (!$rule($value)) {
                return false;
            }
        }
        return true;
    }
}

class ValidationRules {
    public static function notEmpty(string $value): bool {
        return trim($value) !== '';
    }

    public static function minLength(int $min): callable {
        return fn(string $value) => strlen($value) >= $min;
    }

    public static function maxLength(int $max): callable {
        return fn(string $value) => strlen($value) <= $max;
    }

    public static function isEmail(string $value): bool {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }
}

// 使用例
$validator = (new Validator())
    ->addRule(ValidationRules::notEmpty(...))
    ->addRule(ValidationRules::minLength(5))
    ->addRule(ValidationRules::maxLength(50))
    ->addRule(ValidationRules::isEmail(...));

$tests = [
    'test@example.com' => true,
    'a@b.c' => false, // 5文字未満
    '' => false, // 空
    'invalid-email' => false, // メール形式違反
];

foreach ($tests as $input => $expected) {
    $result = $validator->validate($input);
    $status = $result === $expected ? '✅' : '❌';
    echo "{$status} '{$input}': " . ($result ? 'valid' : 'invalid') . "\n";
}
```

</details>

---

### 問題2: デバッグ問題 ⚠️ (5分)

次のコードには古い処理が含まれています。すべて見つけて修正してください:

```php
<?php
class OldStyle {
    public function processData($data) {
        return strtoupper($data);
    }

    public static function formatData($data) {
        return trim($data);
    }
}

$processor = new OldStyle();
$data = ['  hello  ', '  world  '];

// 古い書き方が複数含まれている
$step1 = array_map(array($processor, 'processData'), $data);
$step2 = array_map('OldStyle::formatData', $step1);

print_r($step2);
```

<details>
<summary>解答</summary>

```php
<?php
class ModernStyle {
    // ✅ 型宣言を追加
    public function processData(string $data): string {
        return strtoupper($data);
    }

    // ✅ 型宣言を追加
    public static function formatData(string $data): string {
        return trim($data);
    }
}

$processor = new ModernStyle();
$data = ['  hello  ', '  world  '];

// ✅ 第一級callable構文を使用
$step1 = array_map($processor->processData(...), $data);
$step2 = array_map(ModernStyle::formatData(...), $step1);

print_r($step2); // ['HELLO', 'WORLD']
```

**問題点:**
1. `array()` → `[]`
2. `array($obj, 'method')` → `$obj->method(...)`
3. `'Class::method'` → `Class::method(...)`
4. 型宣言がない → 追加

</details>

---

### 問題3: パフォーマンス問題 ⚠️ (3分)

次のコードのパフォーマンス問題を指摘してください:

```php
<?php
class Heavy {
    public static function process(int $n): int {
        sleep(1); // 重い処理のシミュレーション
        return $n * 2;
    }
}

$numbers = range(1, 100);

// このコードは遅い
foreach ($numbers as $n) {
    $callable = Heavy::process(...); // ループ内で毎回生成
    echo $callable($n) . "\n";
}
```

<details>
<summary>解答</summary>

```php
<?php
class Heavy {
    public static function process(int $n): int {
        sleep(1); // 重い処理のシミュレーション
        return $n * 2;
    }
}

$numbers = range(1, 100);

// ✅ 修正: ループの外でcallableを生成
$callable = Heavy::process(...);
foreach ($numbers as $n) {
    echo $callable($n) . "\n";
}

// または、直接呼び出す
foreach ($numbers as $n) {
    echo Heavy::process($n) . "\n";
}
```

**学び**:
- callable の生成にもコストがかかる
- ループ内で同じ callable を何度も生成しない
- シンプルなケースは直接呼び出しも検討

</details>

---

### 問題4: 実践チャレンジ (2分)

次の要件を満たすコードを書いてください:

- `Transformer` クラスを作成
- 複数の変換処理をチェーンで適用できる
- テストデータ: `"  Hello World  "`
- 期待する出力: `"HELLO_WORLD"`

<details>
<summary>解答例</summary>

```php
<?php
class Transformer {
    private array $transformers = [];

    public function add(callable $transformer): self {
        $this->transformers[] = $transformer;
        return $this;
    }

    public function transform(string $input): string {
        $result = $input;
        foreach ($this->transformers as $transformer) {
            $result = $transformer($result);
        }
        return $result;
    }
}

class StringTransformers {
    public static function trim(string $s): string {
        return trim($s);
    }

    public static function uppercase(string $s): string {
        return strtoupper($s);
    }

    public static function replaceSpaces(string $s): string {
        return str_replace(' ', '_', $s);
    }
}

$transformer = (new Transformer())
    ->add(StringTransformers::trim(...))
    ->add(StringTransformers::uppercase(...))
    ->add(StringTransformers::replaceSpaces(...));

$input = "  Hello World  ";
$output = $transformer->transform($input);
echo $output; // HELLO_WORLD
```

</details>

---

## パフォーマンスの考慮点

### ベンチマーク比較

```php
<?php
class Benchmark {
    public static function double(int $n): int {
        return $n * 2;
    }
}

$iterations = 100000;
$numbers = range(1, 100);

// 方法1: 直接呼び出し
$start = microtime(true);
for ($i = 0; $i < $iterations; $i++) {
    foreach ($numbers as $n) {
        Benchmark::double($n);
    }
}
$time1 = microtime(true) - $start;

// 方法2: 第一級callable
$start = microtime(true);
$callable = Benchmark::double(...);
for ($i = 0; $i < $iterations; $i++) {
    foreach ($numbers as $n) {
        $callable($n);
    }
}
$time2 = microtime(true) - $start;

echo "直接呼び出し: {$time1}秒\n";
echo "第一級callable: {$time2}秒\n";
echo "差: " . abs($time1 - $time2) . "秒\n";
```

**結論**: わずかなオーバーヘッドはあるが、実用上は問題ない。コードの可読性とメンテナンス性を優先すべき。

---

## まとめ

✅ **適切な使いどころ**: イベント、コマンド、パイプライン
✅ **避けるべき**: 不必要な複雑化、ループ内での生成
✅ **型安全**: 従来の文字列/配列指定より安全

---

## シリーズ完了！

全4レッスンを完了しました。これであなたは第一級callable構文をマスターしました！

### 次のステップ
- 自分のプロジェクトで実際に使ってみる
- `Closure::fromCallable()` も調べてみる
- 関数型プログラミングのパターンを学ぶ

**お疲れ様でした！ 🎉🎊**
