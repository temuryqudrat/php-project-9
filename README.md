# Анализатор страниц

[![hexlet-check](https://github.com/temuryqudrat/php-project-9/actions/workflows/hexlet-check.yml/badge.svg)](https://github.com/temuryqudrat/php-project-9/actions)
[![SonarQube Quality Gate](https://sonarcloud.io/api/project_badges/measure?project=temuryqudrat_php-project-9&metric=alert_status)](https://sonarcloud.io/dashboard?id=temuryqudrat_php-project-9)

Анализатор страниц помогает проверить, какие SEO-данные доступны на главной странице сайта. Добавьте адрес и запустите проверку в карточке сайта. Приложение отправит HTTP-запрос и сохранит код ответа, первый заголовок `h1`, содержимое `title` и метаописание.

Карточка показывает историю проверок, а список сайтов — дату и код ответа последней успешной проверки. При недоступности сайта или ответе с ошибкой приложение покажет сообщение.

[Открыть приложение на Render](https://php-project-9-7qsb.onrender.com/)

## Локальный запуск

Приложение использует Slim 4, PostgreSQL и Tailwind CSS.

Понадобятся PHP 8.3+ с расширениями `pdo_pgsql`, `dom` и `mbstring`, Composer 2, PostgreSQL с клиентом `psql`, GNU Make и Node.js 22 с npm.

```bash
git clone https://github.com/temuryqudrat/php-project-9.git
cd php-project-9
make setup
```

Создайте пустую базу PostgreSQL и пользователя с правом создавать в ней таблицы. Подставьте свои данные подключения и примените схему.

```bash
export DATABASE_URL='postgresql://page_analyzer:password@127.0.0.1:5432/page_analyzer_dev'
psql "$DATABASE_URL" -v ON_ERROR_STOP=1 -f database.sql
make start
```

Откройте [http://localhost:8000](http://localhost:8000). Для другого порта используйте `make start PORT=8080`.

## Проверка стиля

```bash
make lint
```

Учебный проект курса [PHP-разработчик на Хекслете](https://ru.hexlet.io/programs/php).
