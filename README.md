<p align="center">
  <h1 align="center">TeamSpace</h1>
  <p align="center">
    <strong>オープンソースのPHP製グループウェア</strong><br>
    Open-source groupware system built with PHP
  </p>
</p>

<p align="center">
  <a href="LICENSE"><img src="https://img.shields.io/badge/license-GPLv3-blue.svg" alt="License: GPL-3.0"></a>
  <img src="https://img.shields.io/badge/PHP-8.1%2B-8892BF.svg" alt="PHP 8.1+">
  <img src="https://img.shields.io/badge/MySQL-5.7%2B-4479A1.svg" alt="MySQL 5.7+">
  <img src="https://img.shields.io/badge/lang-日本語-red.svg" alt="Language: Japanese">
</p>

---

## Overview / 概要

**TeamSpace** は、組織内の業務効率化を目的としたオールインワンのグループウェアシステムです。スケジュール管理、メッセージ、チャット、ワークフロー（稟議・申請）、タスク管理、掲示板、日報、ファイル管理、WEBデータベースなど、日常業務に必要な機能を網羅しています。

外部サービスへの依存がなく、自社サーバーやVPS上にセルフホストできるため、データの完全な管理が可能です。

### 主要ドキュメント
- 利用者向けヘルプ: `/help`
- 管理者マニュアル: `/help/admin-manual`
- インストールマニュアル: `/help/install-manual`

### Release Channel / リリースチャネル
- Current public beta: `v0.9.0-beta.6`

### Links
- Live Demo: https://groupware.yuus-program.com/
- GitHub Repository: https://github.com/Yuusuke9228/groupware
- Blog: https://www.yuus-program.com/

### Demo Accounts
- Admin: `admin` / `demo1234`
- User 1: `yamada` / `demo1234`
- User 2: `tanaka` / `demo1234`
- User 3: `suzuki` / `demo1234`
- Demo data is reset periodically. Do not enter production data.

### エンタープライズ認証（新規）
- OIDC / SAML 2.0 ログイン: `設定 > 認証・PWA・SCIM`
- SCIM 2.0 ベースURL: `https://<host>/api/scim/v2`
- SAML SP Metadata: `https://<host>/auth/saml/metadata`
- SSO誤設定時の非常口ログイン: `https://<host>/login/local-admin`

---

## Screenshots / スクリーンショット

| ダッシュボード | スケジュール（月表示） | タスクボード |
|---|---|---|
| ![Dashboard](docs/screenshots/dashboard.png) | ![Schedule](docs/screenshots/schedule-month.png) | ![Tasks](docs/screenshots/task-board.png) |

| ワークフロー | メッセージ | 掲示板 |
|---|---|---|
| ![Workflow](docs/screenshots/workflow.png) | ![Messages](docs/screenshots/messages.png) | ![Bulletin](docs/screenshots/bulletin.png) |

---

## Features / 機能一覧

### 📅 スケジュール管理
- 日・週・月ビューでの個人スケジュール管理
- 組織単位でのスケジュール共有（組織 日・週・月ビュー）
- 参加者の管理と参加ステータス追跡
- Google Calendar / iCal 連携（ICSインポート・エクスポート）
- 外部カレンダー購読（iCal URL同期）

### 💬 メッセージ
- 受信トレイ・送信済み・スター付きの管理
- 返信・全員に返信・転送
- 未読管理とスター機能

### 💚 チャット
- 2名以上で自由にグループ作成（組織・権限制約なし）
- リアルタイム更新（短周期ポーリング）
- ファイル添付送信とダウンロード
- 既読表示（送信メッセージの既読人数）
- 未読バッジ表示（メニュー・モバイル）
- PWA / ブラウザ通知対応

### 📋 掲示板
- カテゴリ別の投稿管理
- コメント機能
- 組織内の情報共有に最適

### 📝 ワークフロー（稟議・申請）
- カスタマイズ可能な申請テンプレート
- ドラッグ&ドロップのフォームデザイナー
- 多段階承認経路の設定
- 代理承認機能
- 申請の統計情報ダッシュボード
- PDF / CSVエクスポート

### ✅ タスク管理（カンバンボード）
- 個人・チーム・組織単位のタスクボード
- ドラッグ&ドロップでのカード移動
- チェックリスト、ラベル、コメント機能
- チームの作成と管理

