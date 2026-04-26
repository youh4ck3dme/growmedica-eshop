CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    description TEXT,
    price REAL NOT NULL,
    stock INTEGER NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, description, price, stock) VALUES 
('MacBook Pro', 'Výkonný notebook pre profesionálov', 1999.99, 10),
('iPhone 15', 'Najnovší smartphone od Apple', 999.00, 25),
('AirPods Pro', 'Slúchadlá s potlačením hluku', 249.00, 50);
