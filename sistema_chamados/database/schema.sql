CREATE DATABASE IF NOT EXISTS sistema_chamados CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sistema_chamados;
CREATE TABLE IF NOT EXISTS users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 perfil ENUM('funcionario','admin') NOT NULL DEFAULT 'funcionario',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS tickets (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 titulo VARCHAR(180) NOT NULL,
 descricao TEXT NOT NULL,
 categoria ENUM('hardware','software','rede','outros') NOT NULL,
 prioridade ENUM('Baixa','Média','Alta') NOT NULL DEFAULT 'Média',
 status ENUM('Pendente','Em atendimento','Resolvido') NOT NULL DEFAULT 'Pendente',
 resposta TEXT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_ticket_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 INDEX idx_ticket_status(status), INDEX idx_ticket_user(user_id)
) ENGINE=InnoDB;
