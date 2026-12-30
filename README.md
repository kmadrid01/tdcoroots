# Tdcoroots — Premium Natural Products E-commerce Website

A fully responsive, premium e-commerce website built with **PHP, MySQL, HTML, CSS, JavaScript, and Bootstrap 5**, running on XAMPP.

## Stack
- **Frontend:** HTML5, CSS3 (custom design system), vanilla JavaScript, Bootstrap 5
- **Backend:** PHP 8 (PDO)
- **Database:** MySQL
- **Cart:** LocalStorage-based, persistent across sessions
- **Checkout:** WhatsApp / Telegram order submission (no payment gateway)

## Setup

### Local (XAMPP)
1. Start Apache & MySQL in XAMPP.
2. Import the database schema:
   ```
   mysql -u root < database/schema.sql
   ```
   (Already imported if you're using the provided workspace.)
3. Visit the site: `http://localhost/tdcoroots/index.php`
4. Admin panel: `http://localhost/tdcoroots/admin/login.php`
   - **Email:** admin@tdcoroots.com
   - **Password:** Admin@123
   - ⚠️ Change this password immediately after first login (update the `admin_users` table with a new bcrypt hash).

### Vercel + TiDB
The site runs on Vercel via the community `vercel-php` runtime (`api/index.php` is the front controller; `vercel.json` routes all traffic through it).

1. **TiDB:** create a TiDB Serverless cluster, then import the schema:
   ```
   mysql -u <user> -h <gateway>.tidbcloud.com -P 4000 --ssl-mode=REQUIRED < database/schema.sql
   ```
2. **GitHub:** push this repo, then import it in Vercel (no build settings needed — `vercel.json` is included).
3. **Vercel env vars** (Project → Settings → Environment Variables):
   | Var | Value |
   |---|---|
   | `DB_HOST` | your TiDB gateway host (e.g. `gateway01.us-west-2.prod.aws.tidbcloud.com`) |
   | `DB_PORT` | `4000` |
   | `DB_NAME` | `tdcoroots` |
   | `DB_USER` | your TiDB user |
   | `DB_PASS` | your TiDB password |
   | `SITE_URL` | `https://your-project.vercel.app` (optional — falls back to `VERCEL_URL`) |

   TLS to TiDB is enabled automatically (`DB_SSL`). Sessions are stored in the `php_sessions` table so admin login works on serverless.

**Known limitation:** product images uploaded via the admin panel won't persist on Vercel (read-only filesystem). Add images to `uploads/products/` via git instead, or leave them out — on-brand SVG placeholders render automatically.

## Configuration
Edit `config/config.php` to update:
- Database credentials
- Site URL
- Contact email, WhatsApp number, Telegram username
- Delivery fee (default: $30)

## Folder Structure
```
/admin          → Admin dashboard (products, categories, orders, customers, testimonials, messages)
/api            → AJAX endpoints (newsletter, contact form, order creation)
/assets         → CSS, JS, and placeholder image generator
/config         → Database & site configuration
/database       → SQL schema + seed data
/includes       → Shared PHP partials (header, footer, functions, product card)
/uploads/products → Uploaded product images (via admin panel)
index.php, about.php, shop.php, product.php, cart.php, checkout.php → Public pages
```

## Notes
- Product images uploaded via the admin panel are stored in `/uploads/products`. Until real images are uploaded, an elegant on-brand SVG placeholder is generated automatically.
- Orders are saved to the database **before** the customer is redirected to WhatsApp/Telegram, so every order is tracked in the admin dashboard regardless of whether the customer completes the external message.
- All forms use CSRF protection and server-side input sanitization.
