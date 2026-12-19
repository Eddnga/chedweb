# chedcodes.com: the website with its own admin

The CHEDCODES website (same design as before, light and dark) plus an admin at `/admin` where you manage:

- **Page text & photos**: every line and picture on the home page, contact details, WhatsApp, social links, SEO
- **Services**: the three cards and the services in each
- **Products**: CHED Ops, NFC cards and any new product, each with its own page and order form
- **Work**: portfolio projects with photos and the story
- **Blog**: articles with photos, tags, drafts and scheduled publishing
- **Testimonials**
- **Requests**: everyone who sends a form (Book a free call, product orders), with status, notes, WhatsApp reply and CSV download
- **Subscribers**: newsletter sign-ups, with CSV download and unsubscribe links
- **People & password**: who can sign in

Visitors get light or dark automatically from their phone or computer, and can switch with the sun/moon button (it is remembered).

---

## 1. On your PC: build the zip

Needs PHP 8.4 and Composer (the same as CHED Ops). In the project folder:

```
composer install
php artisan test
composer install --no-dev --optimize-autoloader
tar -a -c -f ..\chedcodes-site.zip --exclude=.git --exclude=.env --exclude=tests --exclude=database/*.sqlite --exclude=storage/logs/*.log *
composer install
```

The last line puts the test tools back on your PC.

Also make the two secret codes (keep them out of chats):

```
php artisan key:generate --show
php -r "echo bin2hex(random_bytes(24)), PHP_EOL;"
```

The first is `APP_KEY` (set once, never change it). The second is `SETUP_TOKEN`.

## 2. On the hosting (Chajio MyPanel)

1. **Back up the current site**: download the files that chedcodes.com shows today.
2. **Files**: upload `chedcodes-site.zip` to your home folder and extract it into a folder called `chedcodes-site`.
3. **Domains → chedcodes.com**: set the document root to `chedcodes-site/public`. PHP 8.4.
4. **Create `chedcodes-site/.env`** (copy `.env.example`), and fill in `APP_KEY` and `SETUP_TOKEN`.
5. Open **`https://chedcodes.com/setup/YOUR-SETUP-TOKEN`**:
   - press **Set up / update the database** (makes `database/database.sqlite` and adds the starting content),
   - create the **first admin** (your name, email, a password of 10+ characters).
6. Sign in at **`https://chedcodes.com/admin`**.
7. Empty `SETUP_TOKEN=` in `.env`, then delete `bootstrap/cache/config.php` if it exists.

If the panel will not let you change the document root of chedcodes.com, stop there: the files need a small
change for that layout (uploads and paths), so ask for the "public_html" version.

## 3. Emails for new requests

Every request is saved in the admin whether or not email works. To also get an email:

- Put the address in **Page text & photos → Contact → "Send new requests to this email"**.
- Chajio blocks the mail ports, so use the **mail bridge** (the same one as CHED Ops):
  1. Open `bridge/mail-bridge.php`, set `KEY` to a new long random code, upload it to the hosting where your
     mailbox lives (the server behind mail.chedcodes.com), e.g. `public_html/mail-bridge.php`.
  2. In `.env`: `MAIL_MAILER=bridge`, `MAIL_BRIDGE_URL=https://that-host/mail-bridge.php`, `MAIL_BRIDGE_KEY=` the same code.
- Until then, `MAIL_MAILER=log` keeps the emails in `storage/logs` instead.

## Updating later

Build the zip of just the changed folders on your PC:

```
git archive -o ..\chedcodes-site-update.zip HEAD app config resources routes public/css database/migrations
```

On the server delete `app`, `config`, `resources`, `routes` and `public/css`, extract the zip, then open the setup page
(set `SETUP_TOKEN` again) and press **Set up / update the database**.

Never delete `database/`, `public/uploads/`, `storage/` or `.env` on the server: they hold the content, the photos and the settings.

## Backups

Download `database/database.sqlite` and the `public/uploads` folder now and then. That is the whole website content.
