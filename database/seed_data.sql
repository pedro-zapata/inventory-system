USE inventory_system;

INSERT INTO roles (name) VALUES ('Admin'), ('Warehouse Staff');

-- Password real de ambos usuarios: "Password123"
-- (el hash se genera con password_hash() de PHP, más adelante te muestro cómo generarlo)
INSERT INTO users (full_name, email, password_hash, role_id) VALUES
('Pedro Zapata', 'admin@inventory.test', '$2y$10$4Yf3ILtp7UvQt140.wPTg.4bVLtW4KlMWBPtB8RzOzGd2IMocdlwy', 1),
('Ana Martinez', 'almacen@inventory.test', '$2y$10$4Yf3ILtp7UvQt140.wPTg.4bVLtW4KlMWBPtB8RzOzGd2IMocdlwy', 2);

INSERT INTO categories (name, description) VALUES
('Electrónica', 'Dispositivos y componentes electrónicos'),
('Papelería', 'Artículos de oficina y escolares'),
('Limpieza', 'Productos de limpieza e higiene');

INSERT INTO products (sku, name, description, category_id, unit_price, stock_quantity, minimum_stock) VALUES
('ELEC-001', 'Mouse inalámbrico', 'Mouse óptico USB', 1, 189.00, 25, 5),
('ELEC-002', 'Teclado mecánico', 'Teclado retroiluminado', 1, 450.00, 12, 5),
('PAP-001', 'Cuaderno profesional', '100 hojas cuadriculadas', 2, 25.50, 60, 10),
('LIMP-001', 'Cloro 1L', 'Desinfectante multiusos', 3, 22.00, 40, 10);