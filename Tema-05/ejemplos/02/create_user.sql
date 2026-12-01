-- Active: 1789981276154@@127.0.0.1@3306@dwes_tienda
-- Crear un usuario con permisos restringidos para la base de datos dwes_tienda;
CREATE USER 'user_dwes_tienda'@'localhost' IDENTIFIED BY '123456';
GRANT SELECT, INSERT, UPDATE, DELETE ON dwes_tienda.* TO 'user_dwes_tienda'@'localhost';
FLUSH PRIVILEGES;

