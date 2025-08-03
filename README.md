# Telegram Notification Service

## Description
Simple Laravel-application, that get tasks from API and send notifications to users in Telegram.

## Run
1. Clone repository.
2. Install dependencies: `composer install`
3. Create `.env`, fill `TELEGRAM_BOT_TOKEN`, which you can take in @BotFather
4. `php artisan migrate`
5. Set webhook `/api/telegram/webhook`
- [ ] 5.1 Install webhook:
   `curl -X POST "https://api.telegram.org/bot<TELEGRAM_BOT_TOKEN>/setWebhook?url=https://your-ngrok-url/api/telegram/webhook"`
- [ ] 5.2 Check webhook:
   `curl "https://api.telegram.org/bot<TELEGRAM_BOT_TOKEN>/getWebhookInfo"`
6. In your new Telegram bot run `/start`, `/stop`, `/start` (because tasks are sent to subscribed users)
7. Run in console: `php artisan notify:tasks`
8. In runtime there should be run: `php artisan queue:work`

swagger documentation: http://localhost:8080/api/documentation

![Example](assets/ready-telegram-bot-example.jpeg)
