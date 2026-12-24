# Kalpak Holidays

Website, booking system and admin panel for Kalpak Holidays: Kerala tour packages, cabs, Ayurveda stays and group tours. Plain PHP 8.1+ with SQLite or MySQL. No build step and no packages to install, so it runs on ordinary cPanel hosting.

## Run it on your computer

    php -S 127.0.0.1:8099 -t public public/index.php

Open http://127.0.0.1:8099. The database and starting content are created on the first visit. For the admin panel open `/admin` and use the key in `storage/setup-key.txt` to create the first login.

Check everything: `php tests/smoke.php` (uses its own temporary database).

## Put it on cPanel

With SSH: put the server details in `scripts/deploy.local` (see the top of `scripts/deploy.sh`), run `sh scripts/deploy.sh check`, then `sh scripts/deploy.sh`. Steps 1, 4 and 6 to 8 below still apply.

By hand:

1. Choose PHP 8.1 or newer, with `pdo_sqlite` or `pdo_mysql`, `gd`, `mbstring` and `exif`.
2. Upload `app` and `storage` to the home folder, beside `public_html`, not inside it.
3. Upload the contents of `public` into `public_html`, including `.htaccess`.
4. Copy `app/config.local.example.php` to `app/config.local.php` and set the site address and sender email. Set the MySQL details, or remove those three lines to use SQLite.
   SQLite is what this build was tested on. MySQL is supported in the code but has not been tried yet, so run a test booking and one admin edit if you choose it.
5. Make `storage` and `public_html/uploads` writable by PHP.
6. Open `/admin`, enter the key from `storage/setup-key.txt`, and create the first login.
7. Turn on SSL, then uncomment the HTTPS lines in `public_html/.htaccess`.
8. Send one test booking and check that the alert email arrives.

Back up the database (`storage/kalpak.sqlite` or MySQL) and `public_html/uploads`.

## Before launch

The dashboard lists what is missing. These need the client:

- Phone, WhatsApp, email and address. Until they are set, call and WhatsApp buttons open the contact page.
- Packages, itineraries, inclusions, the vehicle list and the About text are **drafts** written for this build. Check each one.
- Prices and per-km rates are empty and show as "on request".
- Reviews are empty. The section stays hidden until a real one is added.
- Place photos are open-licence pictures from Wikimedia Commons. Replace them with the client's own in the admin panel. The cab in the photos is not a Kalpak vehicle.

## Where things are

| Path | What it holds |
|---|---|
| `public/` | The web root: `index.php`, styles, scripts, pictures, uploads |
| `app/routes.php` | Public pages |
| `app/booking.php` | Form checks, saving and emails |
| `app/admin.php` | Admin panel |
| `app/seed.php` | Starting content, used once |
| `app/photos.php` | Photographers and licences, shown on `/credits` |
| `app/views/` | Page templates |
| `tools/make_cabs.py` | Draws the vehicles |
| `tools/export_preview.mjs` | Makes a static click-through copy |

## Credits

Place and cab photos are from Wikimedia Commons under CC BY, CC BY-SA and CC0 licences. They allow commercial use, but each photographer must be credited, so keep the `/credits` page while the photos are in use. The Ayurveda picture comes from the Cyberbix proposal for this project; replace it with a photo of the real centre. The Kerala outline is simplified from [geohacker/kerala](https://github.com/geohacker/kerala), based on datameet.org/maps. Font: Anek Malayalam by Ek Type, SIL Open Font License.
