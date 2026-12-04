# Mochi & Mittens design

Mochi & Mittens is a small e-commerce shop for cat plushies. Visitors can browse and build a cart without an account. Customers can sign in and place a cash-on-delivery order. A store administrator manages the catalog and reviews orders and messages.

## Client–server architecture

```mermaid
flowchart LR
    B["Browser: HTML, CSS and vanilla JavaScript"]
    C[("Browser localStorage: product IDs and quantities")]
    A["XAMPP Apache and PHP: page rendering, sessions, validation"]
    P["PDO with prepared SQL statements"]
    D[("MySQL: groupX_store")]
    B <-->|"Read and update cart"| C
    B -->|"GET pages and POST forms"| A
    A -->|"HTML response or redirect with a message"| B
    A <--> P
    P <--> D
```

Shared PHP includes render the header, navigation, footer, and form feedback. PHP reads featured products, shop products, and journal entries from MySQL. The About page content and team slots are defined in PHP. JavaScript handles slider controls, the mobile menu, instant shop filters, sorting, cart updates, and form feedback.

PHP checks permissions and validates submitted fields, including a session-based CSRF token. PDO sends parameterized values to MySQL. After a form submission, PHP redirects to a page that displays a one-time success or error message.

## Sitemap

```mermaid
flowchart TD
    Header["Shared header and footer"]
    Header --> Home["Home"]
    Header --> About["About"]
    Header --> Shop["Shop"]
    Header --> Journal["The Journal"]
    Header --> Contact["Contact"]
    Header --> Login["Sign in"]
    Home --> Shop
    Journal --> Story["Journal post"]
    Shop --> Cart["Cart on Shop"]
    Cart --> Checkout["Checkout"]
    Checkout -->|"Sign in when required"| Login
    Login --> Register["Create account"]
    Login -->|"Return to checkout"| Checkout
    Checkout --> Orders["My orders"]
    Login -->|"Administrator"| Admin["Admin"]
    Admin --> Manage["Products, orders and messages"]
```

## Visual system

| Choice | Implementation | Purpose |
| --- | --- | --- |
| Cream and white | `#fffaf6`, `#fffefa` | Warm neutral backdrop for the plush photos |
| Plum and rose | `#793c63`, `#a64d6a` | Links, controls, and actions |
| Pink and violet | `#f8e4e8`, `#eee5f5` | Soft panels, accent areas, and category treatments |
| Typography | Georgia headings and Segoe UI body text, with system fallbacks | Store identity and readable labels without web font downloads |
| Adaptive layout | CSS Grid, Flexbox, fluid sizing, media queries | Browsing, cart, and checkout on desktop, tablet, and mobile |
| Accessible controls | Labels, keyboard focus, live result messages, motion preferences | Make browsing and forms usable with a keyboard or assistive technology |

## Five page wireframes

Each wireframe shows the content order at a wide viewport. On small screens, the navigation collapses and multi-column content stacks or reduces to fewer columns.

### Home

```text
┌────────────────────────────────────────────────────┐
│ Logo       Main navigation       Sign in    Cart   │
├────────────────────────────────────────────────────┤
│ Introduction and Shop button  │ Plush photo        │
│                                │                   │
│             Previous · Dots · Next                │
├────────────────────────────────────────────────────┤
│ Featured   [Plush] [Plush] [Plush] [Plush]         │
│ Collections   [Pocket] [Cuddle] [Sleepy]            │
│ Journal preview and link                           │
├────────────────────────────────────────────────────┤
│ Contact, social links and copyright                │
└────────────────────────────────────────────────────┘
```

### About

```text
┌────────────────────────────────────────────────────┐
│ Shared header                                      │
├────────────────────────────────────────────────────┤
│ About the store                                    │
│ Story and store photo                              │
│ [Mission]                     [Vision]              │
│ Team photo, name and role cards for seven members   │
├────────────────────────────────────────────────────┤
│ Shared footer                                      │
└────────────────────────────────────────────────────┘
```

### Shop

```text
┌────────────────────────────────────────────────────┐
│ Shared header                                      │
├────────────────────────────────────────────────────┤
│ Shop introduction                                  │
│ Search · Category · Sort · Reset  │ Cart            │
│ Result count                      │ Items and qty   │
│ [Photo] [Photo] [Photo]            │ Subtotal        │
│ Name, price and Add to cart       │ Checkout        │
│ More product rows                 │ Clear cart      │
├────────────────────────────────────────────────────┤
│ Shared footer                                      │
└────────────────────────────────────────────────────┘
```

### The Journal

