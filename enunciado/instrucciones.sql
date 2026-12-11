DROP DATABASE IF EXISTS tienda;
CREATE DATABASE tienda;
USE tienda;

CREATE TABLE clientes(
	Id INT PRIMARY KEY AUTO_INCREMENT,
	Nombre VARCHAR(50) UNIQUE NOT NULL,
	Clave VARCHAR(255) NOT NULL,
	Saldo DECIMAL(8,2) NOT NULL DEFAULT 0
);

CREATE TABLE productos(
	Id INT PRIMARY KEY AUTO_INCREMENT,
	Nombre VARCHAR(100) NOT NULL,
	Precio DECIMAL(8,2) NOT NULL,
	Stock INT NOT NULL DEFAULT 0
);

INSERT INTO clientes(Nombre, Clave, Saldo) VALUES
("Miguel", "1", 100),
("Paco", "2", 10);

INSERT INTO productos(Nombre, Precio, Stock) VALUES
("Teclado", 25, 5),
("Ratón", 12.5, 10),
("Monitor", 150, 2),
("Auriculares", 30, 0),
("Alfombrilla", 5, 20);
