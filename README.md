# Mochi & Mittens

Mochi & Mittens is a cat plushie shop with a browsable catalog, a shopping cart, customer accounts, and an admin area. It was built for Application of ICT using HTML, CSS, vanilla JavaScript, PHP, and MySQL.

## Run locally with XAMPP

1. Copy this project folder into `C:\xampp\htdocs\` and name it `ict-ecommerce-groupX`. Use your assigned group number in place of `X` when known.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, choose **Import**, and select [database/database.sql](database/database.sql). The script creates and seeds `groupX_store`. If you use `group4_store`, for example, change both the database creation and selection statements before importing, then set the matching PHP database name.
4. Open `http://localhost/ict-ecommerce-groupX/` using the folder name from step 1.

[includes/db_connect.php](includes/db_connect.php) defaults to the following local settings. Set the corresponding environment variable for the PHP process if your XAMPP configuration differs.

| Setting | Default | Environment variable |
| --- | --- | --- |
| MySQL host | `127.0.0.1` | `MOCHI_DB_HOST` |
| MySQL port | `3306` | `MOCHI_DB_PORT` |
| Database | `groupX_store` | `MOCHI_DB_NAME` |
| Database user | `root` | `MOCHI_DB_USER` |
| Database password | Blank | `MOCHI_DB_PASSWORD` |

The website and product images run locally. The Google Map on Contact needs internet access.

## Pages

| Page | Route | What to try |
| --- | --- | --- |
| Home | `index.php` | Slide through collections and open a featured plush. |
| About | `about.php` | Read the story, mission, and vision, and see the seven team slots. |
| Shop | `shop.php` | Search, filter, sort, and change cart quantities. |
| The Journal | `blog.php` | Open a story from the six database-backed entries. |
| Contact | `contact.php` | Send a message and see the location and hours. |
| Customer account | `register.php`, `login.php`, `checkout.php`, `orders.php` | Create an account, sign in, place an order, and review order history. |
| Admin | `admin.php` | Sign in as an administrator to manage products and review orders and messages. |

Checkout saves a cash-on-delivery order and updates MySQL stock. During the classroom demo it records the order locally without charging a payment method.

## Classroom accounts

| Role | Email | Password |
| --- | --- | --- |
| Administrator | `admin@example.test` | `MochiAdmin!26` |
| Customer | `hana@example.test` | `MochiCustomer!26` |
| Customer | `ali@example.test` | `MittensCustomer!26` |

## Classroom demo

1. On Home, show the slider and use a collection link to open Shop with that category selected.
2. On Shop, search for a plush, add it to the cart, and change its quantity. Show the header count and subtotal.
3. Open checkout while signed out to show the sign-in requirement. Sign in with a customer account, enter or review the delivery address, then place the order and show the confirmation.
4. Open any Journal story. On Contact, show what happens with an invalid phone number, then submit a valid sample message.
5. Sign in as the administrator. Show the new order and contact message, then add, edit, and remove a temporary test product.

## Screenshots

![Desktop homepage](docs/screenshots/home-desktop.jpg)

- [Desktop shop](docs/screenshots/shop-desktop.jpg)
- [Mobile homepage](docs/screenshots/home-mobile.jpg)

## Team and submission

[includes/team.php](includes/team.php) has seven unassigned role slots. Add team-approved photos and real names after the group assigns roles.

| Role slot | Main area |
| --- | --- |
| Project Lead & DevOps | Integration, repository, and XAMPP setup |
| UI/UX Designer | Page layout, navigation, and responsive styles |
| Front-end Developer | About and Contact |
| JavaScript Developer | Shop, filters, and cart |
| Back-end Developer | Accounts and checkout |
| Database Administrator | SQL and admin area |
| Content & QA Lead | Journal, testing, and presentation |

The [design guide](docs/design.md) contains the sitemap, wireframes, ER diagram, table design, and cart flowchart. The [verification notes](docs/testing.md) record the XAMPP checks and observed results.

For the course submission, create a private `ict-ecommerce-groupX` GitHub repository, invite the seven members and instructor, and record each person's own work from their own account. The guidelines call for at least ten meaningful commits per member, feature branches, and pull requests into `main`.

The project lead submits `GroupX_ICT_Project.zip` in Google Classroom with `GroupX_Report.pdf`, `GroupX_Presentation.pptx`, the website folder, and `database/database.sql`. Add the private repository link in the submission comment. The proposal, final report, slide deck, and individual viva reflect the team's actual work. The assignment gives a deadline of 21 December 2026 at 11:59 p.m. Pakistan time.
