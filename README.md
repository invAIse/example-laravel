# invAIse SDK example: Laravel

A minimal Laravel app that uses [`invaise/invaise-php`](../../php) to

1. start a hosted checkout (`InvaiseExampleController@checkout`),
2. activate, validate and deactivate a licence key (`InvaiseExampleController@license`),
3. receive webhooks, verified by the `invaise.webhook` middleware (`InvaiseWebhookController`).

This folder holds only the app's own files. `setup.sh` makes a fresh Laravel app, installs the SDK and copies them in:

```bash
./setup.sh my-invaise-app     # needs PHP 8.2+ and Composer
cd my-invaise-app
# fill in the INVAISE_* values at the end of .env (see below)
php artisan serve             # http://127.0.0.1:8000
```

| Variable | Where in invAIse |
|---|---|
| `INVAISE_BASE_URL` | `https://app.invaise.com` (or a test server you were given) |
| `INVAISE_CHECKOUT_KEY`, `INVAISE_CHECKOUT_SECRET` | Brands → (brand) → Checkout API |
| `INVAISE_PRODUCT_ID` | the product's id (on the product, and in its shortcode) |
| `INVAISE_LICENSE_KEY`, `INVAISE_LICENSE_SECRET` | Organisation → Products & licences → License API |
| `INVAISE_WEBHOOK_SECRET` | Organisation → Products & licences → Product lines → Webhook |

For webhooks invAIse needs a public https URL: deploy the app (or use a tunnel), enter `https://<your app>/invaise/webhook` under **Product lines → Webhook**, and click **Send test event**; the event appears in `storage/logs/laravel.log`.
