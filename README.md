# Telkow — каталог услуг

Учебный проект на Laravel: каталог услуг с CRUD-интерфейсом.

## Стек

- PHP 8.4, Laravel 13
- MySQL
- Vite + Tailwind CSS
- Docker (Laravel Sail)

## Запуск

1. Клонировать репозиторий:

   ```bash
   git clone <url>
   cd <папка>
   ```

2. Скопировать `.env.example` в `.env` и сгенерировать ключ:

   ```bash
   cp .env.example .env
   ./vendor/bin/sail artisan key:generate
   ```

3. Запустить контейнеры:

   ```bash
   ./vendor/bin/sail up -d
   ```

4. Выполнить миграции и сидеры:

   ```bash
   ./vendor/bin/sail artisan migrate --seed
   ```

5. Запустить Vite (в отдельном терминале):

   ```bash
   ./vendor/bin/sail npm run dev
   ```

6. Открыть `http://localhost/services`

## Что реализовано

- Список услуг (`/services`)
- Детальная страница (`/services/{service}`)
- Создание (`/services/create`)
- Редактирование (`/services/{service}/edit`)
- Удаление (кнопка на детальной странице)
- Валидация через FormRequest
- Партиал формы для create/edit