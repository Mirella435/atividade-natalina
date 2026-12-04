CREATE database if not exists login_hash
character set utf8mb4 collate utf8mb4_unicode_ci;

USE login_hash;

create table if not exists usuarios (
id int auto_increment primary KEY,
nome VARCHAR(100) NOT NULL,
email VARCHAR(100) NOT NULL UNIQUE,
senha VARCHAR(255) NOT NULL); 