### 🧠 Visual Boards
- ノードベースの思考整理ボード（カンバンと分離）
- 無限キャンバス（パン / ズーム）
- Enter: 兄弟ノード追加、Tab: 子ノード追加
- 接続線、折りたたみ、Undo / Redo、自動レイアウト
- テンプレート: Blank / Mind Map / Flowchart / Brainstorm / Planning / Team Planning / Personal Thinking
- 親ノード付け替え、ノード複製
- 個人 / チーム / 組織での共有
- タスク連携（ノードからタスク参照）
- JSON / PDF / PNG 出力
- URL: `/visual-boards`

### 📊 日報
- テンプレート + 構造化項目による日報作成
- リッチテキスト本文入力
- 活動ログ（時系列）入力
- 分析明細（案件 / 業種 / 商品 / プロセス）入力
- 月目標管理（予実比較）
- 添付ファイル、コメント、いいね
- 週間 / 月間 / タイムライン / 分析ビュー
- 分析結果のCSV出力

### 📁 ファイル管理
- フォルダ階層によるファイル管理
- バージョン管理（チェックアウト / チェックイン）
- ファイル単位のアクセス権限設定
- 承認リクエスト機能

### ☁️ ファイル共有
- 大容量ファイル共有向けのアップロード/配布
- 公開リンク（ログイン不要）と限定リンク（ログイン必須）
- 共有リンク設定（有効期限 / パスワード / ダウンロード回数上限）
- 共有先のユーザー / 組織 / アドレス帳連絡先 / メールアドレス指定と通知（メールキュー連携）
- 共有リンク画面は対象ファイルのみを表示（専用導線）
- 発行済みリンクの無効化とファイル削除
- 管理者による容量ガバナンス（1ファイル / 全体 / ユーザー / 組織）

### 🗄️ WEBデータベース
- 独自フィールド定義によるカスタムデータ管理
- GUIフォームビルダー（並び替え / セクション / 表示切替 / 必須設定）
- リレーション・ルックアップ機能
- 親子テーブル入力（ヘッダ + 明細）
- 保存ビュー（ユーザー / 組織 / 全体）
- 集計ビュー・グラフビュー（件数 / 合計 / 平均）
- CSV インポート・エクスポート
- レコード間の関連付け
- 管理者向けデモサンプル投入（売上・売上明細を含む）

### 📇 アドレス帳
- 連絡先情報の一元管理
- CSVインポートによる一括登録

### 🏢 施設予約
- 会議室・備品などの施設管理
- 予約の作成・管理

### 🔔 通知システム
- リアルタイム通知
- メール通知（SMTP / sendmail / PHP mail()）
- 通知設定のカスタマイズ
- メール送信キュー処理
- PWA Push 通知（購読 / 解除 / テスト送信）

### 📱 PWA（Progressive Web App）
- ホーム画面追加・インストール対応（iOS/Android/PC）
- `manifest.json` / `service-worker.js` によるアプリ体験
- オフライン時のフォールバック画面
- ブラウザ通知基盤（Web Push）連携

### 🔍 全文検索
- 横断的な全文検索機能

### 🔗 外部連携
- Google Calendar 連携
- iCal 形式でのカレンダー公開
- 外部カレンダー購読・同期
- CSV エクスポート
- SSO 連携（OIDC / SAML 2.0）
- SCIM 2.0 によるユーザープロビジョニング

### ⚙️ 管理機能
- ユーザー管理（作成・編集・パスワード変更）
- 組織管理（階層構造対応）
- CSV一括インポート（ユーザー・組織・アドレス帳）
- システム設定（メール設定・通知設定）
- 認証・PWA・SCIM 設定
- 非常用ローカル管理者ログイン導線（SSO誤設定時の復旧）
- デモデータ管理（本日から3年分の補充 / 全再構築）

### 📱 レスポンシブ対応
- モバイルフレンドリーなUI

---

## Requirements / 動作環境

| 項目 | 要件 |
|------|------|
| PHP | 8.2 以上（依存パッケージの `brick/math` と `web-token/jwt-library` が 8.2 を要求します） |
| PHP 拡張 | `pdo_mysql`, `mbstring`, `json`, `fileinfo`, `curl`, `openssl`, `ctype`, `gd` または `imagick` |
| データベース | MySQL 5.7 以上 または MariaDB（MariaDB 11.8 で新規インストールを確認） |
| Webサーバー | Apache（mod_rewrite 有効）または Nginx |
| Composer | 2.x |

