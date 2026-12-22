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

Uploaded book files are saved with Laravel's **public** disk, which on this site saves **straight into `public/storage`** (`public/storage/library/`, random file names). No `php artisan storage:link` is needed: shared hosts such as Hostinger block the `symlink()`/`exec()` functions it uses. Visitors open a file from the library through `/library/books/{id}/file`, which checks that the book is published and then forwards to `/storage/library/<file>`, served directly by the web server.

- The server must be able to write to `public/storage`. Laravel creates the folder on the first upload, and the admin dashboard warns if it can't.
- PHP's upload limits must allow the file size you need (up to 100 MB by default): `upload_max_filesize` and `post_max_size` in the hosting panel or `php.ini`.
- **Keep `public/storage` when redeploying and include it in backups.** It holds the uploaded books. It is git-ignored, so `git pull` doesn't touch it.
- Files uploaded before this change, which were saved in `storage/app/public`, are moved into `public/storage` automatically the first time they are opened.
- Files are public: anyone with a file's direct `/storage/...` link can open it, even after the book is hidden. Hiding a book only removes its link from the site.

Limits (types, size) are in `config/athariyah.php` → `books`.

### Optional: Cloudflare R2 instead

Set `BOOKS_DISK=r2` and the `R2_*` values in `.env`: `R2_ACCESS_KEY_ID`, `R2_SECRET_ACCESS_KEY`, `R2_BUCKET`, and `R2_ENDPOINT=https://<ACCOUNT_ID>.r2.cloudflarestorage.com`. Files are then stored privately in R2, and visitors get a short-lived signed link. If `BOOKS_DISK=r2` is set without R2 keys, the site uses the hosting server.
