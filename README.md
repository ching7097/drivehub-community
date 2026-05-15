# DriveHub (Car Community PHP)

Production-oriented automotive community: hot ranking, nested comments, reputation, SEO (meta/OG/JSON-LD), dynamic sitemap, admin moderation, and AdSense/direct ad slots.

## Stack
PHP 8+, MySQL 8+, plain HTML/CSS/JS. **Document root:** `public/`.

## Setup
1. Create database (default name `drivehub`) and import `database/schema.sql`.
2. Configure DB env vars (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) or `config/database.local.php` / `config/database.php`.
3. **Optional — full homepage demo (Korean threads):**  
   `mysql -u root -P 3307 -p drivehub < database/seeds/demo_community_posts.sql`  
   then `php cron/hot_posts.php` (refreshes HOT scores).
4. **Flippa-grade density (800 posts / ~12k comments / ~85k views, Korean titles):** from project root run  
   `php database/scripts/seed_massive_demo.php`  
   Optional: `--posts=900 --comments=15000 --views=100000`  
   Re-run deletes only `@massseed.local` demo users (CASCADE). Then `php cron/hot_posts.php`.  
   Seeded titles skew toward **brand wars, dashcam fights, insurance/used-car rage**; ~¼ of posts get a **picsum.photos** demo image (detail pages load remote `image_path` URLs).  
   The homepage **MEGA HOT / photo river** also uses per-post fallback art when no image is stored (`post_river_thumb_url`).
5. Optional: set `DRIVEHUB_BASE_URL` to your canonical origin (including `/public` if deployed that way).
6. Default admin (change immediately after import): `admin@drivehub.local` / `changeme123`

## Cron
- `php cron/hot_posts.php` — recomputes hot scores (5–15 min).
- `php cron/sitemap_update.php` — writes `public/sitemap.xml`.
- `php cron/cleanup.php` — trims old `post_views` (velocity history).

## Boards
11 categories are seeded (General, Accidents/Dashcam, Used, Domestic, Imports, EV, Reviews, Maintenance, Questions, Humor/Memes, Deals).
