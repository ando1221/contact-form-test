# お問い合わせフォーム

## 環境構築

1. リポジトリをクローン
```bash
git clone git@github.com:ando1221/contact-form-test.git
cd contact-form-test
```
2. Dockerコンテナをビルド・起動
```bash
docker compose up -d --build
```
3. PHPコンテナに入る
```bash
docker compose exec php bash
```
4. Laravel初期設定
```bash
composer install
cp .env.example .env
php artisan key:generate
```
5. .envファイルを「docker-compose.yml」 と同じ設定に変更
```bash
DB_HOST=mysql
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_pass
```
6. マイグレーション & シーディング
```bash
php artisan migrate --seed
```

## 使用技術(実行環境)
PHP 8.x<br>
Laravel 8.x<br>
MySQL 8.0<br>
Nginx 1.21<br>

## ER図
![ER図](./docs/er.png)

## URL
お問い合わせフォーム：http://localhost/<br>

ログイン：http://localhost/login<br>
ユーザ登録：http://localhost/register<br>
管理画面：http://localhost/admin<br>
（管理画面はログイン後に利用可能）<br>

phpMyAdmin：http://localhost:8080/