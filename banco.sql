CREATE DATABASE IF NOT EXISTS empresa_agendamento;

USE empresa_agendamento;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100),
    senha VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS tarefas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100),
    descricao TEXT,
    data_tarefa DATE,
    status VARCHAR(50)
);

INSERT INTO usuarios (nome, email, senha)
SELECT 'Administrador', 'admin@admin.com', '$2y$10$8eyRLg5HcHj31BiWDk33zu4Q4UDzi4Nw8D34OfR3XJk7/NbierERy'
WHERE NOT EXISTS (
    SELECT 1 FROM usuarios WHERE email = 'admin@admin.com'
);

UPDATE tarefas SET status = 'Concluído' WHERE status = 'Concluido';