Debian / Ubuntu では、PHP 拡張は `php-mysql php-mbstring php-curl php-gd` で揃います（`json`・`fileinfo`・`openssl`・`ctype` は PHP 本体に含まれています）。

---

## Quick Start / クイックスタート

```bash
# リポジトリをクローンして依存パッケージを入れる
git clone https://github.com/DeepRegular/groupware.git
cd groupware
composer install --no-dev

# データベースと専用ユーザーを作る（パスワードは置き換えてください）
sudo mysql -e "CREATE DATABASE groupware CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
  CREATE USER 'groupware'@'localhost' IDENTIFIED BY 'change-me';
  GRANT ALL PRIVILEGES ON groupware.* TO 'groupware'@'localhost';"

# テーブルを作る（schema.sql のあとに upgrade_*.sql をすべて名前順に流す）
cat db/schema.sql db/upgrade_*.sql | mysql -u groupware -p groupware

# 設定ファイルを置く（database.php の username / password を上で作ったものに書き換える）
cp config/database_sample.php config/database.php
cp config/config_sample.php config/config.php
vi config/database.php

# Web サーバーが書き込むディレクトリを渡す
sudo chown -R www-data uploads exports storage public/uploads

# Web サーバーの DocumentRoot を public/ に設定し、admin / admin123 でログイン
```

`schema.sql` だけでは掲示板・ファイル管理・日報などのテーブルが揃いません。新規インストールでも `upgrade_*.sql` まで流してください。

---

## Installation / インストール手順

インストールの方法は 2 つあります。

- **Web インストーラー**: 設定ファイルを置かずにブラウザで開くと、画面の案内に沿って DB の作成から管理者の登録までを行います。
- **手動インストール**: コマンドで DB を作り、設定ファイルを自分で書きます。クイックスタートと同じ手順を詳しく説明したものです。

どちらの場合も、最初にファイルの配置・依存パッケージ・Web サーバーの設定・ディレクトリの権限を済ませておきます。

### 共通の準備

#### 1. ファイルの配置と依存パッケージ

```bash
git clone https://github.com/DeepRegular/groupware.git
cd groupware
composer install --no-dev
```

#### 2. Web サーバーの設定

DocumentRoot は `public/` にします。

**Apache の場合:**

```apache
<VirtualHost *:80>
    ServerName groupware.example.com
    DocumentRoot /path/to/groupware/public

    <Directory /path/to/groupware/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

`mod_rewrite` が有効であることを確認してください:

```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

**Nginx の場合:**

```nginx
server {
    listen 80;
    server_name groupware.example.com;
    root /path/to/groupware/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

`fastcgi_pass` のソケットは、お使いの PHP-FPM に合わせてください（Debian 13 なら `/run/php/php8.4-fpm.sock`）。

#### 3. ディレクトリの権限

Web サーバーの実行ユーザー（Debian / Ubuntu なら `www-data`）が、次のディレクトリに書き込めるようにします。

| ディレクトリ | 用途 |
|------|------|
| `uploads/` | 添付ファイル |
| `public/uploads/` | 公開するアップロードファイル |
| `exports/` | エクスポートしたファイル |
| `storage/` | バックアップ（`storage/backups/`） |
| `config/` | Web インストーラーが設定ファイルを書く間だけ |

```bash
sudo chown -R www-data uploads exports storage public/uploads
# Web インストーラーを使う場合は、インストールが終わるまで config/ も
sudo chown www-data config
```

所有者を変えたくない場合は、Web サーバーのグループに渡して `chmod 775` にしてください。所有者が別のユーザーのまま `chmod 775` にしただけでは、Web サーバーからは書き込めません。

### 方法1: Web インストーラー

1. データベースを作ります。インストーラーは `CREATE DATABASE IF NOT EXISTS` を実行するので、権限のあるユーザーなら作成も任せられます。専用ユーザーで入れる場合は、先に作っておいてください。

   ```bash
   sudo mysql -e "CREATE DATABASE groupware CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
     CREATE USER 'groupware'@'localhost' IDENTIFIED BY 'change-me';
     GRANT ALL PRIVILEGES ON groupware.* TO 'groupware'@'localhost';"
   ```

2. `config/database.php` を置かずに、ブラウザでトップページを開きます。`/install.php` に案内されます。
3. 画面の 5 ステップに沿って進めます。
   1. 環境チェック（PHP の版・拡張・書き込み権限）
   2. データベースの接続情報。ここで `schema.sql` が流れます
   3. 管理者アカウント
   4. アプリケーション名・会社名・タイムゾーン
   5. 確認とインストール。`upgrade_*.sql` の適用、`config/database.php`・`config/config.php`・`install.lock` の作成を行います
4. 登録した管理者でログインします。`schema.sql` が入れる初期管理者（`admin` / `admin123`）は、ここで登録した内容に置き換わります。
5. 終わったら `public/install.php` を削除し、`config/` の所有者を元に戻してください。`install.lock` があるあいだはインストーラーは開きませんが、ファイルは残さないほうが安全です。

### 方法2: 手動インストール

#### 1. データベースの作成

```bash
sudo mysql -e "CREATE DATABASE groupware CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
  CREATE USER 'groupware'@'localhost' IDENTIFIED BY 'change-me';
  GRANT ALL PRIVILEGES ON groupware.* TO 'groupware'@'localhost';"
