-- Corner Shop: tables and products for the practice shop.
-- Flyway runs this file once, in an empty database.

CREATE TABLE categories (
  id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL,
  slug VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Prices are kept in cents, because whole numbers never round wrong
CREATE TABLE products (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NOT NULL,
  name        VARCHAR(100) NOT NULL,
  slug        VARCHAR(100) NOT NULL UNIQUE,
  description VARCHAR(255) NOT NULL,
  unit        VARCHAR(40) NOT NULL,
  price_cents INT UNSIGNED NOT NULL,
  stock       INT UNSIGNED NOT NULL,
  image       VARCHAR(100) NOT NULL,
  FOREIGN KEY (category_id) REFERENCES categories (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE orders (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code          VARCHAR(40) NOT NULL UNIQUE,
  customer_name VARCHAR(60) NOT NULL,
  total_cents   INT UNSIGNED NOT NULL,
  created_at    DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE order_items (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id     INT UNSIGNED NOT NULL,
  product_name VARCHAR(100) NOT NULL,
  price_cents  INT UNSIGNED NOT NULL,
  amount       INT UNSIGNED NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Laravel keeps each visitor's basket here, so every copy of the app can see it
CREATE TABLE sessions (
  id            VARCHAR(255) PRIMARY KEY,
  user_id       BIGINT UNSIGNED NULL,
  ip_address    VARCHAR(45) NULL,
  user_agent    TEXT NULL,
  payload       LONGTEXT NOT NULL,
  last_activity INT NOT NULL,
  INDEX (last_activity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (id, name, slug) VALUES
  (1, 'Fruit and vegetables', 'fruit-and-vegetables'),
  (2, 'Bakery', 'bakery'),
  (3, 'Milk, cheese and eggs', 'milk-cheese-and-eggs'),
  (4, 'Cupboard', 'cupboard');

INSERT INTO products (category_id, name, slug, description, unit, price_cents, stock, image) VALUES
  (1, 'Red apples', 'red-apples', 'Crisp and a little sour. Good on their own and even better in a cake.', 'bag of 6', 349, 40, 'apple.svg'),
  (1, 'Bananas', 'bananas', 'Ripe today, or tomorrow if you like them sweeter.', 'bunch of 5', 199, 60, 'banana.svg'),
  (1, 'Carrots', 'carrots', 'Fresh from the ground, with the green still on.', '1 kg', 179, 50, 'carrot.svg'),
  (1, 'Tomatoes', 'tomatoes', 'Round, red and ready for a salad.', '500 g', 289, 45, 'tomato.svg'),
  (2, 'Farmhouse bread', 'farmhouse-bread', 'Baked early this morning, with a proper crust.', '1 loaf', 425, 20, 'bread.svg'),
  (2, 'Butter croissants', 'butter-croissants', 'Best when they’re still warm.', 'pack of 4', 550, 15, 'croissant.svg'),
  (3, 'Whole milk', 'whole-milk', 'Cold and creamy.', '1 litre', 165, 35, 'milk.svg'),
  (3, 'Mountain cheese', 'mountain-cheese', 'Aged for ten months, with holes in it.', '250 g', 695, 18, 'cheese.svg'),
  (3, 'Free-range eggs', 'free-range-eggs', 'From hens that walk around outside.', 'box of 6', 375, 30, 'eggs.svg'),
  (4, 'Coffee beans', 'coffee-beans', 'Dark roast with a hint of chocolate.', '250 g', 899, 25, 'coffee.svg'),
  (4, 'Mint tea', 'mint-tea', 'For a quiet evening.', '20 bags', 320, 0, 'tea.svg'),
  (4, 'Strawberry jam', 'strawberry-jam', 'More fruit than sugar.', '1 jar', 465, 22, 'jam.svg');
