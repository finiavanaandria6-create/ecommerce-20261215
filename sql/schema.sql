PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

INSERT INTO categorie (nom)
SELECT 'Men''s'
WHERE NOT EXISTS (SELECT 1 FROM categorie WHERE nom = 'Men''s');

INSERT INTO categorie (nom)
SELECT 'Women''s'
WHERE NOT EXISTS (SELECT 1 FROM categorie WHERE nom = 'Women''s');

INSERT INTO categorie (nom)
SELECT 'Kid''s'
WHERE NOT EXISTS (SELECT 1 FROM categorie WHERE nom = 'Kid''s');

CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    description TEXT,
    price REAL NOT NULL DEFAULT 0,
    image TEXT,
    stock INTEGER NOT NULL DEFAULT 0,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, description, price, image, stock)
SELECT 'Produit exemple', 'Produit créé automatiquement.', 120.00, NULL, 10
WHERE NOT EXISTS (SELECT 1 FROM products);
