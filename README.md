# 🏪 Big Sports Store — Laravel Project

## 📦 Cài đặt cho Collaborators

Dưới đây là hướng dẫn để thiết lập và chạy dự án này trên máy của bạn.

---

### 🧰 Yêu cầu hệ thống

Trước khi bắt đầu, hãy đảm bảo bạn đã cài:

- **PHP >= 8.1**
- **Composer** (https://getcomposer.org/)
- **MySQL
- **Git**

---

### 🧰 Yêu cầu .env

Đổi các trường sau:
```bash
DB_DATABASE=big_sports_store
```

Đổi các trường sau:
```bash
CACHE_DRIVER=redis
SESSION_DRIVER=redis
REDIS_CLIENT = predis
```

Chưa có database thì phải tạo:
```SQL
CREATE DATABASE big_sports_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

### ⚙️ 1. Clone dự án
``` bash
git clone https://github.com/aduylaai/big-sport-store.git
cd big-sport-store
```
### ⚙️ 2. Tải các thư viện cần thiết
``` bash
composer install
```
### ⚙️ 3. Tạo file .env - liên hệ admin để lấy file config
```bash
cp .env.example .env
```

### ⚙️ 3. Tạo file .env - liên hệ admin để lấy file config
```bash
cp .env.example .env
```

và tạo key:
```bash
php artisan key:generate
```

### ⚙️ 4. Chạy migrate database
```bash
php artisan migrate
```


