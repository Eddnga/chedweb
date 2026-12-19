# chedcodes.com: the website with its own admin

The CHEDCODES website (same design as before, light and dark) plus an admin at `/admin` where you manage:

- **Page text & photos**: every line and picture on the home page, contact details, WhatsApp, social links, SEO
- **Services**: the three cards and the services in each
- **Products**: CHED Ops, NFC cards and any new product, each with its own page and order form
- **Work**: portfolio projects with photos and the story
- **Blog**: articles in a rich editor (Summernote, with code view and photo upload), tags, drafts and scheduled publishing
- **Testimonials**
- **Requests**: everyone who sends a form (Book a free call, product orders), with status, notes, WhatsApp reply and CSV download
- **Subscribers**: newsletter sign-ups, with CSV download and unsubscribe links
- **Visitor insights**: page views, visitors, countries and cities, devices, where people came from, busiest hours (private, no cookies)
- **Site settings**: business details (address, opening hours, map link), contacts and WhatsApp, social links,
  Google review links, and search & sharing (home title, keywords, share picture, icon, logos)
- **Analytics & search**: Google Analytics 4 (with lead, sign-up, WhatsApp and reading events), Search Console and Bing codes
- **People & password**: who can sign in

Every page has search titles and descriptions (with a live length counter and Google preview in the admin), a
1200×630 picture for link previews on WhatsApp, Facebook, LinkedIn and X, the CHEDCODES icon in every size,
a sitemap (with photos), robots.txt and an llms.txt summary for AI assistants. The home page has a FAQ section,
and Google gets structured data for the business (address, hours, contacts), each service, article and project,
the FAQs and the breadcrumbs. On the live site, new and changed pages are sent to Bing through IndexNow.

Visitors get light or dark automatically from their phone or computer, and can switch with the sun/moon button (it is remembered).

---

## 1. On your PC: build the zip

Needs PHP 8.4 and Composer (the same as CHED Ops). In the project folder:

```
composer install
php artisan test
composer install --no-dev --optimize-autoloader
tar -a -c -f ..\chedcodes-site.zip --exclude=.git --exclude=.env --exclude=tests --exclude=database/*.sqlite --exclude=storage/logs/*.log --exclude=storage/framework/sessions/* --exclude=storage/framework/cache/data/* --exclude=storage/framework/views/*.php --exclude=public/uploads/*/* *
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

### If chedcodes.com has to stay on public_html

1. Move everything that is in `public_html` now (the old site) into a backup folder, or download it and delete it.
   The old `index.html` must go, or it is shown instead of the new site.
2. Extract the zip into your **home folder** as `chedcodes-site` (next to `public_html`, not inside it).
3. Copy everything inside `chedcodes-site/public` into `public_html`, including the hidden `.htaccess` file.
4. Carry on from step 4 above (`.env` goes in `chedcodes-site`, not in `public_html`).

`index.php` finds the `chedcodes-site` folder by itself, and photos you upload go into `public_html/uploads`.
On updates, copy `chedcodes-site/public/css`, `js`, `vendor` and `.htaccess` into `public_html` again.

## 3. Emails for new requests

Every request is saved in the admin whether or not email works. To also get an email:

- Put the address in **Site settings → Contact & WhatsApp → "Send new requests to this email"**.
- Chajio blocks the mail ports, so use the **mail bridge** (the same one as CHED Ops):
  1. Open `bridge/mail-bridge.php`, set `KEY` to a new long random code, upload it to the hosting where your
     mailbox lives (the server behind mail.chedcodes.com), e.g. `public_html/mail-bridge.php`.
  2. In `.env`: `MAIL_MAILER=bridge`, `MAIL_BRIDGE_URL=https://that-host/mail-bridge.php`, `MAIL_BRIDGE_KEY=` the same code.
- Until then, `MAIL_MAILER=log` keeps the emails in `storage/logs` instead.

## Updating later

Build the zip of just the changed folders on your PC:

```
git archive -o ..\chedcodes-site-update.zip HEAD app bootstrap/app.php config resources routes public/css public/js public/vendor public/.htaccess public/uploads/.htaccess database/migrations
```

On the server delete `app`, `config`, `resources`, `routes`, `public/css`, `public/js` and `public/vendor`, extract the zip, then open the setup page
(set `SETUP_TOKEN` again) and press **Set up / update the database**.

Never delete `database/`, `public/uploads/`, `storage/` or `.env` on the server: they hold the content, the photos and the settings.

## Security check before and after going live

`.env` on the server must have:

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://chedcodes.com
SESSION_SECURE_COOKIE=true
```

`APP_DEBUG=true` on a live site shows your settings to anyone who causes an error, so it must stay `false`.

Already built in:
- The code, database, `.env` and logs live outside the public folder. Only `public` (or `public_html`) can be reached.
- Hidden files, databases, backups and logs are blocked even if one ends up in the public folder.
- HTTP is sent to HTTPS, and browsers are told to always use HTTPS.
- Pages can't be put inside another site's frame (stops click-jacking), and there are no MIME tricks or directory listings.
- Uploads must be real pictures, get random names, and nothing in `uploads` can run as a script.
- Article HTML is cleaned (no scripts, only YouTube/Vimeo/Google embeds).
- Sign-in: 6 tries a minute per person, new session on sign-in, passwords of 10+ characters, stored hashed.
- Forms: CSRF tokens, a bot trap, and a few sends a minute per visitor.
- The admin is kept out of Google and out of shared caches. The setup page only exists while `SETUP_TOKEN` is set.

After it is live, check:
1. `https://chedcodes.com/.env` → must say Forbidden or Not found.
2. `https://chedcodes.com/setup/anything` → Not found (once `SETUP_TOKEN` is empty).
3. `http://chedcodes.com` → jumps to `https://`.
4. A test of the headers at https://securityheaders.com → grade A expected.
5. Run `composer audit` on your PC now and then: it lists known security holes in the packages.

## After going live: Google

1. Admin → **Site settings**: fill in the address, phone, opening hours, map link and Google review link
   exactly as they are on your Google Business Profile.
2. Admin → **Analytics & search**: paste the Google Analytics Measurement ID (G-…) and the Search Console HTML tag, save.
3. In Search Console click **Verify**, then **Sitemaps** → add `sitemap.xml`.
4. In Bing Webmaster Tools choose **Import from Google Search Console**.
5. Check a link preview at https://developers.facebook.com/tools/debug/ (WhatsApp uses the same tags).
6. In Google Analytics → Admin → Key events, mark `generate_lead` and `sign_up`.

## Backups

Download `database/database.sqlite` and the `public/uploads` folder now and then. That is the whole website content.
