-- 1. Tabuľka produktov
CREATE TABLE IF NOT EXISTS products (
    id SERIAL PRIMARY KEY,
    name TEXT NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INTEGER NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabuľka objednávok
CREATE TABLE IF NOT EXISTS orders (
    id SERIAL PRIMARY KEY,
    product_id INTEGER REFERENCES products(id),
    customer_name TEXT,
    total_price DECIMAL(10,2),
    status TEXT DEFAULT 'Nová',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tabuľka používateľov (Admin)
CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    username TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    role TEXT DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Základné dáta pre test
INSERT INTO products (name, description, price, stock) VALUES 
('Magnesium Complex', 'Prémiový horčík pre svaly a relaxáciu', 19.90, 50),
('Omega 3 Premium', 'Rybí olej vysokej čistoty pre zdravé srdce', 24.50, 30),
('Collagen Beauty', 'Morský kolagén pre pleť a kĺby', 39.00, 5);
