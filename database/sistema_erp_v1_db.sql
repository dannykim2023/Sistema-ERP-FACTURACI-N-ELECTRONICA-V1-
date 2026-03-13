-- =====================================================
-- SISTEMA ERP MVP - BASE DE DATOS
-- Nombre: sistema_erp_v1_db
-- MySQL 8.0+
-- =====================================================

CREATE DATABASE IF NOT EXISTS sistema_erp_v1_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE sistema_erp_v1_db;

-- =====================================================
-- TABLA: companies (Empresas)
-- =====================================================
CREATE TABLE IF NOT EXISTS companies (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    ruc VARCHAR(11) UNIQUE NOT NULL,
    razon_social VARCHAR(255) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    email VARCHAR(255) DEFAULT NULL,
    ubigeo VARCHAR(10) DEFAULT NULL,
    departamento VARCHAR(100) DEFAULT NULL,
    provincia VARCHAR(100) DEFAULT NULL,
    distrito VARCHAR(100) DEFAULT NULL,
    logo TEXT DEFAULT NULL,
    sunat_usuario VARCHAR(100) DEFAULT NULL,
    sunat_password VARCHAR(255) DEFAULT NULL,
    sunat_certificado VARCHAR(255) DEFAULT NULL,
    sunat_envio ENUM('beta', 'produccion') DEFAULT 'beta',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: clients (Clientes)
-- =====================================================
CREATE TABLE IF NOT EXISTS clients (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    document_type ENUM('DNI', 'RUC', 'CE') NOT NULL,
    document_number VARCHAR(20) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    email VARCHAR(255) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    company_id BIGINT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY unique_document (document_type, document_number),
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: products (Productos)
-- =====================================================
CREATE TABLE IF NOT EXISTS products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    code VARCHAR(50) UNIQUE NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    cost DECIMAL(10, 2) DEFAULT 0.00,
    stock INT DEFAULT 0,
    category_id BIGINT UNSIGNED DEFAULT NULL,
    company_id BIGINT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: categories (Categorías de productos)
-- =====================================================
CREATE TABLE IF NOT EXISTS categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT DEFAULT NULL,
    parent_id BIGINT UNSIGNED DEFAULT NULL,
    company_id BIGINT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: document_series (Series de comprobantes)
-- =====================================================
CREATE TABLE IF NOT EXISTS document_series (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    document_type ENUM('factura', 'boleta', 'nota_credito', 'nota_debito') NOT NULL,
    series VARCHAR(10) NOT NULL,
    current_number INT DEFAULT 0,
    company_id BIGINT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY unique_series (document_type, series, company_id),
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: invoices (Facturas/Boletas)
-- =====================================================
CREATE TABLE IF NOT EXISTS invoices (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    client_id BIGINT UNSIGNED NOT NULL,
    document_series_id BIGINT UNSIGNED NOT NULL,
    number VARCHAR(20) NOT NULL,
    issue_date DATE NOT NULL,
    subtotal DECIMAL(12, 2) DEFAULT 0.00,
    tax DECIMAL(12, 2) DEFAULT 0.00,
    total DECIMAL(12, 2) DEFAULT 0.00,
    status ENUM('emitida', 'pagada', 'anulada') DEFAULT 'emitida',
    sunat_status ENUM('pendiente', 'aceptada', 'rechazada') DEFAULT 'pendiente',
    sunat_xml TEXT DEFAULT NULL,
    sunat_ticket VARCHAR(100) DEFAULT NULL,
    company_id BIGINT UNSIGNED DEFAULT NULL,
    user_id BIGINT UNSIGNED DEFAULT NULL,
    observations TEXT DEFAULT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY unique_invoice (document_series_id, number),
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE RESTRICT,
    FOREIGN KEY (document_series_id) REFERENCES document_series(id) ON DELETE RESTRICT,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: invoice_items (Detalle de facturas)
-- =====================================================
CREATE TABLE IF NOT EXISTS invoice_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    invoice_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED DEFAULT NULL,
    description VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    tax DECIMAL(5, 2) DEFAULT 18.00,
    subtotal DECIMAL(12, 2) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- TABLA: payments (Pagos de facturas)
-- =====================================================
CREATE TABLE IF NOT EXISTS payments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    invoice_id BIGINT UNSIGNED NOT NULL,
    payment_method ENUM('efectivo', 'transferencia', 'tarjeta', 'yape', 'plin', 'deposito') NOT NULL,
    amount DECIMAL(12, 2) NOT NULL,
    payment_date DATE NOT NULL,
    reference VARCHAR(100) DEFAULT NULL,
    observation TEXT DEFAULT NULL,
    company_id BIGINT UNSIGNED DEFAULT NULL,
    user_id BIGINT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- DATOS INICIALES: Series de comprobantes
-- =====================================================
INSERT INTO document_series (document_type, series, current_number, created_at, updated_at) VALUES
('factura', 'F001', 0, NOW(), NOW()),
('boleta', 'B001', 0, NOW(), NOW()),
('nota_credito', 'FC01', 0, NOW(), NOW()),
('nota_debito', 'FD01', 0, NOW(), NOW());

-- =====================================================
-- INDICES PARA MEJORAR RENDIMIENTO
-- =====================================================
CREATE INDEX idx_clients_ruc ON clients(document_number);
CREATE INDEX idx_invoices_client ON invoices(client_id);
CREATE INDEX idx_invoices_status ON invoices(status);
CREATE INDEX idx_invoices_date ON invoices(issue_date);
CREATE INDEX idx_invoice_items_invoice ON invoice_items(invoice_id);
CREATE INDEX idx_payments_invoice ON payments(invoice_id);
CREATE INDEX idx_products_code ON products(code);
