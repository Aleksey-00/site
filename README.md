# Марафон «Пробуждение сексуальности»

Лендинг + оплата ЮKassa + письмо со ссылкой в чат.

- Frontend: Nuxt 4
- Backend: Symfony 8.1
- Оплата: ЮKassa, 1 700 ₽
- Сбор лидов: имя, email, Telegram, телефон

## Быстрый старт

### 1. Backend

```bash
cd backend
composer install
php bin/console doctrine:migrations:migrate --no-interaction
php -S 127.0.0.1:8000 -t public
```

По умолчанию `PAYMENT_DRIVER=mock`: оплата имитируется локально, без кабинета ЮKassa.

### 2. Frontend

```bash
cd frontend
npm install
npm run dev
```

Открой [http://localhost:3000](http://localhost:3000).

## Продакшен: ЮKassa и письма

В `backend/.env.local`:

```env
PAYMENT_DRIVER=yookassa
YOOKASSA_SHOP_ID=your_shop_id
YOOKASSA_SECRET_KEY=your_secret_key
YOOKASSA_SEND_RECEIPT=1
MAILER_DSN=smtp://user:pass@host:587
MAILER_FROM="Марафон Пробуждение <you@domain.ru>"
MARATHON_CHAT_URL=https://t.me/+real_chat_link
FRONTEND_URL=https://your-domain.ru
CORS_ALLOW_ORIGIN='^https://(www\.)?your-domain\.ru$'
```

В личном кабинете ЮKassa укажи HTTP-уведомления:

`https://api.your-domain.ru/api/webhooks/yookassa`

События: `payment.succeeded`, `payment.canceled`.

В `frontend/.env`:

```env
NUXT_PUBLIC_API_BASE=https://api.your-domain.ru
NUXT_PUBLIC_SITE_URL=https://your-domain.ru
NUXT_PUBLIC_CLUB_URL=https://t.me/your_username
```

`NUXT_PUBLIC_CLUB_URL` — ссылка кнопки «Узнать подробнее» про клуб «Женская сила». Пока это может быть личная страница или Telegram.

## Что происходит после оплаты

1. Человек оставляет имя, email, Telegram и телефон.
2. Платит 1 700 ₽ в ЮKassa.
3. Webhook помечает заказ как оплаченный.
4. На email уходит письмо со ссылкой в чат марафона.

## SEO

Настроены title/description, Open Graph, canonical, `robots.txt`, `sitemap.xml`, JSON-LD (Course + FAQPage), язык `ru`.

## Ссылки для ЮKassa

В кабинете ЮKassa обычно нужны две публичные ссылки:

1. Главная: `https://your-domain.ru/`
2. Реквизиты продавца: `https://your-domain.ru/requisites`

Страница `/requisites` содержит ИП, ИНН, ОГРНИП, адрес, контакты, цену и условия оплаты.