```text
┌────────────────────────────────────────────────────┐
│ Shared header                                      │
├────────────────────────────────────────────────────┤
│ Journal title and introduction                    │
│ [Story photo]   [Story photo]   [Story photo]       │
│ Date and title  Date and title  Date and title     │
│ Snippet         Snippet         Snippet            │
│ Second row of story cards                          │
│ Story link opens one image, date and full text     │
├────────────────────────────────────────────────────┤
│ Shared footer                                      │
└────────────────────────────────────────────────────┘
```

### Contact

```text
┌────────────────────────────────────────────────────┐
│ Shared header                                      │
├────────────────────────────────────────────────────┤
│ Contact title and introduction                    │
│ [Name] [Email]                │ Address            │
│ [Phone] [Subject]             │ Hours              │
│ [Message                   ]  │ Embedded map       │
│ [Send message]                │ Google Maps link   │
├────────────────────────────────────────────────────┤
│ Shared footer                                      │
└────────────────────────────────────────────────────┘
```

## Database design

`database/database.sql` creates the UTF-8 `groupX_store` schema and imports three categories, twelve products, six posts, and three classroom accounts. Tables use InnoDB. Every table has an auto-incrementing unsigned integer primary key.

```mermaid
erDiagram
    USERS ||--o{ ORDERS : places
    CATEGORIES ||--o{ PRODUCTS : contains
    ORDERS ||--|{ ORDER_ITEMS : includes
    PRODUCTS ||--o{ ORDER_ITEMS : appears_in
    USERS {
        INT user_id PK
        VARCHAR name
        VARCHAR email UK
        VARCHAR password
        VARCHAR phone
        VARCHAR address
        ENUM role
        DATETIME created_at
    }
    CATEGORIES {
        INT category_id PK
        VARCHAR name UK
    }
    PRODUCTS {
        INT product_id PK
        VARCHAR name
        TEXT description
        DECIMAL price
        INT stock
        VARCHAR image
        INT category_id FK
        TINYINT featured
        TINYINT active
    }
    ORDERS {
        INT order_id PK
        INT user_id FK
        DATETIME order_date
        DECIMAL total_amount
        VARCHAR address
        VARCHAR status
    }
    ORDER_ITEMS {
        INT item_id PK
        INT order_id FK
        INT product_id FK
        INT quantity
        DECIMAL price
    }
    POSTS {
        INT post_id PK
        VARCHAR title
        TEXT description
        VARCHAR image
        DATETIME post_date
    }
    MESSAGES {
        INT message_id PK
        VARCHAR name
        VARCHAR email
        VARCHAR phone
        VARCHAR subject
        TEXT message
        DATETIME sent_at
    }
```

| Table | Constraints and storage choices |
| --- | --- |
| `users` | Unique email. The password column stores PHP password hashes. Role is an enum with `customer` and `admin`. |
| `categories` | Unique category name. |
| `products` | Foreign key to categories. Price uses `DECIMAL(10,2)`. Stock is unsigned. Featured and active are flags. |
| `orders` | Foreign key to users. Amount uses `DECIMAL(12,2)`. Status starts at `Placed`. Address is copied at order time. |
| `order_items` | Foreign keys to orders and products. Each row stores the quantity and the unit price at order time. Deleting the owning order cascades to its lines. |
| `posts` | Standalone editorial records with date, image path, title, and body. |
| `messages` | Standalone contact submissions so both visitors and signed-in customers can write. |

PHP checks stock and recalculates prices using the current database rows. It locks those product rows while writing an order and its lines and decrementing stock in one transaction. The admin removes an unreferenced product directly and archives a product that appears in order history, preserving those references.

## JavaScript cart flow

```mermaid
flowchart TD
    Product["Add a plushie or change its quantity"] --> Check{"Quantity within available stock?"}
    Check -->|"No"| Limit["Keep the current cart and show availability feedback"]
    Check -->|"Yes"| Store["Save product IDs and quantities in localStorage"]
    Store --> Display["Recalculate subtotal and update the cart count"]
    Display --> Checkout["Open checkout"]
    Checkout --> Auth{"Signed in?"}
    Auth -->|"No"| SignIn["Sign in to continue"]
    SignIn --> Checkout
    Auth -->|"Yes"| Review["Review quantities and enter a delivery address"]
    Review --> Post["Submit cart JSON and form fields to PHP"]
    Post --> Saved{"Order transaction committed?"}
    Saved -->|"No"| Error["Display error and keep the cart"]
    Saved -->|"Yes"| Order["Display order confirmation and clear the cart"]
```

Cart previews use integer paisa for price calculations. PHP checks the submitted cart against current product prices and availability before saving the order. The order confirmation provides the signal that clears the browser cart.
