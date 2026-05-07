--
-- arquivo: mysql-init/init.sql
-- Script de inicialização do banco de dados.
-- Será executado automaticamente pelo container MySQL na primeira inicialização.
--

-- Cria o banco de dados exigido (idempotente usando IF NOT EXISTS)
CREATE DATABASE IF NOT EXISTS `sistema_curso` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sistema_curso`;

-- Cria a tabela de avaliações
CREATE TABLE IF NOT EXISTS `satisfacao` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nome` VARCHAR(100) NOT NULL,
  `nota` TINYINT NOT NULL,
  `comentario` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
