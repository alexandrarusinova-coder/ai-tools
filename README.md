# AI Tools Directory Dashboard

Платформа за каталогизиране и управление на AI инструменти. Dashboard със статистики, интерактивна графика, звезден рейтинг и двуфакторна оторизация.

## 🚀 Tech Stack

- **Backend**: Laravel + PHP 8.2 + Nginx (Port 8201)
- **Frontend**: Next.js + React (Port 8200) | Blade шаблони за Dashboard
- **Database**: MySQL 8.0 (Port 8203)
- **Cache**: Redis 7 (Port 8204) / File cache за оптимална производителност
- **Docker**: Docker Compose

---

## 📦 Инсталация и стартиране

### Изисквания
- Docker и Docker Compose
- Git

### Стъпки

1. **Клониране на проекта** (ако не е клониран):
   ```bash
   git clone <repository-url> ai-project
   cd ai-project
   ```

2. **Стартиране с Docker Compose:**
   ```bash
   docker compose up -d
   ```

3. **Изчакване за пълно стартиране** (около 30–60 секунди):
   ```bash
   docker compose ps
   ```

4. **Миграции и seed (при първо стартиране):**
   ```bash
   docker compose exec php_fpm php artisan migrate --force
   docker compose exec php_fpm php artisan db:seed --force
   ```

5. **Достъп до приложението:**
   - **Backend (Laravel Dashboard)**: http://localhost:8201
   - **Frontend (Next.js)**: http://localhost:8200
   - **Health check**: http://localhost:8201/up

### Спиране
```bash
docker compose down
```

---

## ✨ Функционалности

### Динамичен Dashboard със статистики
- **Инструменти** – брой одобрени AI инструменти
- **Категории** – брой категории
- **Потребители** – регистрирани потребители
- Карточките се показват само за роли **Owner** и **Admin**

### Интерактивна Pie Chart
- Графика за разпределение на инструментите по категории
- Chart.js от CDN, адаптивен дизайн
- Кеширане за 10 минути

### Звезден рейтинг ⭐
- Всеки инструмент показва средна оценка (напр. ⭐ 4.5)
- Рейтингът се преизчислява при добавяне на ревю
- Eager loading (`withAvg('comments', 'rating')`) – без N+1 заявки

### Система за 2FA оторизация
- При логин се генерира 6-цифрен код и се изпраща по имейл
- **В development режим** (`MAIL_MAILER=log`) кодът се записва в:
  ```
  backend/storage/logs/laravel.log
  ```
- Търсете реда с `two_factor_code` или последния логен имейл, за да видите кода
- След логин потребителят е пренасочен към `/two-factor` за въвеждане на кода

---

## ⚡ Оптимизация

Проектът е оптимизиран да зарежда Dashboard-а за **~2 секунди** (вместо предишни 27s) чрез:

### 1. Файлово кеширане (`Cache::remember`)
- **Инструменти** – кеширани 10 минути по филтри (search, category, role)
- **Категории с брой** – кеширани 10 минути за Pie Chart
- **Категории, роли, статистики** – кеширани 1 час
- Автоматично инвалидиране при промяна на инструменти или ревюта

### 2. Eager Loading – премахване на N+1
- `with(['categories', 'roles', 'tags'])` – зареждане на релации с 1 заявка вместо N
- `withAvg('comments', 'rating')` – среден рейтинг в основната заявка
- `array_key_exists('comments_avg_rating', ...)` в accessor-ите – без допълнителни заявки при сериализация

### 3. Файлови Session и Cache (вместо Redis)
- `SESSION_DRIVER=file` и `CACHE_STORE=file` – по-бързи при Docker/Windows
- Redis може да добавя 2–10s latency в някои среди

### 4. Manifest-based assets
- CSS/JS се зареждат директно от `public/build/` без чакане на Vite dev сървър

---

## 👥 Ролева система

| Роля | Описание | Права |
|------|----------|-------|
| **Owner (Админ)** | Пълен администратор | Dashboard, добавяне/редактиране/изтриване на инструменти, управление на потребители, статистики |
| **Admin** | Администратор | Същите права като Owner |
| **Модератор** | Модератор | Добавяне и редактиране на инструменти, преглед на Dashboard |
| **Потребител** | Обикновен потребител | Преглед на инструменти, добавяне на ревюта и коментари |

---

## 🤖 Документация за AI Агенти

Този проект е разработен с помощта на **Cursor AI**. При поддръжка или разширение на функционалността е полезно AI Агентът да разполага с контекста по-долу.

### Начален промпт за Агента

При следващо стартиране на AI Агент в Cursor, използвайте следния промпт:

> **Аз съм твоят AI Агент за разработка. Проектът е Laravel + Docker. Фокусирай се върху поддръжка на кеша и оптимизирани заявки.**

### Важни насоки за Агента

1. **Кеш** – При промяна на данни (инструменти, ревюта, категории) извиквайте:
   - `AppCache::clearForToolsChange()` – при добавяне/редактиране/изтриване на инструменти
   - `AppCache::clearForCommentsChange()` – при добавяне на ревю/коментар
   - `AppCache::clearForUsersChange()` – при регистрация

2. **Заявки** – Използвайте `with()` и `withAvg()` за eager loading. Избягвайте N+1 заявки.

3. **Структура** – Backend е в `backend/`, frontend в `frontend/`. Laravel се обслужва на порт 8201.

---

## 📁 Структура на проекта

```
ai-project/
├── backend/                 # Laravel приложение
│   ├── app/
│   │   ├── Http/Controllers/
│   │   ├── Models/
│   │   └── Services/AppCache.php
│   ├── resources/views/
│   ├── storage/logs/        # laravel.log (2FA кодове в dev)
│   └── public/build/        # Скомпилирани CSS/JS
├── frontend/                # Next.js приложение
├── docker/                  # Dockerfile, php.ini, nginx
├── nginx/                   # Nginx конфигурация
├── mysql/init/              # Инициализация на БД
├── docker-compose.yml
└── README.md
```

---

## 🔧 Полезни команди

```bash
# Логове
docker compose logs -f php_fpm
docker compose logs -f backend

# Laravel Artisan
docker compose exec php_fpm php artisan migrate
docker compose exec php_fpm php artisan tinker

# Изчистване на кеша (при нужда)
docker compose exec php_fpm php artisan cache:clear
```

---

## 📄 Лиценз

Private project.