```

#### 2. テーブルの作成

`schema.sql` のあとに、`db/upgrade_*.sql` を**すべて**ファイル名の順に流します。`schema.sql` だけでは足りないテーブルがあります。

```bash
cat db/schema.sql db/upgrade_*.sql | mysql -u groupware -p groupware
```

`schema.sql` は初期管理者 `admin`（パスワード `admin123`）と組織「本社」も登録します。

#### 3. 設定ファイル

```bash
cp config/database_sample.php config/database.php
cp config/config_sample.php config/config.php
```

`config/database.php` を、作ったデータベースとユーザーに合わせます:

```php
return [
    'host'     => 'localhost',
    'dbname'   => 'groupware',
    'username' => 'groupware',
    'password' => 'change-me',
    'charset'  => 'utf8mb4',
    'port'     => 3306
];
```

`charset` は文字セット名の `utf8mb4` です。照合順序名（`utf8mb4_general_ci`）を書くと、PDO が `Unknown character set` で接続できません。

`config/config.php` は必要に応じて変更してください:

```php
return [
    'app' => [
        'name'     => 'GroupWare',
        'version'  => 'v0.9.0-beta.6',
        'timezone' => 'Asia/Tokyo',
        'debug'    => false,        // 本番環境では false に設定
        'url'      => 'https://your-domain.com'
    ],
    'auth' => [
        'session_name'     => 'gsession_user',
        'session_lifetime' => 86400,
        'remember_me_days' => 30
    ],
    'upload' => [
        'max_size'           => 10485760, // 10MB
        'allowed_extensions' => ['jpg','jpeg','png','gif','pdf','doc','docx','xls','xlsx','ppt','pptx']
    ]
];
```

手動インストールでは `public/install.php` は使いません。削除しておいてください。

#### 4. ログイン

`admin` / `admin123` でログインし、すぐにパスワードを変更してください。

### メール通知の設定（任意）

管理画面の「設定 > メール設定」から送信方式（SMTP / sendmail / PHP mail()）を設定できます。

メール送信キューを処理するには、cronを設定してください:

```bash
# crontab -e
* * * * * php /path/to/groupware/scripts/process_email_queue.php
# デモサイト自動復旧（毎月1日 03:30）
30 3 1 * * php /path/to/groupware/scripts/rebuild_demo_data.php --mode=rebuild --years=3
```

### デモデータの手動実行

```bash
# 本日から3年分のデモデータを補充
php scripts/rebuild_demo_data.php --mode=refresh --years=3

