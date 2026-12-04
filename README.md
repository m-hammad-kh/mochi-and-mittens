# Mochi & Mittens

A cat plushie shop for Application of ICT. The frontend uses HTML, CSS, and vanilla JavaScript. PHP reads and saves MySQL data and manages sign-in sessions.

## Run it in XAMPP

1. Copy the project into `C:\xampp\htdocs\ict-ecommerce-groupX\`. Check that `index.php`, `home-hero.html`, `assets`, and `database` are directly inside that folder. Replace `X` with your assigned group number when known.
2. Start **Apache** and **MySQL** in XAMPP Control Panel. The default ports are Apache **80** and MySQL **3306**.
3. Open [phpMyAdmin](http://localhost/phpmyadmin/), choose **Import**, and select [database/database.sql](database/database.sql). It creates `groupX_store` and adds the sample catalog, posts, and accounts.
4. Open [the homepage](http://localhost/ict-ecommerce-groupX/). Use the actual folder name in the URL if you changed it.

If the site cannot connect, confirm that MySQL is running and that `groupX_store` appears in phpMyAdmin. [db_connect.php](includes/db_connect.php) uses `127.0.0.1:3306`, user `root`, and a blank password for local XAMPP. The `MOCHI_DB_HOST`, `MOCHI_DB_PORT`, `MOCHI_DB_NAME`, `MOCHI_DB_USER`, and `MOCHI_DB_PASSWORD` environment variables override those defaults. If you rename the database, change both the SQL database name and the PHP setting. The embedded Google Map needs internet access. [XAMPP Windows FAQ](https://www.apachefriends.org/faq_windows)

## Files to start with

| What you want to change | File |
| --- | --- |
| Home headline, hero photos, and slides | [home-hero.html](home-hero.html) |
| About story and team | [about-story.html](about-story.html) and [the team list in about.php](about.php) |
| Contact form fields, hours, and map | [contact-fields.html](contact-fields.html) and [contact-location.html](contact-location.html) |
| Colors, spacing, and mobile layouts | [style.css](assets/css/style.css) |
| Slider, menu, search, filters, and cart | [site.js](assets/js/site.js) |
| Product grid and catalog query | [shop.php](shop.php) |
| Server-side forms and order handling | [actions.php](actions.php) |
| Database settings and sample data | [db_connect.php](includes/db_connect.php) and [database.sql](database/database.sql) |

Start by editing a headline in `home-hero.html`, then refresh the Home page in XAMPP. The PHP page includes the HTML fragment, the browser applies the CSS, and JavaScript makes the slider interactive. Each other page has its own clearly named PHP entry file. Shared navigation and the footer are in `includes/`. Images and screenshots make up much of the file count and require no code edits.

## Classroom accounts and demo

| Role | Email | Password |
| --- | --- | --- |
| Administrator | `admin@example.test` | `MochiAdmin!26` |
| Customer | `hana@example.test` | `MochiCustomer!26` |
| Customer | `ali@example.test` | `MittensCustomer!26` |

1. Use the homepage slider, then search or filter on Shop.
2. Add a plushie, change its quantity, then try checkout while signed out. Sign in as a customer, place the cash-on-delivery order, and check **My orders**.
3. Open a Journal post. On Contact, submit with a missing field, then send a valid sample message.
4. Sign in as admin to see the order and message. Add, edit, then remove a temporary product.

Checkout records the order and updates stock in MySQL. It does not charge a payment method.

## GitHub and Vercel

Create an empty private GitHub repository named `ict-ecommerce-groupX`. Open a terminal in the original project folder. Commit any edits you make and use your own repository URL:

```powershell
git status
git remote add origin https://github.com/YOUR-ACCOUNT/ict-ecommerce-groupX.git
git push -u origin main
```

If `origin` already exists, check its URL with `git remote -v` before pushing. Use environment variables for real database credentials. [GitHub's local project guide](https://docs.github.com/en/migrations/importing-source-code/using-the-command-line-to-import-source-code/adding-locally-hosted-code-to-github)

**Share the storefront on Vercel:** Import this repository with its default Root Directory. The checked-in `vercel.json` builds `dist/` from the exported HTML in `preview/` and the shared `assets/` folder. The preview supports browsing the catalog and Journal, using search and filters, and trying the cart. The XAMPP version handles sign-in, orders, the admin panel, and sending contact messages. [Vercel build settings](https://vercel.com/docs/builds/configure-a-build)

To update the preview after changing pages or sample products, start the local XAMPP shop with the class database, then run these commands in the repository. Substitute your own local URL if it differs. Commit the updated HTML files in `preview/` and push to GitHub.

```powershell
node scripts/export-preview.mjs http://localhost/ict-ecommerce-groupX/
node scripts/build-preview.mjs
```

**Full PHP shop on Vercel:** On a separate deployment branch, prepare a Dockerfile and Caddyfile for the **Container** preset with PHP, `pdo_mysql`, and `mbstring`. Keep the SQL and private includes outside the public document root. Import the schema into a hosted MySQL database, set the `MOCHI_DB_*` variables in Vercel, and configure shared PHP sessions. Push and import that branch, then test the full shopping flow on the deployment URL. This repository runs on XAMPP for the class demo. [Vercel PHP container guide](https://vercel.com/kb/guide/deploy-php-on-vercel-with-docker)

## Team and submission

The seven team slots are in [about.php](about.php). Add real names and team-approved photos once the group assigns roles. Use [the design guide](docs/design.md) for the sitemap, wireframes, ER diagram, and cart flow. [Verification notes](docs/testing.md) contain the observed test results.

Invite all seven members and the instructor to the private GitHub repository. The rubric calls for at least ten meaningful commits per member, feature branches, and pull requests. The project lead submits `GroupX_ICT_Project.zip` with the report, slides, complete website folder, and SQL file, then adds the repository URL in Google Classroom. The assignment deadline is 21 December 2026 at 11:59 p.m. Pakistan time.

## Screenshots

![Desktop homepage](docs/screenshots/home-desktop.jpg)

[Desktop shop](docs/screenshots/shop-desktop.jpg) · [Mobile homepage](docs/screenshots/home-mobile.jpg)
