#!/usr/bin/env bash
# Creates a fresh Laravel app with the invAIse SDK and this example's files (invaise #764).
# Needs PHP 8.2+ and Composer. Usage: ./setup.sh [folder]   (default: invaise-laravel-example-app)
set -euo pipefail
here="$(cd "$(dirname "$0")" && pwd)"
app="${1:-invaise-laravel-example-app}"
composer create-project laravel/laravel "$app"
cd "$app"
composer require invaise/invaise-php
cp -r "$here/app" "$here/routes" "$here/resources" .
# The webhook comes from invAIse, not from a browser form: no CSRF token.
php -r '
$f = "bootstrap/app.php"; $s = file_get_contents($f);
if (!str_contains($s, "invaise/webhook")) {
  $s = str_replace("->withMiddleware(function (Middleware \$middleware): void {", "->withMiddleware(function (Middleware \$middleware): void {\n        \$middleware->validateCsrfTokens(except: [\"invaise/webhook\"]);", $s, $n);
  if (!$n) { $s = str_replace("->withMiddleware(function (Middleware \$middleware) {", "->withMiddleware(function (Middleware \$middleware) {\n        \$middleware->validateCsrfTokens(except: [\"invaise/webhook\"]);", $s, $n); }
  if (!$n) { fwrite(STDERR, "Add \$middleware->validateCsrfTokens(except: [\"invaise/webhook\"]) to bootstrap/app.php yourself\n"); }
  file_put_contents($f, $s);
}'
cat "$here/.env.example" >> .env
echo "Done. Fill in the INVAISE_* values in $app/.env, then: cd $app && php artisan serve"
