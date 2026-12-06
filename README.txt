Shree Sadguru Steel Agency website (Core PHP + MySQL)

NEW INSTALL
1. Create an empty MySQL database and user in your hosting panel.
2. Upload all files to public_html. Needs PHP 7.4+, PDO MySQL, Apache mod_rewrite.
3. Open yourdomain.com/install/ and enter the database details and admin login.
4. Log in at yourdomain.com/admin/ and delete the install folder.

UPGRADING AN EXISTING SITE
Upload and overwrite all files EXCEPT config.php and the uploads folder. The database upgrades itself on the first page load
(two new tables are created and the default home sections are added). Your products, categories and settings are not changed.

HOME PAGE FROM THE ADMIN
Site settings > Home page: heading, text, background photo, background video (MP4 or WebM, under 20 MB), About image.
Home sections: every block of the home page. Change the order, heading, text, image, button, background colour, or hide it.
Section items: the cards, steps, gallery photos and questions inside a section. Choose the section, then add the item and its image.
Section types: Image and text, Steps, Cards with images, Photo gallery, Full width image banner, Questions and answers, Product categories,
Verify before you pay, Brands, Testimonials, Areas, Blog, Quotation bar, Daily rates, Registered business strip, About us.

IMAGE SIZES (JPG, PNG or WebP)
Hero photo 1920 x 1000. Banner 1920 x 900. About and Image and text 1200 x 900. Cards 1000 x 750. Gallery 1200 x 900. Keep each under 1 MB.
Large videos depend on the host upload limit (post_max_size and upload_max_filesize in PHP).

V3 DESIGN UPGRADE (what changed)
Files changed: assets/css/style.css, assets/js/main.js, includes/core.php, includes/layout.php, includes/sections.php, includes/views.php.
New folder: assets/img/stock/ (optimised photos used when a home section has no image of its own).
Social icons: set Instagram / Facebook / YouTube links in Admin > Site settings > Footer and social links. WhatsApp uses your WhatsApp number.
Fonts: default is now Poppins (headings) + Inter (body). The old default Noto Serif is mapped to Poppins automatically.
To upgrade a live site: upload everything EXCEPT config.php and uploads/ (same as the upgrade note above).

V3.1: header button is now 'Admin Login' (goes to /admin/). Brands section is a right-to-left marquee, 4 logos per frame (3 on tablet, 2 on phone), with the company name under each logo. Add brand logos in Admin > Brands.
