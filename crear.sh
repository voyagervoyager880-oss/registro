#!/bin/bash
DB_USER="root"
DB_PASS='TeLbAf88$'
DB_NAME="mysql_src"

mysql -u "$DB_USER" -p"$DB_PASS" <<EOF
CREATE DATABASE IF NOT EXISTS $DB_NAME
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE $DB_NAME;

CREATE TABLE IF NOT EXISTS form_contacto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    telefono VARCHAR(15) NOT NULL,
    email VARCHAR(150) NOT NULL,
    dui VARCHAR(10) UNIQUE,
    estado VARCHAR(20) DEFAULT 'pendiente',
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
EOF

echo "Base de datos y tabla creadas correctamente."
