# Deploy ThreadPilot ke Laravel Forge

Panduan ini mengandaikan repo ThreadPilot sudah di-push ke GitHub (bukan dilakukan secara automatik oleh sesi ini — lihat nota di hujung).

## 1. Sebelum Mula

- [ ] Repo GitHub sedia (private disyorkan — kod ini uruskan token akses & data pengguna sebenar).
- [ ] Akaun [Laravel Forge](https://forge.laravel.com) + akaun pembekal server (DigitalOcean/AWS/Hetzner/dll) disambungkan.
- [ ] Domain (cth. `app.threadpilot.my`) — DNS boleh ditunjukkan ke IP server selepas server dicipta.
- [ ] Kunci/kredential production sedia (atau boleh diisi kemudian, mod fake boleh kekal aktif buat sementara):
  - OpenAI API key
  - Meta App (Threads) — `client_id`, `client_secret` (perlukan app review Meta untuk scope `threads_content_publish`, proses ini boleh ambil beberapa hari — mula awal)
  - CHIP Collect — secret key, brand ID, public key webhook
  - Google OAuth Client ID/Secret
  - SMTP/Mailgun/Resend untuk hantar e-mel OTP sebenar

## 2. Cipta Server di Forge

1. Forge → **Create Server** → pilih pembekal, saiz server (minimum 1GB RAM munasabah untuk mula; upgrade ikut trafik).
2. Pilih **PHP 8.4** sebagai versi PHP semasa provisioning.
3. **Database**: pilih MySQL 8.4 (bukan MariaDB) semasa provisioning server supaya padan sepenuhnya dengan target production PRD — jika server sedia ada guna MariaDB, migrasi kekal serasi (tiada ciri MySQL-8-sahaja digunakan dalam skema).
4. Tunggu provisioning selesai (~5-10 minit).

## 3. Cipta Site

1. Dalam server Forge → **Sites** → **New Site**.
2. Root domain: `app.threadpilot.my` (atau domain pilihan anda).
3. Web directory: `/public` (default Laravel — Forge sudah set betul).
4. PHP version: 8.4.
5. Cipta pangkalan data baru dari skrin yang sama (nama: `threadpilot`, cipta user DB berasingan — jangan guna root).

## 4. Sambung Repo GitHub

1. Site → **Git Repository** → sambungkan akaun GitHub → pilih repo `threadpilot`, branch `master`/`main`.
2. Forge akan clone repo ke server.
3. **Matikan "Quick Deploy"** buat sementara sehingga env vars & deploy script (langkah 5-6) sedia — elak deploy separuh siap ke production.

## 5. Environment Variables (`.env`)

Site → **Environment** — salin kandungan `.env.example` dan isi nilai sebenar. Perkara penting:

```env
APP_NAME=ThreadPilot
APP_ENV=production
APP_KEY=                      # jana semula khusus untuk production, JANGAN guna kunci dev
APP_DEBUG=false                # WAJIB false di production
APP_URL=https://app.threadpilot.my

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=threadpilot
DB_USERNAME=threadpilot
DB_PASSWORD=                  # kredential DB production (dari langkah 3.5)

SESSION_DRIVER=database
QUEUE_CONNECTION=redis         # install Redis di server (Forge: "Redis" di bawah server services)
CACHE_STORE=redis

MAIL_MAILER=smtp               # atau mailgun/resend — jangan guna 'log' di production
MAIL_HOST=...
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS=hello@threadpilot.my

AI_FAKE_MODE=false
OPENAI_API_KEY=sk-...
OPENAI_MODEL=gpt-4o-mini

THREADS_FAKE_MODE=false
THREADS_CLIENT_ID=...
THREADS_CLIENT_SECRET=...
THREADS_REDIRECT_URI="${APP_URL}/connect-threads/callback"

CHIP_FAKE_MODE=false
CHIP_ENV=live                   # tukar ke "test" untuk staging/uji dulu sebelum live
CHIP_SECRET_KEY_TEST=...
CHIP_SECRET_KEY_LIVE=...
CHIP_BRAND_ID=...
CHIP_WEBHOOK_PUBLIC_KEY=...     # public key yang CHIP bagi semasa daftar webhook (langkah 9)
CHIP_WEBHOOK_URL="${APP_URL}/api/webhooks/chip"

GOOGLE_CLIENT_ID=...
GOOGLE_CLIENT_SECRET=...
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"

SHORT_LINK_BASE_URL="${APP_URL}/l"
```

> **Kunci luar boleh diisi berperingkat.** Mod fake (`*_FAKE_MODE=true`) boleh kekal aktif untuk mana-mana integrasi yang belum sedia (cth. semasa menunggu app review Meta) — aplikasi tetap berfungsi penuh, cuma tidak akan buat panggilan API sebenar untuk bahagian itu.

Jana `APP_KEY` production yang berasingan (jangan salin dari `.env` tempatan):
```bash
php artisan key:generate --show   # jalankan dari mesin lain, salin hasil ke Forge env
```

## 6. Deploy Script

Site → **App** → **Deploy Script** — gantikan dengan:

```bash
cd /home/forge/app.threadpilot.my
git pull origin $FORGE_SITE_BRANCH

$FORGE_COMPOSER install --no-dev --no-interaction --prefer-dist --optimize-autoloader

( flock -w 10 9 || exit 1
    echo 'Restarting FPM...'; sudo -S service $FORGE_PHP_FPM reload ) 9>/tmp/fpmlock

npm ci
npm run build

$FORGE_PHP artisan migrate --force
$FORGE_PHP artisan storage:link
$FORGE_PHP artisan config:cache
$FORGE_PHP artisan route:cache
$FORGE_PHP artisan view:cache
$FORGE_PHP artisan queue:restart
```

## 7. SSL

Site → **SSL** → **LetsEncrypt** → masukkan domain → **Obtain Certificate**. Forge akan urus renewal automatik.

## 8. Queue Worker (Daemon)

Site → **Queue** → **New Worker**:
- Connection: `redis`
- Queue: `default`
- Processes: 1-2 untuk mula (naikkan ikut beban)
- Timeout: 120 (job AI/publish boleh ambil beberapa saat)
- Sleep: 3
- Tries: biar default (job sendiri (`PublishScheduledPostJob`) sudah tetapkan `$tries = 3` + backoff sendiri)

## 9. Scheduler (Cron)

Server → **Scheduler** — Forge secara automatik tambah entri cron berikut semasa provisioning (sahkan wujud):
```
* * * * * php /home/forge/app.threadpilot.my/artisan schedule:run >> /dev/null 2>&1
```
Ini akan jalankan `posts:publish-due` (setiap minit) dan `analytics:pull-insights` (harian) yang didaftarkan dalam `routes/console.php`.

## 10. Daftar Webhook CHIP

Dalam portal CHIP Collect → **Webhooks** → tambah URL: `https://app.threadpilot.my/api/webhooks/chip`. CHIP akan bagi **public key** — masukkan ke `CHIP_WEBHOOK_PUBLIC_KEY` dalam env Forge, kemudian `php artisan config:cache` semula (atau re-deploy).

## 11. Daftar Redirect URI (Google & Threads)

- **Google Cloud Console** → OAuth Client → Authorized redirect URIs → tambah `https://app.threadpilot.my/auth/google/callback`.
- **Meta App Dashboard** (Threads) → Redirect URIs → tambah `https://app.threadpilot.my/connect-threads/callback`.

## 12. Aktifkan Quick Deploy

Selepas langkah 5-11 selesai dan first manual deploy berjaya (Site → **Deploy Now**), aktifkan **Quick Deploy** supaya push ke branch production auto-deploy.

## 13. Semakan Selepas Deploy

- [ ] `https://app.threadpilot.my` — daftar akaun, sahkan OTP e-mel benar-benar sampai.
- [ ] `php artisan queue:work` (daemon) — cuba jadual satu post, sahkan auto-post berfungsi (atau tetap mod fake sehingga Meta App diluluskan).
- [ ] Cuba langgan plan (mod fake dahulu; mod sebenar selepas CHIP kunci diisi) — sahkan webhook `signature_valid = true` dalam jadual `webhook_logs`.
- [ ] `APP_DEBUG=false` disahkan — halaman ralat tidak dedah stack trace kepada pengguna.

---

## Nota: GitHub & Git Push

Sesi pembangunan ini **tidak** push kod ke GitHub atau cipta repo GitHub secara automatik — repo git tempatan sahaja (`git init` + commit tempatan) ditubuhkan setakat ini. Untuk teruskan ke Forge:

1. Cipta repo baru di GitHub (private disyorkan).
2. ```bash
   git remote add origin git@github.com:<username>/threadpilot.git
   git push -u origin master
   ```
3. Sambungkan repo tersebut di Forge (langkah 4 di atas).
