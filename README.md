# Wommi

Classic WordPress starter theme for https://wommi.org.

## Local development

- Project: `C:\Users\hp\Wordpress\wommi`
- Herd site: https://wommi.test
- Admin: https://wommi.test/wp-admin/
- Local database: SQLite through `sqlite-database-integration`, stored at `wp-content/database/.ht.sqlite`.
- Local login details are kept outside this repository in `C:\Users\hp\Wordpress\_shared\local-credentials\wommi.json`.

The theme creates the church pages on activation and sets Home as the static front page on a fresh site. Setup runs on the next WordPress load. When updating an already active Wommi theme, use the dashboard’s **Create pages now** button to add missing pages. Existing page titles and editor content are preserved.

The homepage and church page layouts live in PHP. The page editor can append content below each layout, including Contact Form 7 shortcodes. The church copy comes primarily from the newer client document, with the supplied worship hours and membership steps kept separate from the ministry schedule. The York address is taken from the supplied ministry material. Confirm it is the visitor entrance before launch.

Use **Appearance → Customize → Wommi links** to add URLs for online giving, the sermon archive, testimonies, spiritual materials, and social accounts. The church photographs in `assets/images/` are generated placeholders. The two JPEG logos are the supplied artwork.

## Forms

Install Contact Form 7 in WordPress and create each form using the church’s submission inbox. Add its shortcode to the matching page in the editor. IDs vary by environment. Keep donations on the church’s payment provider.

| Page | Fields |
| --- | --- |
| Prayer Request | Name, email, phone, prayer request or callback request |
| Partner With Us | Name, email, phone, optional vision project |
| Invite Us to Minister | Name, email, ministry name, ministry address, phone, proposed dates |
| Connect With Us | Name, email, phone |
| Contact Us | Name, email, message |

## Production setup

1. Point `wommi.org` to the Namecheap hosting account and enable HTTPS.
2. Install WordPress for this domain using its own MySQL database and `wp-config.php`.
3. Create an FTP account jailed to this site's document root. The workflow targets `./wp-content/themes/wommi/` relative to that root.
4. Add repository Actions secrets `FTP_SERVER`, `FTP_USERNAME`, and `FTP_PASSWORD`.
5. Push a theme change to `main`, or open Actions > Deploy theme to Namecheap > Run workflow, to deploy. Activate **Wommi** in Appearance > Themes, then load the homepage. If Wommi was already active, use the dashboard’s **Create pages now** button. If another static homepage was configured, select **Home** in Settings > Reading.
6. Configure the public links and Contact Form 7 forms before public launch.

The workflow lints PHP before FTPS deployment and skips deployment until all three FTP secrets exist. It uses `actions/checkout@v6` and `SamKirkland/FTP-Deploy-Action@v4.4.0`. No GitHub environment is required.

Git tracks only this theme, the deployment workflow, `.gitignore`, and this README. WordPress core, plugins, uploads, local credentials, SQLite, and `wp-config.php` remain local. Deployment transfers theme files only. Manage production content in wp-admin and edit theme code in this repository.
