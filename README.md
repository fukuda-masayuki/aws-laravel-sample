# Nagi CRM

Laravel 13、PHP 8.4、MySQL 8.4 を使用するローカル学習用の顧客管理アプリです。
画面は Blade、CSS、JavaScript で構成しています。Node.js 24 の専用コンテナで Vite 8 を実行します。Mac に Node.js をインストールする必要はありません。

## 起動

Docker Desktop を起動し、プロジェクト直下で実行します。

```sh
docker compose up -d --build
docker compose ps
```

初回はイメージの取得、Composer の依存関係のインストール、npm パッケージの取得、DB の初期化に数分かかることがあります。
`app`、`db`、`vite` がすべて `healthy` になったら [ログイン画面](http://localhost:8080/login) を開きます。
接続できない場合は `docker compose logs --tail=80 app vite` で進捗を確認できます。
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

## Vite での開発

起動時に `vite` コンテナが `npm ci` と `npm run dev` を順に実行します。
ブラウザでは Laravel の [http://localhost:8080](http://localhost:8080) を開きます。
ポート 5173 は Vite が開発用のファイル配信と更新通知に使います。

- CSS の変更は `resources/css/app.css`、JavaScript の変更は `resources/js/app.js` に保存します。
- ログイン画面の背景は `resources/images/coast.svg` です。CSS の相対パスから Vite が取り込みます。
- `resources/views/components/layout.blade.php` の `@vite` で全画面から読み込みます。
- CSS はページを開いたまま更新できます。Blade の変更時はページが再読み込みされます。

### 本番用のファイルをローカルで確認する

```sh
docker compose exec vite npm run build
docker compose stop vite
# http://localhost:8080 を再読み込みして確認
docker compose up -d vite
```

ビルドすると `public/build/` にマニフェストとハッシュ付きのファイルが生成されます。
Vite の起動中は `public/hot` があるため、ビルド後も開発サーバーから読み込みます。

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

ソースはコンテナと共有しています。依存関係の `vendor` と `node_modules` はそれぞれ専用ボリュームに置きます。
起動時に `docker/start.sh` が未作成の `.env` とアプリキーを用意し、マイグレーションとシーダーを実行します。
既存データはリセットしません。デモデータはローカル環境とテスト環境でのみ作成します。

## EC2 に移す場合

CI またはビルド環境で Node.js 24 を使い、プロジェクト直下で次のコマンドを実行します。

```sh
npm ci
npm run build
```

同じコミットのアプリと一緒に `public/build/` を丸ごと EC2 に配置します。
この構成では EC2 に Node.js は不要です。EC2 上で直接ビルドする場合は Node.js が必要です。
`node_modules/`、`public/hot` は配置せず、本番では Vite 開発サーバーを起動しません。

Docker Compose と Artisan 開発サーバーはローカル専用です。EC2 では別の本番用 DB と `.env` を用意し、
`APP_ENV=production`、`APP_DEBUG=false`、固有の `APP_KEY`、実際の接続先を設定してください。
Nginx の公開先は `public/` です。PHP-FPM と PHP CLI は 8.4 系を想定しています。
ローカルの DB・デモアカウント・秘密情報を移さず、ログイン用ユーザーを別途用意します。
`.env` は Git 管理対象外です。依存関係を再現するため `composer.lock` と `package-lock.json` は共有してください。
# aws-laravel-sample
