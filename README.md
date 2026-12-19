# chedcodes.com

The CHEDCODES website with a content admin at `/admin`. Laravel 13, SQLite, plain Blade and CSS (no build step).

See **INSTALL.md** for putting it online on Chajio, the setup page, emails and updates.

- `resources/views/site`: the public pages (design: CHEDCODES Concept B, light and dark)
- `resources/views/admin`: the admin
- `public/vendor`: Summernote 0.9.1 and jQuery 3.7.1 (MIT), served from the site itself
- `app/Support/Html.php`: cleans what the rich editor saves
- `app/Support/Content.php`: every editable line of page text, with the text it starts with
- `database/seeders/DatabaseSeeder.php`: the starting content