# 全データをデモ用に再構築（破壊的）
php scripts/rebuild_demo_data.php --mode=rebuild --years=3
```

### 既存環境のアップグレード

既存環境では `db/schema.sql` を流し直さないでください。まだ適用していない `db/upgrade_*.sql` を、ファイル名（日付）の順に適用します。

```bash
# 例: 2026-03-28 以降のファイルを適用する
mysql -u <user> -p <database> < db/upgrade_20260328_daily_report_advanced.sql
mysql -u <user> -p <database> < db/upgrade_20260328_fk_stability.sql
# ...（以降のファイルも名前順に）
```

適用前には必ず DB バックアップを取得してください。

---

## Default Login / 初期ログイン情報

手動インストールでは、`schema.sql` が次の管理者を登録します。

| 項目 | 値 |
|------|------|
| ユーザー名 | `admin` |
| パスワード | `admin123` |

> **重要:** ログイン後、必ず管理者パスワードを変更してください。

Web インストーラーで入れた場合は、インストーラーで登録した管理者でログインします（`admin123` は残りません）。

---

## Configuration / 設定

### 環境変数

環境変数による設定の上書きに対応しています。`.env` ファイルまたはサーバー環境変数で設定可能です。

#### メール設定

| 環境変数 | 説明 | 例 |
|----------|------|-----|
| `GW_MAIL_TRANSPORT` | 送信方式 | `smtp`, `sendmail`, `mail` |
| `GW_MAIL_FROM_EMAIL` | 送信元メールアドレス | `noreply@example.com` |
| `GW_MAIL_FROM_NAME` | 送信者名 | `GroupWare` |
| `GW_MAIL_REPLY_TO_EMAIL` | 返信先アドレス | `support@example.com` |

#### SMTP設定

| 環境変数 | 説明 | 例 |
|----------|------|-----|
| `GW_SMTP_HOST` | SMTPサーバー | `smtp.gmail.com` |
| `GW_SMTP_PORT` | ポート番号 | `587` |
| `GW_SMTP_SECURE` | 暗号化方式 | `tls`, `ssl` |
| `GW_SMTP_AUTH` | SMTP認証 | `true` |
| `GW_SMTP_USERNAME` | SMTPユーザー名 | `user@gmail.com` |
| `GW_SMTP_PASSWORD` | SMTPパスワード | `app-password` |
| `GW_SMTP_TIMEOUT` | タイムアウト(秒) | `30` |
| `GW_SMTP_ALLOW_SELF_SIGNED` | 自己署名証明書許可 | `false` |

#### その他

| 環境変数 | 説明 | 例 |
|----------|------|-----|
| `GW_SENDMAIL_PATH` | sendmailパス | `/usr/sbin/sendmail` |
| `GW_APP_URL` | アプリケーションURL | `https://groupware.example.com` |

---

## Project Structure / ディレクトリ構造

```
groupware/
├── config/             # 設定ファイル
├── Controllers/        # コントローラー
├── Core/               # コアライブラリ (Router, Auth 等)
├── db/                 # データベーススキーマ
├── exports/            # エクスポートファイル出力先
├── Models/             # モデル
├── public/             # 公開ディレクトリ (DocumentRoot)
│   ├── index.php       # エントリーポイント
│   ├── css/            # スタイルシート
│   ├── js/             # JavaScript
│   └── uploads/        # アップロードファイル
├── scripts/            # バッチスクリプト
├── uploads/            # ファイル管理用アップロードディレクトリ
└── views/              # ビューテンプレート
```

- ルート直下ファイルの監査結果: `docs/root-file-audit.md`

---

## Testing / テスト

```bash
composer test
# または
vendor/bin/phpunit
```

主なユニットテスト:
- `tests/Unit/WebDatabaseValidationServiceTest.php`
- `tests/Unit/FilePermissionServiceTest.php`
- `tests/Unit/ScheduleDisplaySettingsTest.php`

---

## Contributing / コントリビュート

コントリビュートを歓迎します。詳細は [CONTRIBUTING.md](CONTRIBUTING.md) をご覧ください。

基本的な流れ:

1. このリポジトリをForkする
2. フィーチャーブランチを作成する (`git checkout -b feature/amazing-feature`)
3. 変更をコミットする (`git commit -m 'Add amazing feature'`)
4. ブランチをPushする (`git push origin feature/amazing-feature`)
5. Pull Requestを作成する

---

## License / ライセンス

このプロジェクトは [GNU General Public License v3.0](LICENSE) のもとで公開されています。

---

## Roadmap (Planned) / 今後の予定

- 多言語対応（UI / Help / Docs）の段階的強化
- セルフホスト導入体験の改善
- Issue / Discussion / PR を中心としたコミュニティ運用
- 将来的な導入支援・マネージド提供の選択肢整備

---

## Author / 作者

- **Yuusuke9228** - [GitHub](https://github.com/Yuusuke9228)

---

## Acknowledgements / 謝辞

このプロジェクトは以下のオープンソースライブラリを使用しています:

- [TCPDF](https://github.com/tecnickcom/TCPDF) - PDF生成
- [PHPMailer](https://github.com/PHPMailer/PHPMailer) - メール送信
