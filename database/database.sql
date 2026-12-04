-- Import once into your local XAMPP MySQL or MariaDB server.
-- Replace groupX with the assigned number and update MOCHI_DB_NAME if required.
CREATE DATABASE IF NOT EXISTS groupX_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE groupX_store;

CREATE TABLE IF NOT EXISTS users (
    user_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(24) NOT NULL,
    address VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY users_email_unique (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
    category_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(80) NOT NULL,
    PRIMARY KEY (category_id),
    UNIQUE KEY categories_name_unique (name)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    product_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    image VARCHAR(255) NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    featured TINYINT(1) NOT NULL DEFAULT 0,
    active TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (product_id),
    KEY products_category (category_id),
    CONSTRAINT products_category_fk FOREIGN KEY (category_id) REFERENCES categories (category_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    order_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(12,2) NOT NULL,
    address VARCHAR(255) NOT NULL,
    status VARCHAR(24) NOT NULL DEFAULT 'Placed',
    PRIMARY KEY (order_id),
    KEY orders_user (user_id),
    CONSTRAINT orders_user_fk FOREIGN KEY (user_id) REFERENCES users (user_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
    item_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (item_id),
    KEY order_items_order (order_id),
    KEY order_items_product (product_id),
    CONSTRAINT order_items_order_fk FOREIGN KEY (order_id) REFERENCES orders (order_id) ON DELETE CASCADE,
    CONSTRAINT order_items_product_fk FOREIGN KEY (product_id) REFERENCES products (product_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS posts (
    post_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(160) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL,
    post_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (post_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS messages (
    message_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL,
    phone VARCHAR(24) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    sent_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (message_id)
) ENGINE=InnoDB;

-- These are synthetic classroom accounts. Their passwords are bcrypt hashes.
INSERT INTO users (user_id, name, email, password, phone, address, role) VALUES
    (1, 'Store Administrator', 'admin@example.test', '$2y$10$9iAeSQs5yUe7rk7pt1aRueAXLZWUWdLcqbljegk2Ju0tduSlbg/TO', '00000000001', 'Campus lab, Islamabad', 'admin'),
    (2, 'Hana Siddiqui', 'hana@example.test', '$2y$10$qK0diNxTF.LuOw0lwdVGHOEAUxixDxGGk3DbTWLKxkcFHVviIw5K6', '00000000002', 'Sample address, Islamabad', 'customer'),
    (3, 'Ali Ahmed', 'ali@example.test', '$2y$10$EAkJSWzBd.YEdiaw7H.0FufoHlJhRAvpbzU65.EvMKHGw03imPIU2', '00000000003', 'Sample address, Rawalpindi', 'customer')
ON DUPLICATE KEY UPDATE user_id = user_id;

INSERT INTO categories (category_id, name) VALUES
    (1, 'Pocket Kittens'),
    (2, 'Cuddle Cats'),
    (3, 'Sleepy Cats')
ON DUPLICATE KEY UPDATE category_id = category_id;

INSERT INTO products (product_id, name, description, price, stock, image, category_id, featured) VALUES
    (1, 'Mochi', 'A round cream kitten with strawberry-pink cheeks. At 16 cm tall, Mochi sits neatly on a crowded desk or beside a row of books.', 1490.00, 18, 'assets/images/mochi.webp', 1, 1),
    (2, 'Cinnamon', 'A cinnamon-orange pocket tabby with embroidered stripes and a softly curled tail. At 16 cm tall, it is just right for a bookshelf.', 1590.00, 14, 'assets/images/cinnamon.webp', 1, 1),
    (3, 'Pip', 'A tiny grey kitten with cream paws and an embroidered smile. Pip is 14 cm tall and makes a sweet little gift.', 1290.00, 20, 'assets/images/pip.webp', 1, 0),
    (4, 'Taro', 'A dusty lilac pocket cat with a white muzzle and tiny pink paw pads. Taro sits upright at 16 cm tall.', 1690.00, 11, 'assets/images/taro.webp', 1, 0),
    (5, 'Mittens', 'A round 23 cm calico cat with blush-pink fur, vanilla patches, and peach-colored paws.', 2290.00, 12, 'assets/images/mittens.webp', 2, 1),
    (6, 'Biscuit', 'A honey-colored cuddle tabby with a round cream belly and wide embroidered paws. Biscuit sits 24 cm tall.', 2190.00, 19, 'assets/images/biscuit.webp', 2, 0),
    (7, 'Pebble', 'A plump grey and white cat with pale cheeks and a soft cream belly. At 23 cm tall, Pebble is easy to tuck beside a pillow.', 2190.00, 17, 'assets/images/pebble.webp', 2, 0),
    (8, 'Nori', 'A charcoal cuddle cat with embroidered whiskers, a pale chest, and an easy-to-hug 25 cm shape.', 2390.00, 10, 'assets/images/nori.webp', 2, 0),
    (9, 'Cloud', 'A little cloud-white cat curled into a sleepy crescent. Its 30 cm body is a soft companion for reading time.', 2590.00, 9, 'assets/images/cloud.webp', 3, 1),
    (10, 'Toffee', 'A caramel tabby pillow with pointed ears, stitched whiskers, and a tail curled along its side. Toffee is 31 cm from nose to tail.', 2690.00, 15, 'assets/images/toffee.webp', 3, 0),
    (11, 'Miso', 'A golden sleeping kitten with soft stitched stripes and paws tucked under its chin. Miso is 28 cm long.', 2450.00, 13, 'assets/images/miso.webp', 3, 0),
    (12, 'Button', 'A sleepy lavender-grey cat with darker ears and a round face. Button is 27 cm long with paws tucked into a neat little loaf.', 2390.00, 22, 'assets/images/button.webp', 3, 0)
ON DUPLICATE KEY UPDATE product_id = product_id;

INSERT INTO posts (post_id, title, description, image, post_date) VALUES
    (1, 'A little plush care guide', 'Keep your plush looking its fluffiest by dusting it with a clean, soft cloth. For a small spot, use a lightly damp cloth and a drop of mild soap, then blot with fresh water. Let your kitten air-dry fully before putting it back on the shelf. Brush only gently and keep it away from direct heat.', 'assets/images/care.webp', '2026-11-19 10:00:00'),
    (2, 'How to gift a pocket kitten', 'Pick a kitten in the recipient''s favourite colour and tuck it into a small reusable gift box. Fold one sheet of tissue around the sides, leave the little ears showing, and add a note. A pocket kitten is easy to pair with a card, a notebook, or a few favourite sweets.', 'assets/images/gifting.webp', '2026-11-22 10:00:00'),
    (3, 'Make a tiny cat corner', 'Look for a space beside your books or along the back of a desk where a small kitten can sit without taking up your work surface. Group two plushies at different heights using a sturdy book or box. A quiet corner with soft light helps their colours stand out.', 'assets/images/shelf.webp', '2026-11-25 10:00:00'),
    (4, 'Meet the Sleepy Cats', 'Our Sleepy Cats have low, rounded silhouettes and closed embroidered eyes. Toffee curls its tail along its side, Cloud curls into a crescent, and Miso tucks its paws under its chin. Their longer shapes sit nicely beside a bed or at the end of a sofa.', 'assets/images/naps.webp', '2026-11-28 10:00:00'),
    (5, 'Choosing your plush colour', 'Start with the shades that are already in your room. Pale cream and grey sit quietly among books or plants. A lilac or blush kitten can pick up the colours in a blanket, while amber and caramel bring warmth to a plain shelf.', 'assets/images/colors.webp', '2026-12-01 10:00:00'),
    (6, 'From the box to your shelf', 'Open the tissue carefully and lift the plush by its body. A gentle squeeze helps it settle back into shape after the trip. Give its paws and ears a little fluff, check the stitched details, and find it a comfortable spot.', 'assets/images/unboxing.webp', '2026-12-03 10:00:00')
ON DUPLICATE KEY UPDATE post_id = post_id;
