-- banco.sql: rode no phpMyAdmin (aba SQL) antes da apresentação
CREATE DATABASE IF NOT EXISTS loja CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE loja;

DROP TABLE IF EXISTS produtos;
CREATE TABLE produtos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  preco DECIMAL(10,2) NOT NULL,
  estoque INT NOT NULL DEFAULT 0
);

INSERT INTO produtos (nome, preco, estoque) VALUES
('Mouse sem fio', 89.90, 25),
('Teclado mecânico', 249.90, 10),
('Fone Bluetooth', 159.00, 18),
('Carregador turbo 20W', 79.90, 40);
