# Nagi CRM

Laravel 13、PHP 8.4、MySQL 8.4 を使用するローカル学習用の顧客管理アプリです。
画面は Blade、CSS、JavaScript で構成し、Node.js やフロントエンドのビルドは不要です。

## 起動

Docker Desktop を起動し、プロジェクト直下で実行します。

```sh
docker compose up -d --build
docker compose ps
```

初回はイメージの取得、Composer の依存関係のインストール、DB の初期化に数分かかることがあります。
`app` と `db` がともに `healthy` になったら [ログイン画面](http://localhost:8080/login) を開きます。
接続できない場合は `docker compose logs --tail=80 app` で進捗を確認できます。
ポートが使用中なら `APP_PORT=8081 docker compose up -d` で切り替え、http://localhost:8081 を開いてください。

| デモアカウント | 入力内容 |
| --- | --- |
| メールアドレス | `demo@example.com` |
| パスワード | `demo1234` |

ログイン画面の「入力する」でも上記の値が入ります。右上のアイコンでログアウトできます。

## 画面とデータ

- `/login` でメールアドレスとパスワードを使ってログインします。
- `/customers` に顧客18件を最終連絡日順に表示します。会社名・氏名・メールアドレスの部分一致とステータスで絞り込めます。
- `/accounts` に社内アカウント6件と担当顧客数を表示します。氏名・部署・メールアドレスが検索対象です。

どちらの一覧もログインが必要です。登録・編集・削除画面は含みません。データは架空です。

## 開発と停止

```sh
# 自動テスト（テスト用のインメモリ SQLite を使用）
docker compose exec app php artisan test

# ログの確認
docker compose logs -f app

# 停止してコンテナを削除（MySQL の名前付きボリュームは保持）
docker compose down

# 再起動
docker compose up -d
```

ソースはコンテナと共有しています。依存関係の `vendor` は専用ボリュームに置きます。
起動時に `docker/start.sh` が未作成の `.env` とアプリキーを用意し、マイグレーションとシーダーを実行します。
既存データはリセットしません。デモデータはローカル環境とテスト環境でのみ作成します。

## EC2 に移す場合

Docker Compose と Artisan 開発サーバーはローカル専用です。EC2 では別の本番用 DB と `.env` を用意し、
`APP_ENV=production`、`APP_DEBUG=false`、固有の `APP_KEY`、実際の接続先を設定してください。
Nginx の公開先は `public/` です。PHP-FPM と PHP CLI は 8.4 系を想定しています。
ローカルの DB・デモアカウント・秘密情報を移さず、ログイン用ユーザーを別途用意します。
`.env` は Git 管理対象外です。依存関係を再現するため `composer.lock` は共有してください。
# aws-laravel-sample
