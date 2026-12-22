# مجمع دار العلوم الأثرية — موقع الكلية والمدرسة والمكتبة

Laravel 12 (Blade) · plain CSS in `public/css` · vanilla JS in `public/js` · no Node build step.
Content source: «الدليل الشامل — قسم التعليم عن بُعد ١٤٤٨هـ».

```bash
composer install && cp .env.example .env && php artisan key:generate
php artisan migrate   # sqlite
php artisan serve
```

Pages: `/` `/college` `/school` `/maqra` (القرآن، السنة، المتون العلمية) `/library` `/path` `/register` — `/matun` redirects to `/maqra#matun`
Content arrays: `app/Data/*Data.php` · Views: `resources/views/pages` · Animation engine: `public/js/app.js` + `public/css/animations.css`.

## Admin dashboard (AdminLTE 4 + Fortify)

`/admin` — library management for admins: add, edit, hide and delete books, and upload their digital copies.

- UI: AdminLTE 4 RTL + Bootstrap 5.3 + Bootstrap Icons, vendored in `public/vendor/` (no build step). Theme overrides: `public/css/admin.css`.
- Auth: Laravel Fortify (login, logout, forgot/reset password, profile and password update). Registration is off; only users with `is_admin = 1` can sign in.
- Create or promote an admin:

  ```bash
  php artisan athariyah:admin you@example.com --name="الاسم" --password="a-strong-password"
  ```

- Books live in the `books` table. The migration seeds it with the full catalogue from `LibraryData`, so `/library` reads from the database (falling back to the static list if the table is missing or empty).
- Password-reset emails need `MAIL_*` configured in `.env`.

### Book files: stored on the hosting server (default)

Uploaded book files are saved with Laravel's **public** storage on the hosting server, in `storage/app/public/library/`, under random file names. Visitors open them from the library through `/library/books/{id}/file`, which checks that the book is published and then forwards to the public file at `/storage/library/<file>`.

Once per server:

```bash
php artisan storage:link        # creates public/storage -> storage/app/public
```

- The admin dashboard shows a warning, with this command, until the link exists.
- The server must be able to write to `storage/`.
- PHP's upload limits must allow the file size you need (up to 100 MB by default): `upload_max_filesize` and `post_max_size` in the hosting panel or `php.ini`.
- **Keep `storage/app/public` when redeploying and include it in backups.** It holds the uploaded books.
- Files are public: anyone with a file's direct `/storage/...` link can open it, even after the book is hidden. Hiding a book only removes its link from the site.

Limits (types, size) are in `config/athariyah.php` → `books`.

### Optional: Cloudflare R2 instead

Set `BOOKS_DISK=r2` and the `R2_*` values in `.env`: `R2_ACCESS_KEY_ID`, `R2_SECRET_ACCESS_KEY`, `R2_BUCKET`, and `R2_ENDPOINT=https://<ACCOUNT_ID>.r2.cloudflarestorage.com`. Files are then stored privately in R2, and visitors get a short-lived signed link. If `BOOKS_DISK=r2` is set without R2 keys, the site uses the hosting server.
