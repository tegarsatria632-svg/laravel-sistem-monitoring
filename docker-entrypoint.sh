#!/bin/sh
set -e

cd /app
mkdir -p storage/app/public/evidence storage/app/private storage/app/temp \
    storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs

(
  MIGRATE_URL="${DATABASE_URL_UNPOOLED:-${POSTGRES_URL_NON_POOLING:-${DATABASE_URL:-$POSTGRES_URL}}}"
  if [ -n "$MIGRATE_URL" ]; then
    DB_URL="$MIGRATE_URL" DATABASE_URL="$MIGRATE_URL" php -r '
      require "vendor/autoload.php";
      $app = require "bootstrap/app.php";
      $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
      try {
        $locked = true;
        if (config("database.default") === "pgsql") {
          $row = Illuminate\Support\Facades\DB::selectOne("SELECT pg_try_advisory_lock(6624600099) AS locked");
          $locked = !empty($row->locked);
        }
        if ($locked) {
          try {
            Illuminate\Support\Facades\Artisan::call("migrate", ["--force" => true]);
            if (Illuminate\Support\Facades\Schema::hasTable("users") && App\Models\User::count() === 0) {
              Illuminate\Support\Facades\Artisan::call("db:seed", ["--force" => true]);
            }
          } finally {
            if (config("database.default") === "pgsql") {
              Illuminate\Support\Facades\DB::select("SELECT pg_advisory_unlock(6624600099)");
            }
          }
        }
      } catch (\Throwable $e) {
        error_log("Startup migrate/seed error: " . $e->getMessage());
      }
    '
  fi
) &

exec frankenphp run --config /etc/frankenphp/Caddyfile
