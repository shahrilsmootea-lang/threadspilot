# ThreadPilot

SaaS Malaysia untuk penjanaan caption AI dan penjadualan auto-post ke [Threads](https://threads.net) — dibina untuk seller online, affiliate marketer, dan content creator. Lihat [`ThreadPilot-PRD.md`](../ThreadPilot-PRD.md) untuk skop produk penuh.

## Stack

| Lapisan | Teknologi |
|---|---|
| Framework | Laravel 13, PHP 8.4 |
| Frontend interaktif | Livewire 3 (Class API) + Alpine.js |
| Styling | Tailwind CSS 3 (token warna tersuai, lihat `tailwind.config.js`) + Plus Jakarta Sans (self-hosted) |
| Pangkalan data | MySQL 8.4 (production) / MariaDB (dev tempatan via XAMPP) |
| Queue | Database driver (dev) / Redis (disyorkan production) |
| Testing | Pest |
| AI | OpenAI (`openai-php/client`) — abstrak di sebalik `CopywritingServiceInterface` |
| Threads | Meta Graph API — abstrak di sebalik `ThreadsClientInterface` |
| Pembayaran | CHIP Collect (chip-in.asia) |
| Auth | Laravel Breeze (Livewire) + Socialite (Google) + OTP e-mel tersuai |

## Mod Fake (pembangunan tanpa API key sebenar)

Setiap integrasi luaran (OpenAI, Threads, CHIP) mempunyai implementasi "fake" yang aktif secara default (`AI_FAKE_MODE`, `THREADS_FAKE_MODE`, `CHIP_FAKE_MODE` semuanya `true` dalam `.env.example`). Ini membolehkan seluruh aplikasi — daftar, sahkan OTP, sambung Threads, jana caption, jadual post, auto-post, langgan plan, webhook — diuji sepenuhnya tanpa sebarang kunci API sebenar:

- **AI**: `FakeCopywritingService` pulangkan caption/hook/hashtag contoh mengikut niche & tone.
- **Threads**: `FakeThreadsClient` + skrin consent tiruan (`/connect-threads/fake-consent`) — sambung "akaun" tanpa Meta App.
- **CHIP**: skrin checkout tiruan (`/billing/fake-checkout/{plan}`) — aktifkan langganan terus tanpa akaun CHIP.

Tukar kepada `false` + isi kunci sebenar dalam `.env` bila sedia untuk integrasi produksi.

## Setup Tempatan

1. **Keperluan**: PHP 8.4, Composer, Node 20+, MySQL/MariaDB.
2. Klon/salin projek, kemudian:
   ```bash
   composer install
   npm install
   cp .env.example .env
   php artisan key:generate
   ```
3. Cipta pangkalan data `threadpilot` dan kemaskini `DB_*` dalam `.env` mengikut kredential anda.
4. ```bash
   php artisan migrate --seed   # seed Plan (Starter/Pro/Business) & 8 Niche
   php artisan storage:link
   npm run build                # atau `npm run dev` untuk mod pembangunan
   ```
5. ```bash
   php artisan serve
   ```
   Layari `http://127.0.0.1:8000`.

### Queue worker & scheduler (perlu berjalan untuk auto-post & jana OTP kod segera)

```bash
php artisan queue:work        # proses job: PublishScheduledPostJob, ProcessChipWebhookJob, dll
php artisan schedule:work     # jalankan cron tempatan (posts:publish-due setiap minit, analytics:pull-insights harian)
```

Tanpa `queue:work` berjalan, job akan menunggu dalam jadual `jobs` sehingga worker seterusnya dimulakan.

### Ujian

```bash
php artisan test              # atau ./vendor/bin/pest
```

## Struktur Kod Penting

- `app/Livewire/` — semua 6 skrin (Onboarding, Generator, Dashboard, Calendar, Pricing, Settings) sebagai komponen Livewire Class API.
- `app/Contracts/` + `app/Services/{AI,Threads,Chip}/` — abstraksi integrasi luaran (interface + implementasi real/fake).
- `app/Jobs/` — `PublishScheduledPostJob` (auto-post terjadual, Cara A), `ProcessChipWebhookJob`, `PullThreadsInsightsJob`.
- `app/Policies/PostPolicy.php` — penguatkuasaan kuota post ikut plan.
- `database/migrations/` — skema penuh (lihat urutan fail untuk rujukan bulat `posts` ↔ `short_links`).
- `docs/DEPLOY-FORGE.md` — panduan deploy ke Laravel Forge.

## Posting ke Threads: Cara A vs Cara B

Meta App review (untuk Threads API rasmi) ditunda buat masa ini — auto-post dihantar melalui **Chrome extension** (`extension/`) yang mengautomasikan composer threads.net dalam sesi log masuk user sendiri, bukan panggilan API server-side.

- **Cara B (default, `THREADS_MODE=extension`)**: server sedia `routes/api.php` (`/api/v1/*`, Sanctum token) untuk extension poll/lapor status post. Lihat `docs/EXTENSION-TESTING.md` untuk cara load & uji extension.
- **Cara A (`THREADS_MODE=api`)**: bila Meta App diluluskan, tukar flag ni — `posts:publish-due` cron + `PublishScheduledPostJob` (server publish terus via `ThreadsClientInterface`) hidup semula tanpa ubah kod lain.

## Deploy

Lihat [`docs/DEPLOY-FORGE.md`](docs/DEPLOY-FORGE.md) untuk langkah penuh deploy ke Laravel Forge.
