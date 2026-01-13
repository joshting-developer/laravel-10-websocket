# Laravel 10 WebSocket Chat Demo

Laravel 10 + JWT Auth + Soketi(Pusher) 的聊天室示範專案，包含私有頻道、訊息與檔案傳送，前端示例位於 `resources/views/welcome.blade.php`。

## 功能
- JWT 登入/登出/刷新
- 私有聊天室與訊息紀錄
- 即時廣播事件（Soketi）
- 檔案上傳與下載

## 技術棧
- Laravel 10 / PHP 8.1+
- MariaDB 10.3 / Redis
- Soketi (Pusher 協議)
- Nginx + PHP-FPM (Docker)

## 快速開始（Docker）
1. 複製環境檔
   ```bash
   cp .env.example .env
   ```
2. 啟動服務
   ```bash
   docker compose up -d
   ```
3. 安裝 PHP 相依套件（在容器內執行）
   ```bash
   docker compose exec web composer install
   ```
4. 產生 key / jwt secret（若 `.env` 尚未設定）
   ```bash
   docker compose exec web php artisan key:generate
   docker compose exec web php artisan jwt:secret
   ```
5. 執行 migration 與 seed
   ```bash
   docker compose exec web php artisan migrate --seed
   ```
6. 建立 storage 連結
   ```bash
   docker compose exec web php artisan storage:link
   ```
7. 開啟首頁
   - http://localhost:${APP_PORT}

## 預設帳號
Seeder 會建立帳號：
- account: `admin`
- password: `password`

## 環境變數重點
`.env` 內 WebSocket 相關設定（Soketi）：
```env
BROADCAST_DRIVER=pusher
PUSHER_HOST=soketi
PUSHER_PORT=6001
PUSHER_SCHEME=http
PUSHER_APP_ID=myapp
PUSHER_APP_KEY=mykey
PUSHER_APP_SECRET=mysecret
```

## WebSocket 前端設定
前端示例在 `resources/views/welcome.blade.php`，請確保：
- `wsHost`/`wsPort` 與 `.env` 的 Soketi 設定一致
- `authEndpoint` 為 `/broadcasting/auth`

## API 概覽
- `POST /api/login`
- `GET /api/me`
- `POST /api/logout`
- `POST /api/refresh`
- `GET /api/chat-room`
- `POST /api/chat-room`
- `GET /api/chat-room/{chat}/message`
- `POST /api/chat-room/{chat}/message`
- `GET /api/chat-room/file-download/{file}`

## 測試
```bash
docker compose exec web php artisan test
```
