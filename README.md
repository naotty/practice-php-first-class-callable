# PHP 第一級callable 学習教材

個人開発者向けのPHP 8.1以降の第一級callable構文を学ぶための教材です。

## 📚 教材構成

各レッスンは**15分程度**で完了できるように設計されています。

| レッスン | タイトル | 内容 | 所要時間 |
|---------|---------|------|---------|
| **Lesson 01** | [基礎編](./php_callable_lesson_01.md) | 第一級callableとは何か、関数の扱い方 | 15分 |
| **Lesson 02** | [インスタンスメソッド編](./php_callable_lesson_02.md) | オブジェクトのメソッドをcallableにする方法 | 15分 |
| **Lesson 03** | [静的メソッド&高階関数編](./php_callable_lesson_03.md) | 静的メソッドと配列処理での活用 | 15分 |
| **Lesson 04** | [実践パターン&アンチパターン編](./php_callable_lesson_04.md) | 実用的なパターンと避けるべきパターン | 15分 |

**合計学習時間: 約60分**

---

## 🎯 学習目標

この教材を完了すると、以下ができるようになります:

- ✅ 第一級callable構文の基本的な使い方を理解する
- ✅ 従来の方法との違いを説明できる
- ✅ `array_map`、`array_filter`などで活用できる
- ✅ イベントシステムやコマンドパターンに応用できる
- ✅ アンチパターンを避けられる

---

## 📋 前提条件

- Docker と Docker Compose がインストールされていること
- PHPの基本文法(関数、クラス)を理解していること
- 基本的なコマンドライン操作ができること

---

## 🚀 学習の進め方

### 1. Docker環境を起動する

```bash
# Dockerコンテナを起動
docker-compose up -d

# コンテナに入る
docker-compose exec php bash
```

### 2. 順番に学習する

Lesson 01から順に進めてください。各レッスンは前のレッスンの知識を前提としています。

### 3. 写経する

各レッスンに**写経タイム**があります。`practice/` ディレクトリにコードを書いて動かしましょう。

```bash
# コンテナ内で実行
php practice/lesson01_practice.php
```

### 4. 練習問題を解く

各レッスンには複数の練習問題があります。`practice/` ディレクトリに練習問題ファイルがあります。

```bash
# Lesson 01の練習問題1を解く
php practice/lesson01_exercise01.php

# すべての練習問題を一度に実行
cd practice
./run_all_exercises.sh
```

### 5. デバッグ問題に挑戦

一部の問題には**古い処理や誤った処理**が含まれています。これらを見つけて修正することで理解を深めます。

---

## 📖 クイックスタート

```bash
# 1. Docker環境を起動
docker-compose up -d

# 2. コンテナに入る
docker-compose exec php bash

# 3. PHPバージョン確認
php -v  # PHP 8.3が表示されることを確認

# 4. Lesson 01を読む
cat php_callable_lesson_01.md

# 5. 写経ファイルで練習
vi practice/lesson01_practice.php
php practice/lesson01_practice.php

# 6. 練習問題を解く
vi practice/lesson01_exercise01.php
php practice/lesson01_exercise01.php

# 7. すべての練習問題を実行
cd practice
./run_all_exercises.sh

# 8. 終わったらコンテナから出る
exit

# 9. コンテナを停止
docker-compose down
```

---

## 🔍 各レッスンの概要

### Lesson 01: 基礎編
- 第一級callableの基本概念
- 関数を変数に格納する方法
- 従来の方法との比較

```php
// Before
$func = 'strlen';

// After
$func = strlen(...);
```

### Lesson 02: インスタンスメソッド編
- オブジェクトのメソッドをcallableにする
- バリデーターやロガーでの活用例

```php
// Before
$method = [$obj, 'method'];

// After
$method = $obj->method(...);
```

### Lesson 03: 静的メソッド&高階関数編
- 静的メソッドのcallable化
- `array_map`、`array_filter`での活用

```php
// Before
array_map([Math::class, 'square'], $numbers);

// After
array_map(Math::square(...), $numbers);
```

### Lesson 04: 実践パターン&アンチパターン編
- イベントシステム
- コマンドパターン
- パイプラインパターン
- 避けるべきアンチパターン

---

## 💡 Tips

### コード補完を活用しよう

第一級callable構文はIDEの補完が効きます:

```php
// IDEで $obj-> と打つと、メソッド一覧が表示される
$callable = $obj->method(...);
```

### エラーを恐れない

存在しないメソッドを指定すると、実行前にエラーが出ます:

```php
// Fatal error: すぐにわかる
$callable = NonExistent::method(...);
```

### 段階的に導入する

既存のコードを一気に書き換える必要はありません。新しいコードから徐々に使っていきましょう。

---

## 🛠️ トラブルシューティング

### Q: Docker環境が起動しない

A: Docker Desktopが起動していることを確認してください。

```bash
# Dockerの状態確認
docker ps

# コンテナの再起動
docker-compose restart
```

### Q: ファイルの変更がコンテナに反映されない

A: ボリュームマウントは自動で反映されます。反映されない場合はコンテナを再起動してください。

```bash
docker-compose restart
```

### Q: PHPのバージョンを確認したい

A: コンテナ内で以下のコマンドを実行してください。

```bash
docker-compose exec php php -v
# PHP 8.3.x が表示されます
```

### Q: 従来の方法でも動くのに、なぜ新しい構文を使うの？

A: 以下の理由があります:
- 型安全性の向上
- IDEの補完機能が使える
- リファクタリング時の追従性
- コードの可読性向上

### Q: パフォーマンスへの影響は？

A: わずかなオーバーヘッドはありますが、実用上は無視できるレベルです。可読性とメンテナンス性を優先すべきです。

---

## 📚 参考資料

- [PHP公式ドキュメント: First-class Callable Syntax](https://www.php.net/manual/en/functions.first_class_callable_syntax.php)
- [PHP 8.1リリースノート](https://www.php.net/releases/8.1/en.php)

---

## 📝 学習チェックリスト

- [ ] Lesson 01を完了した
- [ ] Lesson 02を完了した
- [ ] Lesson 03を完了した
- [ ] Lesson 04を完了した
- [ ] すべての練習問題を解いた
- [ ] 自分のプロジェクトで実際に使ってみた

---

## 🤝 フィードバック

この教材についてのフィードバックや改善提案があれば、ぜひお寄せください。

---

**Happy Coding! 🚀**

*個人開発者のための、個人開発者による学習教材*
